<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = ['user_id', 'menu_item_id', 'size', 'milk', 'quantity'];

    protected $casts = ['quantity' => 'integer'];

    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }

    public function unitPrice(): float
    {
        return $this->menuItem->priceForSize($this->size ?: null);
    }
}
