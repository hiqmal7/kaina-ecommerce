@extends('layouts.app')

@section('title', 'Katalog — KAINA')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-xl font-semibold">Katalog</h1>

        <form method="GET" action="{{ route('products.index') }}" class="flex flex-wrap items-center gap-3 text-sm">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk..."
                   class="w-40 rounded-sm border border-neutral-300 px-3 py-2 focus:border-neutral-900 focus:outline-none sm:w-52">

            <select name="category" class="rounded-sm border border-neutral-300 px-3 py-2 focus:border-neutral-900 focus:outline-none">
                <option value="">Semua kategori</option>
                <option value="shirts" @selected(request('category') === 'shirts')>Shirts</option>
                <option value="pants" @selected(request('category') === 'pants')>Pants</option>
            </select>

            <select name="sort" class="rounded-sm border border-neutral-300 px-3 py-2 focus:border-neutral-900 focus:outline-none">
                <option value="latest" @selected($sort === 'latest')>Terbaru</option>
                <option value="price_asc" @selected($sort === 'price_asc')>Harga terendah</option>
                <option value="price_desc" @selected($sort === 'price_desc')>Harga tertinggi</option>
            </select>

            <button type="submit" class="rounded-sm bg-neutral-900 px-4 py-2 text-white hover:bg-neutral-700">
                Terapkan
            </button>
        </form>
    </div>

    @if ($products->isEmpty())
        <p class="text-sm text-neutral-500">Tidak ada produk yang cocok.</p>
    @else
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($products as $product)
                <a href="{{ route('products.show', $product) }}" class="group">
                    <div class="aspect-[3/4] overflow-hidden bg-neutral-100">
                        @if ($product->primaryImage)
                            <img src="{{ asset('storage/'.$product->primaryImage->image_path) }}"
                                 alt="{{ $product->name }}"
                                 class="h-full w-full object-cover transition group-hover:scale-105">
                        @else
                            <div class="flex h-full items-center justify-center text-xs text-neutral-400">
                                {{ $product->category->name }}
                            </div>
                        @endif
                    </div>
                    <div class="mt-2">
                        <p class="text-sm font-medium">{{ $product->name }}</p>
                        <p class="text-sm text-neutral-500">@money($product->base_price)</p>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    @endif
@endsection
