@extends('layouts.app')

@section('title', 'Checkout — KAINA')

@section('content')
    <h1 class="mb-6 text-xl font-semibold">Checkout</h1>

    @if ($errors->any())
        <div class="mb-4 rounded-sm border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid gap-8 lg:grid-cols-2">
        <div>
            <h2 class="mb-3 text-sm font-medium uppercase tracking-wider text-neutral-500">Ringkasan</h2>
            <div class="space-y-3">
                @foreach ($items as $item)
                    <div class="flex items-start justify-between gap-4 text-sm">
                        <div>
                            <p class="font-medium">{{ $item->variant->product->name }}</p>
                            <p class="text-neutral-500">
                                {{ $item->variant->color }} · {{ $item->variant->size }} × {{ $item->qty }}
                            </p>
                        </div>
                        <p>@money($item->qty * $item->variant->effectivePrice())</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 space-y-1 border-t border-neutral-200 pt-4 text-sm">
                <div class="flex justify-between">
                    <span class="text-neutral-500">Total item</span>
                    <span>{{ $totalQty }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-neutral-500">Subtotal</span>
                    <span>@money($subtotal)</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-neutral-500">Ongkir</span>
                    <span class="text-neutral-500">Dihitung sesuai kurir</span>
                </div>
            </div>
        </div>

        <div>
            <h2 class="mb-3 text-sm font-medium uppercase tracking-wider text-neutral-500">Pengiriman</h2>
            <form method="POST" action="{{ route('checkout.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="recipient_name" class="mb-1 block text-sm">Nama penerima</label>
                    <input type="text" id="recipient_name" name="recipient_name"
                           value="{{ old('recipient_name', auth()->user()->name) }}" required
                           class="w-full rounded-sm border border-neutral-300 px-3 py-2 text-sm focus:border-neutral-900 focus:outline-none">
                </div>

                <div>
                    <label for="phone" class="mb-1 block text-sm">Telepon</label>
                    <input type="text" id="phone" name="phone"
                           value="{{ old('phone', auth()->user()->phone) }}" required
                           class="w-full rounded-sm border border-neutral-300 px-3 py-2 text-sm focus:border-neutral-900 focus:outline-none">
                </div>

                <div>
                    <label for="shipping_address" class="mb-1 block text-sm">Alamat pengiriman</label>
                    <textarea id="shipping_address" name="shipping_address" rows="3" required
                              class="w-full rounded-sm border border-neutral-300 px-3 py-2 text-sm focus:border-neutral-900 focus:outline-none">{{ old('shipping_address', auth()->user()->address) }}</textarea>
                </div>

                <div>
                    <label for="courier" class="mb-1 block text-sm">Kurir</label>
                    <select id="courier" name="courier" required
                            class="w-full rounded-sm border border-neutral-300 px-3 py-2 text-sm focus:border-neutral-900 focus:outline-none">
                        <option value="jne" @selected(old('courier') === 'jne')>JNE — Rp 12.000</option>
                        <option value="jnt" @selected(old('courier') === 'jnt')>J&T — Rp 10.000</option>
                        <option value="sicepat" @selected(old('courier') === 'sicepat')>SiCepat — Rp 9.000</option>
                    </select>
                </div>

                <button type="submit"
                        class="w-full rounded-sm bg-neutral-900 px-4 py-2.5 text-sm text-white hover:bg-neutral-700">
                    Buat Pesanan
                </button>
            </form>
        </div>
    </div>
@endsection
