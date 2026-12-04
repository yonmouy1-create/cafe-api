<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //
    protected $fillable = ['menu_item_id', 'quantity', 'total_price', 'customer_name', 'status'];

    protected $casts = [
        'total_price' => 'float',
    ];

    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }
}
