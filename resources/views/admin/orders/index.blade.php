@extends('layouts.admin')

@section('title', 'Pesanan — Admin')

@section('content')
    <h1 class="mb-6 text-xl font-semibold">Pesanan</h1>

    <form method="GET" action="{{ route('admin.orders.index') }}"
          class="mb-6 flex flex-wrap items-center gap-3 text-sm">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari no. pesanan..."
               class="w-56 rounded-sm border border-neutral-300 px-3 py-2 focus:border-neutral-900 focus:outline-none">

        <select name="status" class="rounded-sm border border-neutral-300 px-3 py-2 focus:border-neutral-900 focus:outline-none">
            <option value="">Semua status</option>
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>

        <button type="submit" class="rounded-sm bg-neutral-900 px-4 py-2 text-white hover:bg-neutral-700">
            Terapkan
        </button>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-neutral-200 text-left text-neutral-500">
                    <th class="py-3 pr-4 font-medium">No. Pesanan</th>
                    <th class="py-3 pr-4 font-medium">Pelanggan</th>
                    <th class="py-3 pr-4 font-medium">Tanggal</th>
                    <th class="py-3 pr-4 font-medium">Status</th>
                    <th class="py-3 pr-4 text-right font-medium">Total</th>
                    <th class="py-3 pr-4"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr class="border-b border-neutral-100">
                        <td class="py-3 pr-4 font-medium">{{ $order->order_number }}</td>
                        <td class="py-3 pr-4 text-neutral-600">{{ $order->user?->name ?? '—' }}</td>
                        <td class="py-3 pr-4 text-neutral-500">{{ $order->created_at->format('d M Y') }}</td>
                        <td class="py-3 pr-4">
                            <span class="rounded-sm bg-neutral-100 px-2 py-0.5 text-xs uppercase tracking-wide">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="py-3 pr-4 text-right">@money($order->total_amount)</td>
                        <td class="py-3 pr-4 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="underline underline-offset-4">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-6 text-center text-neutral-500">Tidak ada pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
@endsection
