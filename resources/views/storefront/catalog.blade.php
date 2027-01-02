@extends('layouts.app')

@section('content')
    <div class="border-b border-zinc-200 pb-6">
        <h1 class="text-2xl font-normal tracking-tight">Catalog</h1>

        <form method="GET" action="{{ route('products.index') }}" class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-12">
            <select
                name="category"
                class="border border-zinc-300 bg-white px-3 py-2 text-xs text-zinc-900 focus:border-zinc-900 focus:outline-none sm:col-span-3"
            >
                <option value="">All Categories</option>
                <option value="shirts" @selected(request('category') === 'shirts')>Shirts</option>
                <option value="pants" @selected(request('category') === 'pants')>Pants</option>
            </select>

            <input
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="Search products"
                class="border border-zinc-300 bg-white px-3 py-2 text-xs text-zinc-900 placeholder:text-zinc-400 focus:border-zinc-900 focus:outline-none sm:col-span-5"
            >

            <select
                name="sort"
                class="border border-zinc-300 bg-white px-3 py-2 text-xs text-zinc-900 focus:border-zinc-900 focus:outline-none sm:col-span-2"
            >
                <option value="latest" @selected(request('sort', 'latest') === 'latest')>Latest</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: Low to High</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: High to Low</option>
            </select>

            <div class="flex gap-2 sm:col-span-2">
                <button type="submit" class="w-full bg-zinc-900 px-4 py-2 text-xs uppercase tracking-wider text-white">
                    Apply
                </button>
                @if(request()->hasAny(['category', 'q', 'sort']))
                    <a href="{{ route('products.index') }}" class="border border-zinc-300 px-3 py-2 text-xs text-zinc-600 hover:text-zinc-900">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="mt-8 grid grid-cols-2 gap-x-4 gap-y-8 lg:grid-cols-4 lg:gap-x-6">
        @forelse($products as $product)
            @php $image = $product->primaryImage ?? $product->images->first(); @endphp
            <a href="{{ route('products.show', $product->slug) }}" class="group block">
                <div class="aspect-[3/4] overflow-hidden bg-zinc-100">
                    @if($image)
                        <img
                            src="{{ asset('storage/' . $image->image_path) }}"
                            alt="{{ $product->name }}"
                            class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]"
                            loading="lazy"
                        >
                    @endif
                </div>
                <div class="mt-2.5 flex items-baseline justify-between gap-2 text-sm">
                    <span class="truncate">{{ $product->name }}</span>
                    <span class="shrink-0 tabular-nums text-zinc-600">@money($product->base_price)</span>
                </div>
            </a>
        @empty
            <p class="col-span-full py-12 text-center text-sm text-zinc-500">No products match the current filter.</p>
        @endforelse
    </div>

    @if(method_exists($products, 'links') && $products->hasPages())
        <div class="mt-10 border-t border-zinc-200 pt-6">
            {{ $products->withQueryString()->links() }}
        </div>
    @endif
@endsection
