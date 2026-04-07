<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Order;


class Customer extends Authenticatable
{
use HasApiTokens;

protected $guard = 'web';
protected $fillable = ['name','email','password','balance','phone','avatar'];
protected $hidden = ['password'];
protected $casts = [
    'balance' => 'decimal:2'
];

public function orders()
{
    return $this->hasMany(Order::class);
}

public function getBalanceFormattedAttribute()
{
    return 'Rp ' . number_format($this->balance, 0, ',', '.');
}

public function deposit($amount)
{
    $this->increment('balance', $amount);
}

public function withdraw($amount)
{
    if ($this->balance >= $amount) {
        $this->decrement('balance', $amount);
        return true;
    }
    return false;
}
}
