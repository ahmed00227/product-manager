<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Currency extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'symbol',
        'exchange_rate',
    ];

    /**
     * Products that use this currency as their base currency
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Many-to-many relationship with products through product_prices pivot table
     * This represents products that have prices in this currency (excluding base currency)
     */
    public function productPrices(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_prices')
            ->withPivot('price')
            ->withTimestamps()
            ->using(ProductPrice::class);
    }
}


