<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplierFile extends Model
{
    protected $fillable = [
        'supplier_id',
        'path',
        'original_name',
        'mime_type',
        'size',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }
}








