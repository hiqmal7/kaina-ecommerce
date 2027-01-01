@extends('layouts.app')

@section('title', 'KAINA — Minimalist Apparel')

@section('content')
    <section class="mb-10">
        <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">Minimalist Apparel</h1>
        <p class="mt-2 max-w-xl text-neutral-500">Shirts & pants yang bersih, nyaman, dan siap dipakai setiap hari.</p>
        <a href="{{ route('products.index') }}"
           class="mt-4 inline-block rounded-sm bg-neutral-900 px-5 py-2.5 text-sm text-white hover:bg-neutral-700">
            Lihat Katalog
        </a>
    </section>

    <section>
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-sm font-medium uppercase tracking-wider text-neutral-500">Terbaru</h2>
            <a href="{{ route('products.index') }}" class="text-sm underline underline-offset-4">Semua</a>
        </div>

        @if ($products->isEmpty())
            <p class="text-sm text-neutral-500">Belum ada produk.</p>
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
        @endif
    </section>
@endsection
