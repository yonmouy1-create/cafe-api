<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'menu_item_id', 'name', 'size', 'milk', 'unit_price', 'quantity', 'line_total'];

    protected $casts = [
        'unit_price' => 'float',
        'line_total' => 'float',
        'quantity' => 'integer',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
