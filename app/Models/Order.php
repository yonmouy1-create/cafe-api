<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUSES = ['pending', 'preparing', 'ready', 'completed', 'cancelled'];

    protected $fillable = [
        'user_id', 'fulfillment_type', 'customer_name', 'phone', 'address', 'notes',
        'payment_method', 'subtotal', 'delivery_fee', 'total_price', 'status',
    ];

    protected $casts = [
        'subtotal' => 'float',
        'delivery_fee' => 'float',
        'total_price' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
