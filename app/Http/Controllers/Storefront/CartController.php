<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCartItemRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Models\CartItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $items = $request->user()
            ->cartItems()
            ->with(['variant.product', 'variant.product.primaryImage', 'variant.product.category'])
            ->get();

        return view('storefront.cart', [
            'items' => $items,
            'subtotal' => $items->sum(fn (CartItem $item) => $item->qty * $item->variant->effectivePrice()),
            'totalQty' => $items->sum('qty'),
        ]);
    }

    public function store(StoreCartItemRequest $request): RedirectResponse
    {
        $user = $request->user();
        $variantId = $request->integer('product_variant_id');
        $qty = $request->integer('qty');

        $item = $user->cartItems()->where('product_variant_id', $variantId)->first();

        if ($item) {
            $item->increment('qty', $qty);
        } else {
            $user->cartItems()->create([
                'product_variant_id' => $variantId,
                'qty' => $qty,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Ditambahkan ke keranjang.');
    }

    public function update(UpdateCartItemRequest $request, CartItem $cartItem): RedirectResponse
    {
        $cartItem->update(['qty' => $request->integer('qty')]);

        return redirect()->route('cart.index')->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Item dihapus dari keranjang.');
    }
}
