<?php

namespace App\Http\Controllers;

use App\Models\Models\Product;
use Illuminate\Http\Request;
use App\Models\Models\Threshold;
use App\Services\StockService;

class StockOverviewController extends Controller
{
    public function index(Request $request, StockService $stockService)
    {
        $query = Product::with(['supplier','threshold','lots'])->orderBy('name');

        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }
        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->integer('supplier_id'));
        }
        // Filtre par plage de date de péremption: expiry_from / expiry_to
        $from = $request->filled('expiry_from') ? $request->date('expiry_from') : null;
        $to = $request->filled('expiry_to') ? $request->date('expiry_to') : null;
        if ($from || $to) {
            $query->whereHas('lots', function ($q) use ($from, $to) {
                $q->whereNotNull('expiration_date');
                if ($from) { $q->whereDate('expiration_date', '>=', $from); }
                if ($to) { $q->whereDate('expiration_date', '<=', $to); }
            });
        }

        $products = $query->get();

        $rows = $products->map(function (Product $p) use ($stockService) {
            // Stock calcule comme Entrees - Sorties (mouvements)
            $total = $stockService->calculateProductBalanceFromMovements($p->id);
            $threshold = optional($p->threshold)->minimum_quantity ?? null;
            $unit = optional($p->threshold)->unit ?? $p->unit;
            $isLow = $threshold !== null ? ($total <= (float) $threshold) : false;
            return [
                'product' => $p,
                'total' => $total,
                'unit' => $unit,
                'threshold' => $threshold,
                'isLow' => $isLow,
            ];
        });

        $suppliers = \App\Models\Models\Supplier::orderBy('name')->pluck('name','id');

        return view('stock.overview', [
            'rows' => $rows,
            'suppliers' => $suppliers,
        ]);
    }

    public function exportCsv(Request $request, StockService $stockService)
    {
        $query = Product::with(['supplier','threshold','lots'])->orderBy('name');
        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }
        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->integer('supplier_id'));
        }
        $from = $request->filled('expiry_from') ? $request->date('expiry_from') : null;
        $to = $request->filled('expiry_to') ? $request->date('expiry_to') : null;
        if ($from || $to) {
            $query->whereHas('lots', function ($q) use ($from, $to) {
                $q->whereNotNull('expiration_date');
                if ($from) { $q->whereDate('expiration_date', '>=', $from); }
                if ($to) { $q->whereDate('expiration_date', '<=', $to); }
            });
        }

        $products = $query->get();
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="stock.csv"',
        ];
        $callback = function () use ($products, $stockService) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Produit', 'Fournisseur', 'Stock total', 'Unite', 'Seuil', 'Alerte']);
            foreach ($products as $p) {
                $total = $stockService->calculateProductBalanceFromMovements($p->id);
                $unit = optional($p->threshold)->unit ?? $p->unit;
                $threshold = optional($p->threshold)->minimum_quantity;
                $isLow = $threshold !== null ? ((float)$total <= (float)$threshold) : false;
                fputcsv($out, [
                    $p->name,
                    optional($p->supplier)->name,
                    number_format($total, 3, '.', ''),
                    $unit,
                    $threshold !== null ? number_format($threshold, 3, '.', '') : '',
                    $isLow ? 'Bas' : 'OK',
                ]);
            }
            fclose($out);
        };
        return response()->stream($callback, 200, $headers);
    }
}







