<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = [
        'category_id', 'name', 'description', 'price', 'rating', 'rating_count',
        'image_url', 'available', 'is_popular', 'sizes', 'milk_options',
    ];

    protected $casts = [
        'price' => 'float',
        'rating' => 'float',
        'rating_count' => 'integer',
        'available' => 'boolean',
        'is_popular' => 'boolean',
        'sizes' => 'array',
        'milk_options' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /** Price for a chosen size (falls back to the base price). */
    public function priceForSize(?string $size): float
    {
        foreach ($this->sizes ?? [] as $s) {
            if (strcasecmp($s['name'], (string) $size) === 0) {
                return (float) $s['price'];
            }
        }

        return $this->price;
    }
}
