<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stok_Opname extends Model
{
    use HasFactory;

    protected $table = 'stok_opnames';

    protected $fillable = [
        'kode_opname',
        'tanggal',
        'user_id',
        'catatan'
    ];

    public function details()
    {
        return $this->hasMany(Detail_Stok_Opname::class, 'stok_opname_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
