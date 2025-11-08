<?php

namespace App\Console\Commands;

use App\Models\Models\Product;
use App\Services\StockService;
use Illuminate\Console\Command;

class CheckAlertsCommand extends Command
{
    protected $signature = 'alerts:check';
    protected $description = 'Vérifie les alertes de seuil et de péremption pour tous les produits';

    public function handle(StockService $stockService): int
    {
        Product::query()->pluck('id')->each(function (int $productId) use ($stockService) {
            $stockService->checkLowStockAlert($productId);
            $stockService->checkExpiryAlerts($productId);
        });

        $this->info('Alertes vérifiées.');
        return self::SUCCESS;
    }
}



