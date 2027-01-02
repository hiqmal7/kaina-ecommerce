@extends('layouts.app')

@section('title', $order->order_number.' — KAINA')

@section('content')
    <a href="{{ route('orders.index') }}" class="text-sm text-neutral-500 underline underline-offset-4">
        &larr; Pesanan Saya
    </a>

    <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold">{{ $order->order_number }}</h1>
            <p class="mt-1 text-sm text-neutral-500">{{ $order->created_at->format('d M Y H:i') }}</p>
        </div>
        <span class="rounded-sm bg-neutral-100 px-3 py-1 text-xs uppercase tracking-wide">
            {{ $order->status }}
        </span>
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-2">
        <div>
            <h2 class="mb-3 text-sm font-medium uppercase tracking-wider text-neutral-500">Item</h2>
            <div class="space-y-3">
                @foreach ($order->items as $item)
                    <div class="flex items-start justify-between gap-4 text-sm">
                        <div>
                            <p class="font-medium">{{ $item->variant->product->name }}</p>
                            <p class="text-neutral-500">
                                {{ $item->variant->color }} · {{ $item->variant->size }} × {{ $item->qty }}
                            </p>
                            <p class="text-neutral-500">@money($item->unit_price) / pcs</p>
                        </div>
                        <p>@money($item->subtotal)</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 space-y-1 border-t border-neutral-200 pt-4 text-sm">
                <div class="flex justify-between">
                    <span class="text-neutral-500">Subtotal</span>
                    <span>@money($order->subtotal)</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-neutral-500">Ongkir ({{ strtoupper($order->courier) }})</span>
                    <span>@money($order->shipping_cost)</span>
                </div>
                <div class="flex justify-between font-medium">
                    <span>Total</span>
                    <span>@money($order->total_amount)</span>
                </div>
            </div>
        </div>

        <div>
            <h2 class="mb-3 text-sm font-medium uppercase tracking-wider text-neutral-500">Pengiriman</h2>
            <div class="rounded-sm border border-neutral-200 p-4 text-sm">
                <p class="font-medium">{{ $order->recipient_name }}</p>
                <p class="mt-1 text-neutral-500">{{ $order->phone }}</p>
                <p class="mt-2 whitespace-pre-line text-neutral-600">{{ $order->shipping_address }}</p>

                @if ($order->tracking_number)
                    <p class="mt-3 border-t border-neutral-100 pt-3 text-neutral-500">
                        Resi: <span class="font-medium text-neutral-700">{{ $order->tracking_number }}</span>
                    </p>
                @endif
            </div>
        </div>
    </div>
@endsection
