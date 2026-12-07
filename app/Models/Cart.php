<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<CartItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function getTotalPrice(): float
    {
        return (float) $this->items()
            ->join('products', 'cart_items.product_id', '=', 'products.id')
            ->selectRaw(
                'COALESCE(SUM(cart_items.quantity * products.price), 0) as total'
            )
            ->value('total');
    }
}

