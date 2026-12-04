<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        return Order::with('menuItem')->latest()->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'quantity' => 'required|integer|min:1',
            'customer_name' => 'nullable|string|max:100',
        ]);

        $item = MenuItem::findOrFail($data['menu_item_id']);
        $data['total_price'] = $item->price * $data['quantity'];

        return response()->json(Order::create($data)->load('menuItem'), 201);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,preparing,completed,cancelled',
        ]);

        $order->update($data);

        return $order->load('menuItem');
    }
}