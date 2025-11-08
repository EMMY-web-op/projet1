<?php

namespace App\Http\Controllers;

use App\Models\Models\StockMovement;
use App\Models\Models\Product;
use App\Models\Models\Lot;
use App\Models\Models\Client;
use App\Services\StockService;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = StockMovement::query()->with(['product', 'lot', 'user', 'client'])->orderByDesc('created_at');

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->integer('product_id'));
        }
        if ($request->filled('direction')) {
            $query->where('direction', $request->string('direction'));
        }
        if ($request->filled('from')) {
            $query->whereDate('movement_date', '>=', $request->date('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('movement_date', '<=', $request->date('to'));
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }
        if ($request->filled('client_id')) {
            $query->where('client_id', $request->integer('client_id'));
        }
        if ($request->filled('culture')) {
            $query->where('culture', 'like', '%'.$request->string('culture').'%');
        }
        $mouvements = $query->paginate(10)->withQueryString();
        $readOnly = $request->routeIs('historique.index');
        $products = Product::orderBy('name')->pluck('name', 'id');
        $users = \App\Models\User::orderBy('name')->pluck('name', 'id');
        $clients = Client::orderBy('name')->pluck('name', 'id');
        $cultures = StockMovement::whereNotNull('culture')->distinct()->orderBy('culture')->pluck('culture', 'culture');
        return view('mouvements.index', compact('mouvements', 'products', 'users', 'clients', 'cultures', 'readOnly'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::orderBy('name')->pluck('name', 'id');
        $lots = Lot::orderBy('lot_number')->pluck('lot_number', 'id');
        $clients = Client::orderBy('name')->pluck('name', 'id');
        return view('mouvements.create', compact('products', 'lots', 'clients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, StockService $stockService)
    {
        $data = $request->validate([
            'direction' => ['required', 'in:in,out,initial'],
            'product_id' => ['required', 'exists:products,id'],
            'lot_id' => ['nullable', 'exists:lots,id'],
            'client_id' => ['nullable', 'exists:clients,id'],
            'quantity' => ['required', 'numeric', 'min:0.001'],
            'unit' => ['required', 'string', 'max:32'],
            'movement_date' => ['nullable', 'date'],
            'user_id' => ['nullable', 'exists:users,id'],
            'culture' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $data['movement_date'] = $data['movement_date'] ?? now()->toDateString();
        $data['user_id'] = auth()->id();

        $movement = $stockService->recordMovement($data);

        // No more expiration update in movements

        return redirect()->route('mouvements.index')->with('success', 'Mouvement enregistré.');
    }

    public function exportCsv(Request $request)
    {
        $query = StockMovement::query()->with(['product', 'lot']);
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->integer('product_id'));
        }
        if ($request->filled('direction')) {
            $query->where('direction', $request->string('direction'));
        }
        if ($request->filled('from')) {
            $query->whereDate('movement_date', '>=', $request->date('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('movement_date', '<=', $request->date('to'));
        }
        $rows = $query->orderByDesc('movement_date')->get();
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="mouvements.csv"',
        ];
        $callback = function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Date', 'Produit', 'Lot', 'Sens', 'Quantite', 'Unite']);
            foreach ($rows as $m) {
                fputcsv($out, [
                    optional($m->movement_date)->format('Y-m-d') ?? optional($m->created_at)->format('Y-m-d'),
                    optional($m->product)->name,
                    optional($m->lot)->lot_number,
                    $m->direction,
                    $m->quantity,
                    $m->unit,
                ]);
            }
            fclose($out);
        };
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Display the specified resource.
     */
    public function show($mouvement)
    {
        $movement = StockMovement::with(['product','lot','user'])->findOrFail($mouvement);
        return view('mouvements.show', compact('movement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($mouvement)
    {
        $movement = StockMovement::with(['product','lot'])->findOrFail($mouvement);
        $products = Product::orderBy('name')->pluck('name', 'id');
        $lots = Lot::orderBy('lot_number')->pluck('lot_number', 'id');
        return view('mouvements.edit', compact('movement','products','lots'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $mouvement)
    {
        $stockMovement = StockMovement::findOrFail($mouvement);
        $data = $request->validate([
            'direction' => ['required', 'in:in,out,initial'],
            'product_id' => ['required', 'exists:products,id'],
            'lot_id' => ['nullable', 'exists:lots,id'],
            'lot_number' => ['nullable', 'string', 'max:255'],
            'quantity' => ['required', 'numeric', 'min:0.001'],
            'unit' => ['required', 'string', 'max:32'],
            'movement_date' => ['nullable', 'date'],
            'intended_use' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $data['movement_date'] = $data['movement_date'] ?? now()->toDateString();

        // Reverse old effect on old lot if present
        if (!empty($stockMovement->lot_id)) {
            /** @var Lot $oldLot */
            $oldLot = Lot::lockForUpdate()->find($stockMovement->lot_id);
            if ($oldLot) {
                if ($stockMovement->direction === 'in') {
                    $oldLot->quantity_remaining = max(0, (float) ($oldLot->quantity_remaining ?? 0) - (float) $stockMovement->quantity);
                } elseif ($stockMovement->direction === 'out') {
                    $oldLot->quantity_remaining = (float) ($oldLot->quantity_remaining ?? 0) + (float) $stockMovement->quantity;
                } elseif ($stockMovement->direction === 'initial') {
                    $remove = (float) ($oldLot->quantity_initial ?? $stockMovement->quantity);
                    $oldLot->quantity_remaining = max(0, (float) ($oldLot->quantity_remaining ?? 0) - $remove);
                    $oldLot->quantity_initial = null;
                }
                $oldLot->save();
            }
        }

        // Target lot: from lot_id or lot_number (create if needed)
        if (empty($data['lot_id']) && !empty($data['lot_number'])) {
            $product = Product::findOrFail((int) $data['product_id']);
            $lot = Lot::firstOrNew([
                'product_id' => $product->id,
                'lot_number' => $data['lot_number'],
            ]);
            if (empty($lot->exists)) {
                $lot->entry_date = $data['movement_date'];
                $lot->unit = $product->unit;
                $lot->supplier_id = $product->supplier_id;
            }
            $lot->save();
            $data['lot_id'] = $lot->id;
        }

        // Apply new effect on target lot if present
        if (!empty($data['lot_id'])) {
            /** @var Lot $newLot */
            $newLot = Lot::lockForUpdate()->findOrFail($data['lot_id']);
            if ($data['direction'] === 'in') {
                $newLot->quantity_remaining = ($newLot->quantity_remaining ?? 0) + (float) $data['quantity'];
            } elseif ($data['direction'] === 'initial') {
                $newLot->quantity_remaining = (float) $data['quantity'];
            } else { // out
                $remaining = ($newLot->quantity_remaining ?? 0) - (float) $data['quantity'];
                if ($remaining < 0) { $remaining = 0; }
                $newLot->quantity_remaining = $remaining;
            }
            $newLot->save();
        }

        // Update movement fields
        $stockMovement->update($data);

        return redirect()->route('mouvements.index')->with('success', 'Mouvement modifie.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($mouvement)
    {
        $stockMovement = StockMovement::find($mouvement);
        if ($stockMovement) {
            $stockMovement->delete();
        }
        return redirect()->route('mouvements.index')->with('success', 'Mouvement supprime.');
    }
}
