@extends('layouts.app')

@section('content')
    <section class="border-b border-zinc-200 pb-12">
        <p class="text-xs uppercase tracking-[0.2em] text-zinc-500">KAINA</p>
        <h1 class="mt-2 max-w-xl text-3xl font-normal tracking-tight sm:text-4xl">
            Everyday shirts and tailored pants.
        </h1>
        <div class="mt-6 flex gap-3">
            <a href="{{ route('products.index') }}" class="bg-zinc-900 px-5 py-2.5 text-xs uppercase tracking-wider text-white">
                Shop All
            </a>
            <a href="{{ route('products.index', ['category' => 'pants']) }}" class="border border-zinc-300 px-5 py-2.5 text-xs uppercase tracking-wider">
                Pants
            </a>
        </div>
    </section>

    <section class="mt-10">
        <div class="mb-6 flex items-baseline justify-between">
            <h2 class="text-sm uppercase tracking-wider text-zinc-600">Featured</h2>
            <a href="{{ route('products.index') }}" class="text-xs underline underline-offset-4">View all</a>
        </div>

        <div class="grid grid-cols-2 gap-x-4 gap-y-8 lg:grid-cols-4 lg:gap-x-6">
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
                <p class="col-span-full text-sm text-zinc-500">Belum ada produk.</p>
            @endforelse
        </div>
    </section>
@endsection
