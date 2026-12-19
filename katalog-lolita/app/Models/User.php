<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function cartOrders(): HasMany
    {
        return $this->hasMany(CartOrder::class, 'user_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'user_id');
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class, 'user_id');
    }

    /**
     * Cek apakah user adalah Owner.
     */
    public function isOwner(): bool
    {
        return strtolower((string) $this->role) === 'owner';
    }

    /**
     * Cek apakah user adalah Staff / Pegawai.
     */
    public function isStaff(): bool
    {
        return in_array(strtolower((string) $this->role), ['staff', 'pegawai'], true);
    }
}