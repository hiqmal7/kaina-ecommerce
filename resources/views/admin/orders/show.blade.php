@extends('layouts.admin')

@section('title', $order->order_number.' — Admin')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-neutral-500 underline underline-offset-4">
            &larr; Pesanan
        </a>
        <div class="mt-2 flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-xl font-semibold">{{ $order->order_number }}</h1>
            <span class="rounded-sm bg-neutral-100 px-3 py-1 text-xs uppercase tracking-wide">
                {{ $order->status }}
            </span>
        </div>
        <p class="mt-1 text-sm text-neutral-500">{{ $order->created_at->format('d M Y H:i') }}</p>
    </div>

    <div class="grid gap-8 lg:grid-cols-2">
        <div>
            <h2 class="mb-3 text-sm font-medium uppercase tracking-wider text-neutral-500">Item</h2>
            <div class="space-y-3">
                @foreach ($order->items as $item)
                    <div class="flex items-start justify-between gap-4 text-sm">
                        <div>
                            <p class="font-medium">{{ $item->variant->product->name }}</p>
                            <p class="text-neutral-500">
                                SKU {{ $item->variant->sku }} · {{ $item->variant->color }} ·
                                {{ $item->variant->size }} × {{ $item->qty }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p>@money($item->unit_price) / pcs</p>
                            <p class="font-medium">@money($item->subtotal)</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 space-y-1 border-t border-neutral-200 pt-4 text-sm">
                <div class="flex justify-between">
                    <span class="text-neutral-500">Subtotal</span>
                    <span>@money($order->subtotal)</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-neutral-500">Ongkir ({{ strtoupper($order->courier ?? '-') }})</span>
                    <span>@money($order->shipping_cost)</span>
                </div>
                <div class="flex justify-between font-medium">
                    <span>Total</span>
                    <span>@money($order->total_amount)</span>
                </div>
            </div>

            <div class="mt-6 rounded-sm border border-neutral-200 p-4 text-sm">
                <p class="font-medium">Pengiriman</p>
                <p class="mt-2 text-neutral-600">{{ $order->recipient_name }} · {{ $order->phone }}</p>
                <p class="mt-1 whitespace-pre-line text-neutral-600">{{ $order->shipping_address }}</p>
                @if ($order->tracking_number)
                    <p class="mt-2 border-t border-neutral-100 pt-2">
                        Resi: <span class="font-medium">{{ $order->tracking_number }}</span>
                    </p>
                @endif
                @if ($order->paid_at)
                    <p class="mt-2 text-neutral-500">Dibayar: {{ $order->paid_at->format('d M Y H:i') }}</p>
                @endif
            </div>
        </div>

        <div>
            <h2 class="mb-3 text-sm font-medium uppercase tracking-wider text-neutral-500">Update Status</h2>

            @php $allowed = \App\Models\Order::TRANSITIONS[$order->status] ?? []; @endphp

            @if ($allowed === [])
                <p class="text-sm text-neutral-500">
                    Status <strong>{{ $order->status }}</strong> bersifat final — tidak bisa diubah lagi.
                </p>
            @else
                <form method="POST" action="{{ route('admin.orders.status', $order) }}"
                      class="max-w-sm space-y-4" x-data="{ status: '{{ old('status') }}' }">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="status" class="mb-1 block text-sm">Status baru</label>
                        <select id="status" name="status" x-model="status" required
                                class="w-full rounded-sm border border-neutral-300 px-3 py-2 text-sm focus:border-neutral-900 focus:outline-none">
                            <option value="">Pilih status...</option>
                            @foreach ($allowed as $option)
                                <option value="{{ $option }}" @selected(old('status') === $option)>
                                    {{ ucfirst($option) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div x-show="status === 'shipped'" x-cloak>
                        <label for="tracking_number" class="mb-1 block text-sm">Nomor resi (wajib untuk shipped)</label>
                        <input type="text" id="tracking_number" name="tracking_number"
                               value="{{ old('tracking_number', $order->tracking_number) }}"
                               class="w-full rounded-sm border border-neutral-300 px-3 py-2 text-sm focus:border-neutral-900 focus:outline-none">
                    </div>

                    <button type="submit"
                            class="rounded-sm bg-neutral-900 px-5 py-2.5 text-sm text-white hover:bg-neutral-700">
                        Perbarui Status
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection
