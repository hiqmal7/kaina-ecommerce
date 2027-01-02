@extends('layouts.app')

@section('content')
    @php
        $variants = $product->variants->map(fn ($v) => [
            'id' => $v->id,
            'color' => $v->color,
            'color_hex' => $v->color_hex,
            'size' => $v->size,
            'stock' => (int) $v->stock,
            'price' => (int) $v->effectivePrice(),
        ])->values();

        $colors = $variants->unique('color')->values();
        $sizes = ['S', 'M', 'L', 'XL'];
        $first = $variants->firstWhere('stock', '>', 0) ?? $variants->first();
    @endphp

    <div
        class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-12"
        x-data="{
            variants: @js($variants),
            color: @js($first['color'] ?? null),
            size: @js($first['size'] ?? 'M'),
            photo: 0,
            match() {
                return this.variants.find(v => v.color === this.color && v.size === this.size) ?? null;
            },
            hasStock(s) {
                const v = this.variants.find(item => item.color === this.color && item.size === s);
                return Boolean(v && v.stock > 0);
            },
            pickColor(c) {
                this.color = c;
                if (!this.hasStock(this.size)) {
                    const next = this.variants.find(v => v.color === c && v.stock > 0);
                    if (next) this.size = next.size;
                }
            }
        }"
    >
        <div class="lg:col-span-7">
            <div class="aspect-[3/4] overflow-hidden bg-zinc-100">
                @foreach($product->images as $i => $img)
                    <img
                        x-show="photo === {{ $i }}"
                        src="{{ asset('storage/' . $img->image_path) }}"
                        alt="{{ $product->name }}"
                        class="h-full w-full object-cover"
                    >
                @endforeach
            </div>

            @if($product->images->count() > 1)
                <div class="mt-3 flex gap-2">
                    @foreach($product->images as $i => $img)
                        <button
                            type="button"
                            @click="photo = {{ $i }}"
                            class="h-16 w-12 overflow-hidden border"
                            :class="photo === {{ $i }} ? 'border-zinc-900' : 'border-zinc-200'"
                        >
                            <img src="{{ asset('storage/' . $img->image_path) }}" alt="" class="h-full w-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="lg:col-span-5">
            <p class="text-xs uppercase tracking-wider text-zinc-500">{{ $product->category?->name }}</p>
            <h1 class="mt-1 text-2xl font-normal">{{ $product->name }}</h1>
            <p class="mt-2 text-sm tabular-nums text-zinc-700">@money($product->base_price)</p>

            @if($product->description)
                <p class="mt-4 text-sm leading-relaxed text-zinc-600">{{ $product->description }}</p>
            @endif

            @if($colors->isNotEmpty())
                <div class="mt-6">
                    <p class="text-xs uppercase tracking-wider text-zinc-500">Color: <span class="text-zinc-900" x-text="color"></span></p>
                    <div class="mt-2 flex gap-2">
                        @foreach($colors as $c)
                            <button
                                type="button"
                                @click="pickColor(@js($c['color']))"
                                class="h-6 w-6 rounded-full border p-0.5"
                                :class="color === @js($c['color']) ? 'border-zinc-900' : 'border-zinc-300'"
                                title="{{ $c['color'] }}"
                            >
                                <span class="block h-full w-full rounded-full" style="background-color: {{ $c['color_hex'] }}"></span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="mt-6">
                <div class="flex justify-between text-xs uppercase tracking-wider text-zinc-500">
                    <span>Size</span>
                    <span x-text="match() ? `Stock: ${match().stock}` : 'Out of stock'"></span>
                </div>
                <div class="mt-2 grid grid-cols-4 gap-2">
                    @foreach($sizes as $s)
                        <button
                            type="button"
                            @click="size = '{{ $s }}'"
                            :disabled="!hasStock('{{ $s }}')"
                            class="border py-2 text-xs uppercase disabled:opacity-35"
                            :class="size === '{{ $s }}' ? 'border-zinc-900 bg-zinc-900 text-white' : 'border-zinc-300'"
                        >
                            {{ $s }}
                        </button>
                    @endforeach
                </div>
            </div>

            <form method="POST" action="{{ route('cart.items.store') }}" class="mt-6">
                @csrf
                <input type="hidden" name="product_variant_id" :value="match()?.id ?? ''">
                <input type="hidden" name="qty" value="1">
                <button
                    type="submit"
                    :disabled="!hasStock(size)"
                    class="w-full bg-zinc-900 py-3 text-xs uppercase tracking-widest text-white disabled:bg-zinc-300"
                >
                    Add to Cart
                </button>
            </form>

            @if($product->material_care)
                <div class="mt-8 border-t border-zinc-200 pt-4 text-xs text-zinc-600">
                    <p class="uppercase tracking-wider text-zinc-900">Material &amp; Care</p>
                    <p class="mt-1.5 leading-relaxed">{{ $product->material_care }}</p>
                </div>
            @endif
        </div>
    </div>
@endsection
