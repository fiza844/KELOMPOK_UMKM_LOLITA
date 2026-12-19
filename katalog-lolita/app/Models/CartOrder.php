<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartOrder extends Model
{
    use HasFactory;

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
        'user_id' => 'integer',
        'total_harga' => 'integer',
        'items' => 'array',
        'tanggal_sewa' => 'date',
        'tanggal_kembali' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}