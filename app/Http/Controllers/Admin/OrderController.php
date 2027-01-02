<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->with('user')
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->string('status'));
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('order_number', 'like', '%'.$request->string('q').'%');
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => array_keys(Order::TRANSITIONS),
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.variant.product']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $status = $request->string('status')->toString();

        if ($status === 'cancelled') {
            $this->cancel($order);

            return redirect()->route('admin.orders.show', $order)->with('success', 'Pesanan dibatalkan, stok dikembalikan.');
        }

        $data = ['status' => $status];

        if ($status === 'shipped') {
            $data['tracking_number'] = $request->input('tracking_number');
        }

        if ($status === 'paid' && $order->paid_at === null) {
            $data['paid_at'] = now();
        }

        $order->update($data);

        return redirect()->route('admin.orders.show', $order)->with('success', 'Status pesanan diperbarui.');
    }

    private function cancel(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $fresh = Order::whereKey($order->id)->lockForUpdate()->first();

            if ($fresh->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan sudah pernah dibatalkan.',
                ]);
            }

            if (! in_array('cancelled', Order::TRANSITIONS[$fresh->status] ?? [], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Transisi status tidak diizinkan.',
                ]);
            }

            $items = $fresh->items()->get();

            $variantIds = $items->pluck('product_variant_id');

            ProductVariant::whereIn('id', $variantIds)->lockForUpdate()->get();

            foreach ($items as $item) {
                ProductVariant::whereKey($item->product_variant_id)->increment('stock', $item->qty);
            }

            $fresh->update(['status' => 'cancelled']);
        });
    }
}
