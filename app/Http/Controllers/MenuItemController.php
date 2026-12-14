<?php

namespace App\Http\Controllers;

use App\Http\Resources\MenuItemResource;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    /**
     * Menu screen. Query params:
     *   category  = category id or name ("All" / empty = no filter)
     *   search    = text match on name/description
     *   popular   = 1 -> "Popular today / Barista picks"
     */
    public function index(Request $request)
    {
        $query = MenuItem::with('category')->orderBy('id');

        $category = $request->query('category');
        if ($category && strtolower($category) !== 'all') {
            $query->whereHas('category', fn ($q) => is_numeric($category)
                ? $q->where('id', $category)
                : $q->whereRaw('LOWER(name) = ?', [strtolower($category)]));
        }

        if ($search = trim((string) $request->query('search', ''))) {
            $like = '%'.strtolower($search).'%';
            $query->where(fn ($q) => $q->whereRaw('LOWER(name) LIKE ?', [$like])
                ->orWhereRaw('LOWER(description) LIKE ?', [$like]));
        }

        if ($request->boolean('popular')) {
            $query->where('is_popular', true);
        }

        return MenuItemResource::collection($query->get());
    }

    public function show(MenuItem $menuItem)
    {
        return new MenuItemResource($menuItem->load('category'));
    }

    public function store(Request $request)
    {
        $item = MenuItem::create($this->validated($request));

        return (new MenuItemResource($item->load('category')))->response()->setStatusCode(201);
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        $menuItem->update($this->validated($request, partial: true));

        return new MenuItemResource($menuItem->load('category'));
    }

    public function destroy(MenuItem $menuItem)
    {
        $menuItem->delete();

        return response()->json(['message' => 'Deleted']);
    }

    private function validated(Request $request, bool $partial = false): array
    {
        $req = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'category_id' => "$req|exists:categories,id",
            'name' => "$req|string|max:100",
            'description' => 'nullable|string',
            'price' => "$req|numeric|min:0",
            'rating' => 'sometimes|numeric|min:0|max:5',
            'rating_count' => 'sometimes|integer|min:0',
            'image_url' => 'nullable|string',
            'available' => 'sometimes|boolean',
            'is_popular' => 'sometimes|boolean',
            'sizes' => 'nullable|array',
            'sizes.*.name' => 'required|string|max:50',
            'sizes.*.price' => 'required|numeric|min:0',
            'milk_options' => 'nullable|array',
            'milk_options.*' => 'string|max:50',
        ]);
    }
}
