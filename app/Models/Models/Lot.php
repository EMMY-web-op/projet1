<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lot extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'product_id',
        'lot_number',
        'entry_date',
        'expiration_date',
        'quantity_remaining',
        'unit',
        'supplier_id',
    ];

    protected $casts = [
        'entry_date' => 'date',
        'expiration_date' => 'date',
        'quantity_remaining' => 'decimal:3',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }
}
