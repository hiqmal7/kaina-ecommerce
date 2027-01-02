@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-normal tracking-tight">Orders</h1>

    @if($orders->isEmpty())
        <div class="mt-8 border-t border-zinc-200 py-12 text-sm text-zinc-500">
            <p>No orders yet.</p>
            <a href="{{ route('products.index') }}" class="mt-4 inline-block bg-zinc-900 px-5 py-2.5 text-xs uppercase tracking-wider text-white">
                Shop Collection
            </a>
        </div>
    @else
        <div class="mt-8 divide-y divide-zinc-200 border-t border-b border-zinc-200">
            @foreach($orders as $order)
                <a href="{{ route('orders.show', $order->order_number) }}" class="flex flex-col justify-between gap-2 py-4 text-sm hover:bg-zinc-50 sm:flex-row sm:items-center sm:px-2">
                    <div>
                        <p class="font-medium tabular-nums">{{ $order->order_number }}</p>
                        <p class="text-xs text-zinc-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="flex items-center gap-6">
                        <span class="border border-zinc-300 px-2.5 py-0.5 text-[11px] uppercase tracking-wider text-zinc-700">
                            {{ $order->status }}
                        </span>
                        <span class="tabular-nums font-medium">@money($order->total_amount)</span>
                    </div>
                </a>
            @endforeach
        </div>

        @if(method_exists($orders, 'links') && $orders->hasPages())
            <div class="mt-8">{{ $orders->links() }}</div>
        @endif
    @endif
@endsection
