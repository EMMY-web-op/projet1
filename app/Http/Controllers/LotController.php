<?php

namespace App\Http\Controllers;

use App\Models\Models\Lot;
use App\Models\Models\Product;
use App\Models\Models\Supplier;
use Illuminate\Http\Request;

class LotController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Lot::query()->with(['product', 'supplier']);
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->integer('product_id'));
        }
        if ($request->filled('expiry')) {
            $today = now()->toDateString();
            if ($request->string('expiry') === 'expired') {
                $query->whereNotNull('expiration_date')->where('expiration_date', '<', $today);
            } elseif ($request->string('expiry') === 'soon') {
                $query->whereNotNull('expiration_date')->whereBetween('expiration_date', [$today, now()->addDays(30)->toDateString()]);
            }
        }
        $lots = $query->orderByDesc('created_at')->paginate(10)->withQueryString();
        $products = Product::orderBy('name')->pluck('name', 'id');
        return view('lots.index', compact('lots', 'products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::orderBy('name')->pluck('name', 'id');
        $suppliers = Supplier::orderBy('name')->pluck('name', 'id');
        return view('lots.create', compact('products', 'suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'entry_date' => ['nullable', 'date'],
            'expiration_date' => ['nullable', 'date', 'after_or_equal:entry_date'],
        ]);

        // Récupérer le produit pour dériver l'unité et le fournisseur par défaut
        $product = Product::findOrFail($data['product_id']);

        // Générer un numéro de lot auto-incrémenté par produit (P{productId}-{seq sur 3 chiffres})
        $seq = Lot::where('product_id', $product->id)->withTrashed()->count() + 1;
        $generatedNumber = 'P' . str_pad((string)$product->id, 4, '0', STR_PAD_LEFT) . '-' . str_pad((string)$seq, 3, '0', STR_PAD_LEFT);

        $payload = [
            'product_id' => $product->id,
            'lot_number' => $generatedNumber,
            'entry_date' => $data['entry_date'] ?? null,
            'expiration_date' => $data['expiration_date'] ?? null,
            'unit' => $product->unit,
            'supplier_id' => $product->supplier_id,
        ];

        // Ne pas définir de quantité ici; gérée par les mouvements
        $lot = Lot::create($payload);
        return redirect()->route('lots.show', $lot)->with('success', 'Lot créé.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Lot $lot)
    {
        $lot->load('product', 'supplier');
        return view('lots.show', compact('lot'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lot $lot)
    {
        $products = Product::orderBy('name')->pluck('name', 'id');
        $suppliers = Supplier::orderBy('name')->pluck('name', 'id');
        return view('lots.edit', compact('lot', 'products', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lot $lot)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'entry_date' => ['nullable', 'date'],
            'expiration_date' => ['nullable', 'date', 'after_or_equal:entry_date'],
        ]);

        // Si le produit change, synchroniser unité et fournisseur avec le produit
        $product = Product::findOrFail($data['product_id']);

        $update = [
            'product_id' => $product->id,
            'entry_date' => $data['entry_date'] ?? null,
            'expiration_date' => $data['expiration_date'] ?? null,
            'unit' => $product->unit,
            'supplier_id' => $product->supplier_id,
        ];

        // Numéro de lot: laissé tel quel (généré à la création)
        $lot->update($update);
        return redirect()->route('lots.show', $lot)->with('success', 'Lot mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lot $lot)
    {
        $lot->delete();
        return redirect()->route('lots.index')->with('success', 'Lot supprimé.');
    }

    public function exportCsv(Request $request)
    {
        $query = Lot::query()->with('product');
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->integer('product_id'));
        }
        if ($request->filled('expiry')) {
            $today = now()->toDateString();
            if ($request->string('expiry') === 'expired') {
                $query->whereNotNull('expiration_date')->where('expiration_date', '<', $today);
            } elseif ($request->string('expiry') === 'soon') {
                $query->whereNotNull('expiration_date')->whereBetween('expiration_date', [$today, now()->addDays(30)->toDateString()]);
            }
        }
        $rows = $query->orderByDesc('created_at')->get();
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="lots.csv"',
        ];
        $callback = function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Produit', 'Lot', 'Entree', 'Peremption', 'Restant', 'Unite']);
            foreach ($rows as $lot) {
                fputcsv($out, [
                    optional($lot->product)->name,
                    $lot->lot_number,
                    optional($lot->entry_date)->format('Y-m-d'),
                    optional($lot->expiration_date)->format('Y-m-d'),
                    $lot->quantity_remaining,
                    $lot->unit,
                ]);
            }
            fclose($out);
        };
        return response()->stream($callback, 200, $headers);
    }
}
