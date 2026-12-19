<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_pesanan',
        'user_id',
        'nama_pelanggan',
        'no_hp',
        'alamat',
        'total_harga',
        'items',
        'catatan',
        'status',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'total_harga' => 'integer',
        'items' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}