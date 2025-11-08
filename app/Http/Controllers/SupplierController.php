<?php

namespace App\Http\Controllers;

use App\Models\Models\Supplier;
use Illuminate\Http\Request;
use App\Models\Models\Product;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Supplier::query();
        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('contact_name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }
        $suppliers = $query->orderBy('name')->paginate(10)->withQueryString();
        return view('fournisseurs.index', compact('suppliers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('fournisseurs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
            'specialty' => ['nullable', 'in:fertilizer,phytosanitary,both'],
            'website' => ['nullable', 'url', 'max:255'],
            'brochures' => ['nullable', 'array', 'max:10'],
            'brochures.*' => ['nullable', 'mimes:jpg,jpeg,png,gif,webp,pdf', 'max:10240'],
        ]);
        $supplier = Supplier::create($data);

        if ($request->hasFile('brochures')) {
            foreach ($request->file('brochures') as $uploaded) {
                if (!$uploaded->isValid()) { continue; }
                $storedPath = $uploaded->store('suppliers', 'public');
                \App\Models\Models\SupplierFile::create([
                    'supplier_id' => $supplier->id,
                    'path' => $storedPath,
                    'original_name' => $uploaded->getClientOriginalName(),
                    'mime_type' => $uploaded->getClientMimeType(),
                    'size' => $uploaded->getSize(),
                ]);
            }
        }
        return redirect()->route('fournisseurs.index')
            ->with('success', 'Fournisseur créé.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Supplier $supplier)
    {
        return view('fournisseurs.show', compact('supplier'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
    {
        return view('fournisseurs.edit', compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
            'specialty' => ['nullable', 'in:fertilizer,phytosanitary,both'],
            'website' => ['nullable', 'url', 'max:255'],
            'brochures' => ['nullable', 'array', 'max:10'],
            'brochures.*' => ['nullable', 'mimes:jpg,jpeg,png,gif,webp,pdf', 'max:10240'],
        ]);
        $supplier->update($data);

        if ($request->hasFile('brochures')) {
            foreach ($request->file('brochures') as $uploaded) {
                if (!$uploaded->isValid()) { continue; }
                $storedPath = $uploaded->store('suppliers', 'public');
                \App\Models\Models\SupplierFile::create([
                    'supplier_id' => $supplier->id,
                    'path' => $storedPath,
                    'original_name' => $uploaded->getClientOriginalName(),
                    'mime_type' => $uploaded->getClientMimeType(),
                    'size' => $uploaded->getSize(),
                ]);
            }
        }
        return redirect()->route('fournisseurs.index')
            ->with('success', 'Fournisseur mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $fournisseur)
    {
        // Accept either id or name as route key (user said they have names)
        $supplier = Supplier::where('id', $fournisseur)
            ->orWhere('name', $fournisseur)
            ->first();

        if (!$supplier) {
            return redirect()->route('fournisseurs.index')
                ->with('success', 'Fournisseur supprimé définitivement.');
        }

        DB::transaction(function () use ($supplier) {
            Product::where('supplier_id', $supplier->id)->update(['supplier_id' => null]);
            // Try hard delete first
            $supplier->forceFill([]); // ensure model is dirty-safe
            $supplier->forceDelete();
        });

        return redirect()->route('fournisseurs.index')
            ->with('success', 'Fournisseur supprimé définitivement.');
    }

    public function downloadFile(\App\Models\Models\SupplierFile $file)
    {
        $path = storage_path('app/public/' . $file->path);
        if (!file_exists($path)) {
            abort(404);
        }
        return response()->download($path, $file->original_name);
    }
}
