<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'type', 'unit', 'supplier', 'description', 'barcode', 'min_quantity',
    ];

    // 🔗 Relations
    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }
}
