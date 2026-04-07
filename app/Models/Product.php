<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = ['name','sku','price','stock','type','meta','category'];

    protected $casts = [
        'meta' => 'array'
    ];

    public function getCategoryAttribute()
    {
        return $this->meta['category'] ?? null;
    }

    public function getDescriptionAttribute()
    {
        return $this->meta['description'] ?? null;
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function scopeJoki($query)
    {
        return $query->where('type', 'Joki Game');
    }

    public function scopeAkun($query)
    {
        return $query->where('type', 'Akun Game');
    }

    public function scopeTopUp($query)
    {
        return $query->where('type', 'Top Up');
    }
}
