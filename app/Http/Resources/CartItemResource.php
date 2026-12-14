<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $unit = $this->unitPrice();

        return [
            'id' => $this->id,
            'menu_item_id' => $this->menu_item_id,
            'name' => $this->menuItem->name,
            'image_url' => $this->menuItem->image_url,
            // e.g. "Iced · Oat milk" subtitle in the UI
            'size' => $this->size ?: null,
            'milk' => $this->milk ?: null,
            'quantity' => $this->quantity,
            'unit_price' => $unit,
            'line_total' => round($unit * $this->quantity, 2),
        ];
    }
}
