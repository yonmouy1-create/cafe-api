<?php

namespace App\Http\Controllers;

use App\Http\Resources\MenuItemResource;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        return MenuItemResource::collection($request->user()->favorites()->with('category')->get());
    }

    /** Heart button on Product Detail: toggles and returns the new state. */
    public function toggle(Request $request, MenuItem $menuItem)
    {
        $result = $request->user()->favorites()->toggle($menuItem->id);

        return ['is_favorite' => count($result['attached']) > 0];
    }
}
