<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Barang extends Model
{
    protected $fillable = [
        'kategori_id',
        'name',
        'satuan',
        'stock',
        'min_stock',
        'selling_price',
        'purchase_price',
        'berat',
        'storage_location',
        'image',
        'description',
        'delete_at',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(CategoryBarang::class, 'kategori_id');
    }
}
