<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $items = $request->user()
            ->cartItems()
            ->with(['variant.product', 'variant.product.primaryImage'])
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        return view('storefront.checkout', [
            'items' => $items,
            'subtotal' => $items->sum(fn ($item) => $item->qty * $item->variant->effectivePrice()),
            'totalQty' => $items->sum('qty'),
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $user = $request->user();

        $order = DB::transaction(function () use ($request, $user) {
            $items = $user->cartItems()
                ->with('variant.product')
                ->lockForUpdate()
                ->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang kosong.',
                ]);
            }

            $variants = ProductVariant::whereIn('id', $items->pluck('product_variant_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0;
            $lines = [];

            foreach ($items as $item) {
                $variant = $variants->get($item->product_variant_id);

                if (! $variant || ! $variant->product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'Salah satu produk di keranjang sudah tidak aktif.',
                    ]);
                }

                if ($variant->stock < $item->qty) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$variant->product->name} ({$variant->size}) tidak mencukupi.",
                    ]);
                }

                $unitPrice = $variant->effectivePrice();

                $lines[] = [
                    'variant' => $variant,
                    'qty' => $item->qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $unitPrice * $item->qty,
                ];

                $subtotal += $unitPrice * $item->qty;
            }

            $shippingCost = match ($request->input('courier')) {
                'jne' => 12000,
                'jnt' => 10000,
                'sicepat' => 9000,
            };

            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'user_id' => $user->id,
                'recipient_name' => $request->input('recipient_name'),
                'phone' => $request->input('phone'),
                'shipping_address' => $request->input('shipping_address'),
                'courier' => $request->input('courier'),
                'shipping_cost' => $shippingCost,
                'subtotal' => $subtotal,
                'total_amount' => $subtotal + $shippingCost,
                'status' => 'pending',
            ]);

            foreach ($lines as $line) {
                $order->items()->create([
                    'product_variant_id' => $line['variant']->id,
                    'qty' => $line['qty'],
                    'unit_price' => $line['unit_price'],
                    'subtotal' => $line['subtotal'],
                ]);

                $line['variant']->decrement('stock', $line['qty']);
            }

            $user->cartItems()->delete();

            return $order;
        });

        return redirect()->route('orders.show', $order);
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'KNA-'.now()->format('Ymd').'-'.Str::upper(Str::random(4));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
