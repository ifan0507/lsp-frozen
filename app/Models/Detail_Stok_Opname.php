<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Detail_Stok_Opname extends Model
{
    use HasFactory;

    protected $table = 'detail_stok_opnames';

    protected $fillable = [
        'stok_opname_id',
        'barang_id',
        'stok_sistem',
        'stok_fisik',
        'selisih',
        'keterangan'
    ];

    // Relasi balik ke Header Opname
    public function opname()
    {
        return $this->belongsTo(Stok_Opname::class, 'stok_opname_id');
    }

    // Relasi ke tabel Barang
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
