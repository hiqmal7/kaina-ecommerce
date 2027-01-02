@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-normal tracking-tight">Checkout</h1>

    <form method="POST" action="{{ route('checkout.store') }}" class="mt-8 grid grid-cols-1 gap-10 lg:grid-cols-12">
        @csrf

        <div class="space-y-5 lg:col-span-7">
            <h2 class="text-xs uppercase tracking-wider text-zinc-500">Shipping Details</h2>

            <div>
                <label for="recipient_name" class="block text-xs text-zinc-600">Recipient Name</label>
                <input
                    id="recipient_name"
                    type="text"
                    name="recipient_name"
                    value="{{ old('recipient_name', auth()->user()->name) }}"
                    required
                    class="mt-1.5 w-full border border-zinc-300 bg-white px-3 py-2.5 text-sm focus:border-zinc-900 focus:outline-none"
                >
            </div>

            <div>
                <label for="phone" class="block text-xs text-zinc-600">Phone</label>
                <input
                    id="phone"
                    type="text"
                    name="phone"
                    value="{{ old('phone', auth()->user()->phone) }}"
                    required
                    class="mt-1.5 w-full border border-zinc-300 bg-white px-3 py-2.5 text-sm focus:border-zinc-900 focus:outline-none"
                >
            </div>

            <div>
                <label for="shipping_address" class="block text-xs text-zinc-600">Shipping Address</label>
                <textarea
                    id="shipping_address"
                    name="shipping_address"
                    rows="3"
                    required
                    class="mt-1.5 w-full border border-zinc-300 bg-white px-3 py-2.5 text-sm focus:border-zinc-900 focus:outline-none"
                >{{ old('shipping_address', auth()->user()->address) }}</textarea>
            </div>

            <div>
                <label for="courier" class="block text-xs text-zinc-600">Courier</label>
                <select
                    id="courier"
                    name="courier"
                    required
                    class="mt-1.5 w-full border border-zinc-300 bg-white px-3 py-2.5 text-sm focus:border-zinc-900 focus:outline-none"
                >
                    <option value="jne" @selected(old('courier') === 'jne')>JNE — Rp12.000</option>
                    <option value="jnt" @selected(old('courier') === 'jnt')>J&amp;T — Rp10.000</option>
                    <option value="sicepat" @selected(old('courier') === 'sicepat')>SiCepat — Rp9.000</option>
                </select>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="border border-zinc-200 bg-zinc-50 p-6">
                <h2 class="text-xs uppercase tracking-wider text-zinc-500">Order Summary</h2>

                <div class="mt-4 divide-y divide-zinc-200 border-t border-b border-zinc-200 text-xs">
                    @foreach($items as $item)
                        @php $variant = $item->variant; @endphp
                        <div class="flex items-start justify-between gap-4 py-3">
                            <div>
                                <p class="text-sm text-zinc-900">{{ $variant->product->name }}</p>
                                <p class="text-zinc-500">{{ $variant->color }} · {{ $variant->size }} × {{ $item->qty }}</p>
                            </div>
                            <span class="tabular-nums text-zinc-900">@money($variant->effectivePrice() * $item->qty)</span>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 space-y-2 text-xs">
                    <div class="flex justify-between text-zinc-600">
                        <span>Subtotal</span>
                        <span class="tabular-nums">@money($subtotal)</span>
                    </div>
                    <div class="flex justify-between text-zinc-600">
                        <span>Shipping</span>
                        <span>Calculated on submit</span>
                    </div>
                </div>

                <button
                    type="submit"
                    class="mt-6 w-full bg-zinc-900 py-3 text-xs uppercase tracking-widest text-white hover:bg-zinc-800"
                >
                    Place Order
                </button>
            </div>
        </div>
    </form>
@endsection
