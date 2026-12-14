<?php

namespace App\Http\Controllers;

use App\Http\Resources\CartItemResource;
use App\Models\CartItem;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public const DELIVERY_FEE = 2.00;

    /** "Your Order" screen. */
    public function show(Request $request)
    {
        return $this->payload($request);
    }

    /** "Add to Order" (product detail) or "Add" (menu card). */
    public function store(Request $request)
    {
        $data = $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'size' => 'nullable|string|max:50',
            'milk' => 'nullable|string|max:50',
            'quantity' => 'sometimes|integer|min:1|max:50',
        ]);

        $item = MenuItem::findOrFail($data['menu_item_id']);

        if (! $item->available) {
            throw ValidationException::withMessages(['menu_item_id' => ['This item is currently unavailable.']]);
        }

        $sizes = collect($item->sizes ?? [])->pluck('name');
        $size = $data['size'] ?? ($sizes->count() ? ($sizes->get(1) ?? $sizes->first()) : '');
        $milks = $item->milk_options ?? [];
        $milk = $data['milk'] ?? ($milks[0] ?? '');

        if ($sizes->isNotEmpty() && ! $sizes->contains(fn ($s) => strcasecmp($s, $size) === 0)) {
            throw ValidationException::withMessages(['size' => ['Invalid size for this item.']]);
        }
        if ($milks && ! in_array($milk, $milks, true)) {
            throw ValidationException::withMessages(['milk' => ['Invalid milk option for this item.']]);
        }
        if (! $sizes->count()) {
            $size = '';
        }
        if (! $milks) {
            $milk = '';
        }

        $line = CartItem::firstOrNew([
            'user_id' => $request->user()->id,
            'menu_item_id' => $item->id,
            'size' => $size,
            'milk' => $milk,
        ]);
        $line->quantity = ($line->exists ? $line->quantity : 0) + ($data['quantity'] ?? 1);
        $line->save();

        return response()->json($this->payload($request), 201);
    }

    /** +/- buttons. Send `quantity` (absolute). quantity 0 removes the line. */
    public function update(Request $request, CartItem $cartItem)
    {
        abort_unless($cartItem->user_id === $request->user()->id, 404);

        $data = $request->validate(['quantity' => 'required|integer|min:0|max:50']);

        $data['quantity'] === 0 ? $cartItem->delete() : $cartItem->update($data);

        return $this->payload($request);
    }

    /** Trash button. */
    public function destroy(Request $request, CartItem $cartItem)
    {
        abort_unless($cartItem->user_id === $request->user()->id, 404);
        $cartItem->delete();

        return $this->payload($request);
    }

    public function clear(Request $request)
    {
        $request->user()->cartItems()->delete();

        return $this->payload($request);
    }

    private function payload(Request $request): array
    {
        $items = $request->user()->cartItems()->with('menuItem')->orderBy('id')->get();
        $subtotal = round($items->sum(fn ($i) => $i->unitPrice() * $i->quantity), 2);
        $fee = $items->isEmpty() ? 0.0 : self::DELIVERY_FEE;

        return [
            'items' => CartItemResource::collection($items)->resolve(),
            'items_count' => $items->sum('quantity'),   // badge on the menu header
            'subtotal' => $subtotal,
            'delivery_fee' => $fee,
            'total' => round($subtotal + $fee, 2),
        ];
    }
}
