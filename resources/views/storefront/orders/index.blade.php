@extends('layouts.app')

@section('title', 'Pesanan Saya — KAINA')

@section('content')
    <h1 class="mb-6 text-xl font-semibold">Pesanan Saya</h1>

    @if ($orders->isEmpty())
        <p class="text-sm text-neutral-500">Belum ada pesanan.</p>
        <a href="{{ route('products.index') }}" class="mt-4 inline-block text-sm underline underline-offset-4">
            Mulai belanja
        </a>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-neutral-200 text-left text-neutral-500">
                        <th class="py-3 pr-4 font-medium">No. Pesanan</th>
                        <th class="py-3 pr-4 font-medium">Tanggal</th>
                        <th class="py-3 pr-4 font-medium">Status</th>
                        <th class="py-3 pr-4 text-right font-medium">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr class="border-b border-neutral-100">
                            <td class="py-3 pr-4">
                                <a href="{{ route('orders.show', $order) }}" class="underline underline-offset-4">
                                    {{ $order->order_number }}
                                </a>
                            </td>
                            <td class="py-3 pr-4 text-neutral-500">{{ $order->created_at->format('d M Y') }}</td>
                            <td class="py-3 pr-4">
                                <span class="rounded-sm bg-neutral-100 px-2 py-0.5 text-xs uppercase tracking-wide">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="py-3 pr-4 text-right">@money($order->total_amount)</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
