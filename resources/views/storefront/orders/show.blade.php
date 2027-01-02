@extends('layouts.app')

@section('content')
    <div class="flex flex-col justify-between gap-4 border-b border-zinc-200 pb-6 sm:flex-row sm:items-end">
        <div>
            <a href="{{ route('orders.index') }}" class="text-xs text-zinc-500 underline underline-offset-4 hover:text-zinc-900">
                Back to Orders
            </a>
            <h1 class="mt-2 text-2xl font-normal tabular-nums">{{ $order->order_number }}</h1>
            <p class="mt-1 text-xs text-zinc-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>

        <span class="w-fit border border-zinc-900 px-3 py-1 text-xs uppercase tracking-wider">
            {{ $order->status }}
        </span>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-10 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <h2 class="text-xs uppercase tracking-wider text-zinc-500">Items</h2>
            <div class="mt-3 divide-y divide-zinc-200 border-t border-b border-zinc-200">
                @foreach($order->items as $item)
                    @php $variant = $item->variant; @endphp
                    <div class="flex items-start justify-between gap-4 py-4 text-sm">
                        <div>
                            <p class="text-zinc-900">{{ $variant?->product?->name ?? 'Product' }}</p>
                            <p class="mt-0.5 text-xs text-zinc-500">
                                {{ $variant?->color }} · {{ $variant?->size }} × {{ $item->qty }}
                            </p>
                            <p class="mt-0.5 text-xs tabular-nums text-zinc-600">@money($item->unit_price)</p>
                        </div>
                        <span class="tabular-nums font-medium">@money($item->unit_price * $item->qty)</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="space-y-6 lg:col-span-4">
            <div class="border border-zinc-200 bg-zinc-50 p-5 text-xs">
                <h2 class="uppercase tracking-wider text-zinc-500">Shipping</h2>
                <p class="mt-3 font-medium text-zinc-900">{{ $order->recipient_name }}</p>
                <p class="mt-1 text-zinc-600">{{ $order->phone }}</p>
                <p class="mt-1 leading-relaxed text-zinc-600">{{ $order->shipping_address }}</p>
                <p class="mt-3 text-zinc-500 uppercase">Courier: {{ $order->courier }}</p>
                @if($order->tracking_number)
                    <p class="mt-1 text-zinc-900">Tracking: <span class="tabular-nums">{{ $order->tracking_number }}</span></p>
                @endif
            </div>

            <div class="border border-zinc-200 p-5 text-xs">
                <h2 class="uppercase tracking-wider text-zinc-500">Totals</h2>
                <div class="mt-3 space-y-2">
                    <div class="flex justify-between text-zinc-600">
                        <span>Subtotal</span>
                        <span class="tabular-nums">@money($order->subtotal)</span>
                    </div>
                    <div class="flex justify-between text-zinc-600">
                        <span>Shipping</span>
                        <span class="tabular-nums">@money($order->shipping_cost)</span>
                    </div>
                    <div class="flex justify-between border-t border-zinc-200 pt-2 text-sm font-medium text-zinc-900">
                        <span>Total</span>
                        <span class="tabular-nums">@money($order->total_amount)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
