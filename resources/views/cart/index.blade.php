@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-normal tracking-tight">Cart</h1>

    @if($items->isEmpty())
        <div class="mt-8 border-t border-zinc-200 py-12 text-sm text-zinc-500">
            <p>Your cart is empty.</p>
            <a href="{{ route('products.index') }}" class="mt-4 inline-block bg-zinc-900 px-5 py-2.5 text-xs uppercase tracking-wider text-white">
                Browse Catalog
            </a>
        </div>
    @else
        <div class="mt-8 grid grid-cols-1 gap-10 lg:grid-cols-12">
            <div class="divide-y divide-zinc-200 border-t border-b border-zinc-200 lg:col-span-8">
                @foreach($items as $item)
                    @php
                        $variant = $item->variant;
                        $product = $variant->product;
                        $image = $product->primaryImage ?? $product->images->first();
                        $lineTotal = $variant->effectivePrice() * $item->qty;
                    @endphp
                    <div class="flex gap-4 py-5">
                        <a href="{{ route('products.show', $product->slug) }}" class="h-24 w-20 shrink-0 overflow-hidden bg-zinc-100">
                            @if($image)
                                <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                            @endif
                        </a>

                        <div class="flex flex-1 flex-col justify-between gap-3 sm:flex-row sm:items-start">
                            <div>
                                <a href="{{ route('products.show', $product->slug) }}" class="text-sm font-medium text-zinc-900">
                                    {{ $product->name }}
                                </a>
                                <p class="mt-1 text-xs text-zinc-500">
                                    {{ $variant->color }} · {{ $variant->size }}
                                </p>
                                <p class="mt-1 text-xs tabular-nums text-zinc-600">
                                    @money($variant->effectivePrice())
                                </p>
                            </div>

                            <div class="flex items-center gap-4">
                                <form method="POST" action="{{ route('cart.items.update', $item) }}" class="flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <label for="qty-{{ $item->id }}" class="sr-only">Quantity</label>
                                    <input
                                        id="qty-{{ $item->id }}"
                                        type="number"
                                        name="qty"
                                        value="{{ $item->qty }}"
                                        min="1"
                                        max="{{ $variant->stock }}"
                                        class="w-16 border border-zinc-300 px-2 py-1.5 text-center text-xs tabular-nums"
                                    >
                                    <button type="submit" class="border border-zinc-300 px-2.5 py-1.5 text-xs hover:border-zinc-900">
                                        Update
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('cart.items.destroy', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-zinc-500 underline underline-offset-4 hover:text-zinc-900">
                                        Remove
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="text-right text-sm tabular-nums text-zinc-900">
                            @money($lineTotal)
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="lg:col-span-4">
                <div class="border border-zinc-200 bg-zinc-50 p-6">
                    <h2 class="text-xs uppercase tracking-wider text-zinc-500">Summary</h2>
                    <div class="mt-4 flex items-baseline justify-between text-sm">
                        <span>Subtotal</span>
                        <span class="tabular-nums font-medium">@money($subtotal)</span>
                    </div>
                    <p class="mt-2 text-xs text-zinc-500">Shipping calculated at checkout.</p>
                    <a
                        href="{{ route('checkout.index') }}"
                        class="mt-6 block w-full bg-zinc-900 py-3 text-center text-xs uppercase tracking-widest text-white hover:bg-zinc-800"
                    >
                        Checkout
                    </a>
                </div>
            </div>
        </div>
    @endif
@endsection
