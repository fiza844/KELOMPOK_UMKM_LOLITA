<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $fillable = [
        'kode_sewa', 'product_id', 'nama_pelanggan', 'no_hp', 'alamat',
        'tanggal_sewa', 'tanggal_kembali', 'tanggal_dikembalikan',
        'total_harga', 'status_sewa', 'catatan', 'user_id'
    ];

    protected $casts = [
        'tanggal_sewa' => 'date',
        'tanggal_kembali' => 'date',
        'tanggal_dikembalikan' => 'date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}