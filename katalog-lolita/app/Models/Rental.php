<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_sewa',
        'product_id',
        'user_id',
        'nama_pelanggan',
        'no_hp',
        'tanggal_sewa',
        'tanggal_kembali',
        'status_sewa',
    ];

    protected $casts = [
        'product_id' => 'integer',
        'user_id' => 'integer',
        'tanggal_sewa' => 'date',
        'tanggal_kembali' => 'date',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}