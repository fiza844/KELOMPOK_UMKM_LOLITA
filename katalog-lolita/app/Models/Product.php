<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_produk',
        'category_id',
        'nama_busana',
        'harga_eceran',
        'harga_grosir',
        'min_grosir',
        'tarif_sewa',
        'status_ketersediaan',
        'foto',
        'deskripsi',
    ];

    protected $casts = [
        'category_id' => 'integer',
        'harga_eceran' => 'integer',
        'harga_grosir' => 'integer',
        'min_grosir' => 'integer',
        'tarif_sewa' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function formatRupiahOrDash(?int $value): string
    {
        if ($value === null) {
            return '-';
        }

        return 'Rp ' . number_format($value, 0, ',', '.');
    }

    public function formatNumberOrDash(?int $value): string
    {
        if ($value === null) {
            return '-';
        }

        return number_format($value, 0, ',', '.');
    }

    public function hasStoredPhoto(): bool
    {
        return !empty($this->foto) && Storage::disk('public')->exists($this->foto);
    }

    public function getFotoUrlAttribute(): ?string
    {
        if (!$this->hasStoredPhoto()) {
            return null;
        }

        return asset('storage/' . $this->foto);
    }
}