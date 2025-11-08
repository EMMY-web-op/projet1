<?php

namespace App\Http\Controllers;

use App\Models\Models\Product;
use App\Models\Models\Supplier;
use App\Models\Models\Threshold;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::query()->with('supplier');

        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }
        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->integer('supplier_id'));
        }
        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('barcode', 'like', "%{$q}%");
            });
        }

        $sort = $request->get('sort', 'name');
        $dir = $request->get('dir', 'asc');
        if (!in_array($sort, ['name','type','unit'])) { $sort = 'name'; }
        if (!in_array($dir, ['asc','desc'])) { $dir = 'asc'; }
        $products = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();
        $suppliers = Supplier::orderBy('name')->pluck('name', 'id');

        return view('produits.index', compact('products', 'suppliers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Supplier::orderBy('name')->pluck('name', 'id');
        return view('produits.create', compact('suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:32'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'barcode' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price_ttc' => ['nullable', 'numeric', 'min:0'],
            'threshold_min' => ['nullable', 'numeric', 'min:0'],
            'files' => ['nullable', 'array', 'max:10'],
            'files.*' => ['nullable', 'mimes:jpg,jpeg,png,gif,webp,pdf', 'max:10240'],
        ]);

        // créer sans exposer 'type' dans le formulaire
        $product = new Product($data);
        $product->type = 'fertilizer';
        $product->save();

        // Créer seuil si fourni (unité = unité du produit)
        if (isset($data['threshold_min']) && $data['threshold_min'] !== null && $data['threshold_min'] !== '') {
            Threshold::updateOrCreate(
                ['product_id' => $product->id],
                [
                    'minimum_quantity' => (float) $data['threshold_min'],
                    'unit' => $product->unit,
                ]
            );
        }

        // Enregistrer les pièces jointes
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $uploaded) {
                if (!$uploaded->isValid()) { continue; }
                $storedPath = $uploaded->store('products', 'public');
                \App\Models\Models\ProductFile::create([
                    'product_id' => $product->id,
                    'path' => $storedPath,
                    'original_name' => $uploaded->getClientOriginalName(),
                    'mime_type' => $uploaded->getClientMimeType(),
                    'size' => $uploaded->getSize(),
                ]);
            }
        }

        return redirect()->route('produits.index')->with('success', 'Produit créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $produit)
    {
        $produit->load('supplier', 'lots', 'threshold', 'files');
        return view('produits.show', ['product' => $produit]);
    }

    public function downloadFile(\App\Models\Models\ProductFile $file)
    {
        // Autoriser uniquement les fichiers liés à des produits accessibles
        $path = storage_path('app/public/' . $file->path);
        if (!file_exists($path)) {
            abort(404);
        }
        return response()->download($path, $file->original_name);
    }

    public function deleteFile(\App\Models\Models\ProductFile $file)
    {
        $productId = $file->product_id;
        $fullPath = storage_path('app/public/' . $file->path);
        if (file_exists($fullPath)) {
            @unlink($fullPath);
        }
        $file->delete();
        return redirect()->route('produits.edit', ['produit' => \App\Models\Models\Product::find($productId)?->getRouteKey() ?? $productId])
            ->with('success', 'Fichier supprimé.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $produit)
    {
        $suppliers = Supplier::orderBy('name')->pluck('name', 'id');
        return view('produits.edit', ['product' => $produit, 'suppliers' => $suppliers]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $produit)
    {
        try {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['sometimes', 'string', 'max:32'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'barcode' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price_ttc' => ['nullable', 'numeric', 'min:0'],
            'threshold_min' => ['nullable', 'numeric', 'min:0'],
            'files' => ['nullable', 'array', 'max:10'],
            'files.*' => ['nullable', 'mimes:jpg,jpeg,png,gif,webp,pdf', 'max:10240'],
        ]);

        // Si l'unité n'est pas fournie (form non modifiée), garder l'ancienne
        if (!array_key_exists('unit', $data) || $data['unit'] === null || $data['unit'] === '') {
            $data['unit'] = $produit->unit;
        }

        $produit->update($data);

        // Mettre à jour seuil
        if (isset($data['threshold_min']) && $data['threshold_min'] !== null && $data['threshold_min'] !== '') {
            Threshold::updateOrCreate(
                ['product_id' => $produit->id],
                [
                    'minimum_quantity' => (float) $data['threshold_min'],
                    'unit' => $produit->unit,
                ]
            );
        } else {
            // si vide, on supprime le seuil existant
            Threshold::where('product_id', $produit->id)->delete();
        }

        // Ajouter de nouvelles pièces jointes si fournies
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $uploaded) {
                if (!$uploaded->isValid()) { continue; }
                $storedPath = $uploaded->store('products', 'public');
                \App\Models\Models\ProductFile::create([
                    'product_id' => $produit->id,
                    'path' => $storedPath,
                    'original_name' => $uploaded->getClientOriginalName(),
                    'mime_type' => $uploaded->getClientMimeType(),
                    'size' => $uploaded->getSize(),
                ]);
            }
        }

        return redirect()->route('produits.index')->with('success', 'Produit mis à jour.');
        } catch (\Throwable $e) {
            \Log::error('Product update failed', [
                'product_id' => $produit->id,
                'error' => $e->getMessage(),
            ]);
            return back()->withInput()->with('error', "Échec de l'enregistrement. Veuillez corriger les champs en rouge ou réessayer.");
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $produit)
    {
        // Accepte id ou nom comme identifiant
        $product = Product::where('id', $produit)
            ->orWhere('name', $produit)
            ->first();

        if (!$product) {
            return redirect()->route('produits.index')->with('success', 'Produit supprimé.');
        }

        // Cascade delete via FKs; suppression définitive
        $product->forceDelete();
        return redirect()->route('produits.index')->with('success', 'Produit supprimé.');
    }

    public function exportCsv(Request $request)
    {
        $query = Product::query()->with('supplier');
        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }
        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->integer('supplier_id'));
        }
        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('barcode', 'like', "%{$q}%");
            });
        }
        $rows = $query->orderBy('name')->get();
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="produits.csv"',
        ];
        $callback = function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Nom', 'Type', 'Unité', 'Fournisseur']);
            foreach ($rows as $p) {
                fputcsv($out, [
                    $p->name,
                    $p->type,
                    $p->unit,
                    optional($p->supplier)->name,
                ]);
            }
            fclose($out);
        };
        return response()->stream($callback, 200, $headers);
    }
}
