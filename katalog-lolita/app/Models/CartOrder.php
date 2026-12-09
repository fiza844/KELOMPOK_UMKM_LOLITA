<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartOrder extends Model
{
    protected $fillable = [
        'kode_pesanan',
        'user_id',
        'nama_pelanggan',
        'no_hp',
        'alamat',
        'tanggal_sewa',
        'tanggal_kembali',
        'total_harga',
        'items',
        'catatan',
        'status',
    ];

    protected $casts = [
        'items' => 'array',
        'tanggal_sewa' => 'date',
        'tanggal_kembali' => 'date',
    ];
}