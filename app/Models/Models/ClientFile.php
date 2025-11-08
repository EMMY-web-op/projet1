<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;

class ClientFile extends Model
{
    protected $fillable = [
        'client_id',
        'path',
        'original_name',
        'mime_type',
        'size',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
