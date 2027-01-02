@extends('layouts.app')

@section('title', 'Keranjang — KAINA')

@section('content')
    <h1 class="mb-6 text-xl font-semibold">Keranjang</h1>

    @if (session('success'))
        <div class="mb-4 rounded-sm border border-neutral-200 bg-neutral-50 px-4 py-3 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if ($items->isEmpty())
        <p class="text-sm text-neutral-500">Keranjang kosong.</p>
        <a href="{{ route('products.index') }}" class="mt-4 inline-block text-sm underline underline-offset-4">
            Mulai belanja
        </a>
    @else
        <div class="space-y-4">
            @foreach ($items as $item)
                <div class="flex gap-4 border-b border-neutral-100 pb-4">
                    <div class="h-24 w-20 shrink-0 overflow-hidden bg-neutral-100">
                        @if ($item->variant->product->primaryImage)
                            <img src="{{ asset('storage/'.$item->variant->product->primaryImage->image_path) }}"
                                 alt="{{ $item->variant->product->name }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center text-xs text-neutral-400">
                                {{ $item->variant->product->category->name ?? '' }}
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-1 flex-col justify-between">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <a href="{{ route('products.show', $item->variant->product) }}" class="text-sm font-medium hover:underline">
                                    {{ $item->variant->product->name }}
                                </a>
                                <p class="mt-1 text-sm text-neutral-500">
                                    {{ $item->variant->color }} · {{ $item->variant->size }}
                                </p>
                                <p class="mt-1 text-sm text-neutral-500">@money($item->variant->effectivePrice())</p>
                            </div>

                            <form method="POST" action="{{ route('cart.items.destroy', $item) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-neutral-500 hover:text-neutral-900">Hapus</button>
                            </form>
                        </div>

                        <form method="POST" action="{{ route('cart.items.update', $item) }}" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="qty" value="{{ $item->qty }}" min="1"
                                   max="{{ $item->variant->stock }}"
                                   class="w-20 rounded-sm border border-neutral-300 px-2 py-1 text-sm focus:border-neutral-900 focus:outline-none">
                            <button type="submit" class="text-sm underline underline-offset-4">Perbarui</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6 flex flex-col items-end gap-3">
            <div class="flex gap-8 text-sm">
                <span class="text-neutral-500">Total item: {{ $totalQty }}</span>
                <span class="font-medium">Subtotal: @money($subtotal)</span>
            </div>
            <a href="{{ route('checkout.create') }}"
               class="rounded-sm bg-neutral-900 px-6 py-2.5 text-sm text-white hover:bg-neutral-700">
                Checkout
            </a>
        </div>
    @endif
@endsection
