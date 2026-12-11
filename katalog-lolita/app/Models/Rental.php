<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_sewa',
        'product_id',
        'nama_pelanggan',
        'no_hp',
        'tanggal_sewa',
        'tanggal_kembali',
        'status_sewa',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}