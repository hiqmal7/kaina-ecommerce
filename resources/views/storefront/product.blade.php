@extends('layouts.app')

@section('title', $product->name.' — KAINA')

@section('content')
    <div class="grid gap-8 lg:grid-cols-2">
        <div>
            @if ($product->images->isNotEmpty())
                <div class="aspect-[3/4] overflow-hidden bg-neutral-100">
                    <img id="main-image" src="{{ asset('storage/'.$product->images->first()->image_path) }}"
                         alt="{{ $product->name }}" class="h-full w-full object-cover">
                </div>
                @if ($product->images->count() > 1)
                    <div class="mt-3 flex gap-2">
                        @foreach ($product->images as $image)
                            <button type="button" class="h-16 w-16 overflow-hidden border border-neutral-200"
                                    onclick="document.getElementById('main-image').src='{{ asset('storage/'.$image->image_path) }}'">
                                <img src="{{ asset('storage/'.$image->image_path) }}" alt=""
                                     class="h-full w-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="flex aspect-[3/4] items-center justify-center bg-neutral-100 text-sm text-neutral-400">
                    {{ $product->category->name }}
                </div>
            @endif
        </div>

        <div x-data="productPicker()" class="flex flex-col">
            <p class="text-sm uppercase tracking-wider text-neutral-500">{{ $product->category->name }}</p>
            <h1 class="mt-1 text-2xl font-semibold">{{ $product->name }}</h1>
            <p class="mt-2 text-xl" x-text="priceLabel"></p>

            @if ($variants->isNotEmpty())
                <div class="mt-6">
                    <p class="mb-2 text-sm font-medium">Warna</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($variants->unique('color') as $variant)
                            <button type="button"
                                    class="flex items-center gap-2 rounded-sm border px-3 py-1.5 text-sm"
                                    :class="color === '{{ $variant->color }}' ? 'border-neutral-900' : 'border-neutral-200'"
                                    @click="color = '{{ $variant->color }}'; size = null; variantId = null; stock = null">
                                <span class="h-3.5 w-3.5 rounded-full border border-neutral-200"
                                      style="background-color: {{ $variant->color_hex }}"></span>
                                {{ $variant->color }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="mt-4">
                    <p class="mb-2 text-sm font-medium">Ukuran</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($variants as $variant)
                            <button type="button"
                                    class="rounded-sm border px-3 py-1.5 text-sm disabled:opacity-40"
                                    :disabled="color !== '{{ $variant->color }}' || {{ $variant->stock }} < 1"
                                    :class="size === '{{ $variant->size }}' && color === '{{ $variant->color }}' ? 'border-neutral-900 bg-neutral-900 text-white' : 'border-neutral-200'"
                                    @click="select('{{ $variant->color }}', '{{ $variant->size }}', {{ $variant->price_override ?? $product->base_price }}, {{ $variant->stock }}, {{ $variant->id }})">
                                    {{ $variant->size }}
                            </button>
                        @endforeach
                    </div>
                    <p class="mt-2 text-sm text-neutral-500" x-show="stock !== null"
                       x-text="stock > 0 ? stock + ' tersedia' : 'Habis'"></p>
                </div>

                <form method="POST" action="{{ route('cart.items.store') }}" class="mt-6">
                    @csrf
                    <input type="hidden" name="product_variant_id" x-model="variantId">
                    <input type="hidden" name="qty" value="1">
                    <button type="submit"
                            class="w-full rounded-sm bg-neutral-900 px-4 py-3 text-sm text-white hover:bg-neutral-700 disabled:opacity-40"
                            :disabled="!size">
                        Tambah ke Keranjang
                    </button>
                </form>
            @endif

            <div class="mt-8 border-t border-neutral-200 pt-6 text-sm leading-relaxed text-neutral-600">
                <p>{!! nl2br(e($product->description)) !!}</p>
                @if ($product->material_care)
                    <p class="mt-3 text-neutral-500"><span class="font-medium text-neutral-700">Material & perawatan:</span><br>
                        {!! nl2br(e($product->material_care)) !!}</p>
                @endif
            </div>
        </div>
    </div>

    <script>
        function productPicker() {
            return {
                color: @js($variants->first()?->color),
                size: null,
                variantId: null,
                price: @js($product->base_price),
                stock: null,
                get priceLabel() {
                    return 'Rp ' + Number(this.price).toLocaleString('id-ID');
                },
                select(color, size, price, stock, variantId) {
                    this.color = color;
                    this.size = size;
                    this.variantId = variantId;
                    this.price = price;
                    this.stock = stock;
                },
            };
        }
    </script>
@endsection
