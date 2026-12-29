<?php

namespace App\Models;
use App\Models\Cart;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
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

    // User has one cart
    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }

    // User has many orders
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // Check admin role
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Check customer role
    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

}
