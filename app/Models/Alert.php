<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Alert extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'type', 'message', 'status',
    ];

    // 🔗 Relation
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
