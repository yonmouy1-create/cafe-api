<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'fulfillment_type' => $this->fulfillment_type,
            'customer_name' => $this->customer_name,
            'phone' => $this->phone,
            'address' => $this->address,
            'notes' => $this->notes,
            'payment_method' => $this->payment_method,
            'subtotal' => $this->subtotal,
            'delivery_fee' => $this->delivery_fee,
            'total_price' => $this->total_price,
            'items_count' => $this->whenLoaded('items', fn () => $this->items->sum('quantity')),
            'items' => $this->whenLoaded('items', fn () => $this->items->map(fn ($i) => [
                'id' => $i->id,
                'menu_item_id' => $i->menu_item_id,
                'name' => $i->name,
                'size' => $i->size,
                'milk' => $i->milk,
                'unit_price' => $i->unit_price,
                'quantity' => $i->quantity,
                'line_total' => $i->line_total,
            ])),
            'user' => $this->when($request->user()?->is_admin, fn () => [
                'id' => $this->user_id,
            ]),
            'created_at' => $this->created_at,
        ];
    }
}
