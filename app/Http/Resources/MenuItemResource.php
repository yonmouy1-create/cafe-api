<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MenuItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = auth('sanctum')->user();

        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'rating' => $this->rating,
            'rating_count' => $this->rating_count,
            'image_url' => $this->image_url,
            'available' => $this->available,
            'is_popular' => $this->is_popular,
            'sizes' => $this->sizes ?? [],
            'milk_options' => $this->milk_options ?? [],
            'category' => $this->whenLoaded('category', fn () => [
                'id' => $this->category->id,
                'name' => $this->category->name,
            ]),
            'category_id' => $this->category_id,
            'is_favorite' => $user
                ? $user->favorites()->where('menu_items.id', $this->id)->exists()
                : false,
        ];
    }
}
