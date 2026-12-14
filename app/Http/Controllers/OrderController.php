<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    /** "My Orders": the user's own orders. Admins may pass ?all=1. */
    public function index(Request $request)
    {
        $query = Order::with('items')->latest('id');

        if (! ($request->user()->is_admin && $request->boolean('all'))) {
            $query->where('user_id', $request->user()->id);
        }
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return OrderResource::collection($query->get());
    }

    public function show(Request $request, Order $order)
    {
        $this->authorizeOrder($request, $order);

        return new OrderResource($order->load('items'));
    }

    /** "Place Order" on the Order Information screen: checks out the cart. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'fulfillment_type' => 'required|in:delivery,pickup',
            'customer_name' => 'required|string|max:100',
            'phone' => 'required|string|max:30',
            'address' => 'required_if:fulfillment_type,delivery|nullable|string|max:255',
            'notes' => 'nullable|string|max:255',
        ]);

        $user = $request->user();
        $cart = $user->cartItems()->with('menuItem')->get();

        if ($cart->isEmpty()) {
            throw ValidationException::withMessages(['cart' => ['Your cart is empty.']]);
        }
        if ($unavailable = $cart->first(fn ($c) => ! $c->menuItem->available)) {
            throw ValidationException::withMessages(['cart' => ["{$unavailable->menuItem->name} is currently unavailable."]]);
        }

        $order = DB::transaction(function () use ($data, $user, $cart) {
            $subtotal = round($cart->sum(fn ($c) => $c->unitPrice() * $c->quantity), 2);
            $fee = $data['fulfillment_type'] === 'delivery' ? CartController::DELIVERY_FEE : 0.0;

            $order = Order::create([
                'user_id' => $user->id,
                'fulfillment_type' => $data['fulfillment_type'],
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'address' => $data['fulfillment_type'] === 'delivery' ? $data['address'] : null,
                'notes' => $data['notes'] ?? null,
                'payment_method' => 'cod',
                'subtotal' => $subtotal,
                'delivery_fee' => $fee,
                'total_price' => round($subtotal + $fee, 2),
                'status' => 'pending',
            ]);

            foreach ($cart as $c) {
                $unit = $c->unitPrice();
                $order->items()->create([
                    'menu_item_id' => $c->menu_item_id,
                    'name' => $c->menuItem->name,
                    'size' => $c->size ?: null,
                    'milk' => $c->milk ?: null,
                    'unit_price' => $unit,
                    'quantity' => $c->quantity,
                    'line_total' => round($unit * $c->quantity, 2),
                ]);
            }

            $user->cartItems()->delete();

            return $order;
        });

        return (new OrderResource($order->load('items')))->response()->setStatusCode(201);
    }

    /** Customer can cancel only while the order is still pending. */
    public function cancel(Request $request, Order $order)
    {
        $this->authorizeOrder($request, $order);

        if ($order->status !== 'pending') {
            throw ValidationException::withMessages(['status' => ['Only pending orders can be cancelled.']]);
        }

        $order->update(['status' => 'cancelled']);

        return new OrderResource($order->load('items'));
    }

    /** Staff/admin: move an order through the workflow. */
    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate(['status' => 'required|in:'.implode(',', Order::STATUSES)]);

        $order->update($data);

        return new OrderResource($order->load('items'));
    }

    private function authorizeOrder(Request $request, Order $order): void
    {
        abort_unless($order->user_id === $request->user()->id || $request->user()->is_admin, 404);
    }
}
