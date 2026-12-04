<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index()
    {
        return MenuItem::with('category')->get();
    }

    public function show(MenuItem $menuItem)
    {
        return $menuItem->load('category');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'image_url' => 'nullable|string',
            'available' => 'boolean',
        ]);

        return response()->json(MenuItem::create($data)->load('category'), 201);
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        $data = $request->validate([
            'category_id' => 'sometimes|exists:categories,id',
            'name' => 'sometimes|string|max:100',
            'price' => 'sometimes|numeric|min:0',
            'image_url' => 'nullable|string',
            'available' => 'sometimes|boolean',
        ]);

        $menuItem->update($data);

        return $menuItem->load('category');
    }

    public function destroy(MenuItem $menuItem)
    {
        $menuItem->delete();

        return response()->json(['message' => 'Deleted']);
    }
}