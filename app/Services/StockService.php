<?php

namespace App\Services;

use App\Models\Models\Alert;
use App\Models\Models\Lot;
use App\Models\Models\Product;
use App\Models\Models\StockMovement;
use App\Models\Models\Threshold;
use App\Models\Models\Message;
use App\Models\User;
use App\Mail\AlertNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class StockService
{
    /**
     * Enregistre un mouvement et met à jour les quantités de lot + alertes.
     */
    public function recordMovement(array $data): StockMovement
    {
        return DB::transaction(function () use ($data) {
            // Attach or create lot if needed (without handling expiration here)
            if (empty($data['lot_id']) && !empty($data['lot_number'])) {
                /** @var Product $product */
                $product = Product::findOrFail((int) $data['product_id']);
                $lot = Lot::firstOrNew([
                    'product_id' => $product->id,
                    'lot_number' => $data['lot_number'],
                ]);
                if (empty($lot->exists)) {
                    $lot->entry_date = $data['movement_date'] ?? now()->toDateString();
                    $lot->unit = $product->unit;
                    $lot->supplier_id = $product->supplier_id;
                }
                // expiration date not handled via movements anymore
                $lot->save();
                $data['lot_id'] = $lot->id;
            }

            $movement = StockMovement::create($data);

            // Recalcul quantités du lot si présent
            if (!empty($data['lot_id'])) {
                /** @var Lot $lot */
                $lot = Lot::lockForUpdate()->findOrFail($data['lot_id']);
                // expiration date not handled via movements anymore
                if ($data['direction'] === 'in') {
                    $lot->quantity_remaining = ($lot->quantity_remaining ?? 0) + (float) $data['quantity'];
                } elseif ($data['direction'] === 'initial') {
                    // initialise le lot (sans champ quantity_initial)
                    $lot->quantity_remaining = (float) $data['quantity'];
                } else {
                    // Sortie
                    $remaining = ($lot->quantity_remaining ?? 0) - (float) $data['quantity'];
                    if ($remaining < 0) {
                        $remaining = 0; // pas de quantité négative
                    }
                    $lot->quantity_remaining = $remaining;
                }
                $lot->save();
            }

            // Vérifie seuil de stock pour le produit
            $this->checkLowStockAlert($data['product_id']);

            // Vérifie péremption proche/expirée sur les lots du produit
            $this->checkExpiryAlerts($data['product_id']);

            return $movement;
        });
    }

    /**
     * Calcule le stock total restant pour un produit (somme des lots).
     */
    public function calculateProductRemaining(int $productId): float
    {
        return (float) Lot::where('product_id', $productId)->sum('quantity_remaining');
    }

    /**
     * Calcule le stock comme (Entrées - Sorties) basé sur les mouvements.
     */
    public function calculateProductBalanceFromMovements(int $productId): float
    {
        $initial = (float) \App\Models\Models\StockMovement::where('product_id', $productId)
            ->where('direction', 'initial')
            ->sum('quantity');
        $in = (float) \App\Models\Models\StockMovement::where('product_id', $productId)
            ->where('direction', 'in')
            ->sum('quantity');
        $out = (float) \App\Models\Models\StockMovement::where('product_id', $productId)
            ->where('direction', 'out')
            ->sum('quantity');
        return $initial + $in - $out;
    }

    /**
     * Crée/active une alerte de bas niveau si en-dessous du seuil.
     */
    public function checkLowStockAlert(int $productId): void
    {
        // Use movements-based balance so alerts work even when no lot is linked
        $total = $this->calculateProductBalanceFromMovements($productId);
        /** @var Threshold|null $threshold */
        $threshold = Threshold::where('product_id', $productId)->first();
        if (!$threshold) {
            return;
        }

        $isLow = $total <= (float) $threshold->minimum_quantity;

        $alert = Alert::firstOrNew([
            'product_id' => $productId,
            'type' => 'low_stock',
        ]);

        if ($isLow) {
            $product = Product::find($productId);
            $productName = $product?->name ?? ("#".$productId);
            $alert->message = "Alerte stock: {$productName} <= " . $threshold->minimum_quantity . " " . ($threshold->unit ?: '') . " (actuel: " . $total . " " . ($threshold->unit ?: '') . ")";
            $alert->is_active = true;
            $alert->triggered_at = now();
            $alert->save();
            // Send internal messages to admins AND current user (if logged)
            $adminIds = User::where('role', 'admin')->pluck('id')->all();
            $recipientIds = $adminIds;
            if (auth()->check()) { $recipientIds[] = auth()->id(); }
            $recipientIds = array_values(array_unique(array_filter($recipientIds)));
            foreach ($recipientIds as $uid) {
                Message::create([
                    'sender_id' => auth()->id() ?: $uid,
                    'recipient_id' => $uid,
                    'subject' => 'Alerte seuil de stock',
                    'body' => $alert->message,
                ]);
            }
        } else {
            if ($alert->exists) {
                $alert->is_active = false;
                $alert->save();
            }
        }
    }

    /**
     * Crée/active des alertes de péremption proche/expirée pour les lots d'un produit.
     */
    public function checkExpiryAlerts(int $productId): void
    {
        $soon = Carbon::now()->addDays(30);
        $lots = Lot::where('product_id', $productId)
            ->whereNotNull('expiration_date')
            ->get();

        foreach ($lots as $lot) {
            $type = null;
            if ($lot->expiration_date && $lot->expiration_date->isPast()) {
                $type = 'expired';
            } elseif ($lot->expiration_date && $lot->expiration_date->lessThanOrEqualTo($soon)) {
                $type = 'expiry_soon';
            }

            if ($type) {
                $message = $type === 'expired'
                    ? "Lot {$lot->lot_number} expiré"
                    : "Lot {$lot->lot_number} proche de péremption";

                $alert = Alert::firstOrNew([
                    'lot_id' => $lot->id,
                    'type' => $type,
                ]);
                $alert->product_id = $productId;
                $alert->message = $message;
                $alert->is_active = true;
                $alert->triggered_at = now();
                $alert->save();
                // Send internal messages to admins AND current user (if logged)
                $adminIds = User::where('role', 'admin')->pluck('id')->all();
                $recipientIds = $adminIds;
                if (auth()->check()) { $recipientIds[] = auth()->id(); }
                $recipientIds = array_values(array_unique(array_filter($recipientIds)));
                foreach ($recipientIds as $uid) {
                    Message::create([
                        'sender_id' => auth()->id() ?: $uid,
                        'recipient_id' => $uid,
                        'subject' => $type === 'expired' ? 'Alerte péremption' : 'Alerte péremption proche',
                        'body' => $message,
                    ]);
                }
            } else {
                // Désactiver anciennes alertes si non applicables
                Alert::where('lot_id', $lot->id)
                    ->whereIn('type', ['expiry_soon', 'expired'])
                    ->update(['is_active' => false]);
            }
        }
    }
}


