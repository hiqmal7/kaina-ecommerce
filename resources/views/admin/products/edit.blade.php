@extends('layouts.admin')

@section('title', 'Edit '.$product->name.' — Admin')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.products.index') }}" class="text-sm text-neutral-500 underline underline-offset-4">
            &larr; Produk
        </a>
        <h1 class="mt-2 text-xl font-semibold">Edit: {{ $product->name }}</h1>
    </div>

    <div class="grid gap-8 lg:grid-cols-2">
        <div>
            <h2 class="mb-3 text-sm font-medium uppercase tracking-wider text-neutral-500">Detail Produk</h2>
            <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data"
                  class="space-y-6">
                @csrf
                @method('PUT')

                @include('admin.products._fields')

                <div>
                    <label for="images" class="mb-1 block text-sm">Tambah gambar (boleh lebih dari satu)</label>
                    <input type="file" id="images" name="images[]" multiple accept="image/jpeg,image/png,image/webp"
                           class="w-full rounded-sm border border-neutral-300 px-3 py-2 text-sm focus:border-neutral-900 focus:outline-none">
                </div>

                @if ($product->images->isNotEmpty())
                    <div class="space-y-3">
                        <p class="text-sm font-medium">Gambar saat ini</p>
                        @foreach ($product->images as $image)
                            <div class="flex items-center gap-3 rounded-sm border border-neutral-200 p-2">
                                <img src="{{ asset('storage/'.$image->image_path) }}" alt=""
                                     class="h-14 w-12 object-cover">
                                <label class="flex items-center gap-1 text-sm">
                                    <input type="radio" name="primary_image_id" value="{{ $image->id }}"
                                           @checked(old('primary_image_id', $product->primaryImage?->id) == $image->id)>
                                    Utama
                                </label>
                                <label class="flex items-center gap-1 text-sm">
                                    Urutan
                                    <input type="number" name="sort_orders[{{ $image->id }}]" min="0"
                                           value="{{ old("sort_orders.{$image->id}", $image->sort_order) }}"
                                           class="w-16 rounded-sm border border-neutral-300 px-2 py-1 text-sm">
                                </label>
                                <label class="flex items-center gap-1 text-sm text-red-600">
                                    <input type="checkbox" name="delete_images[]" value="{{ $image->id }}">
                                    Hapus
                                </label>
                            </div>
                        @endforeach
                    </div>
                @endif

                <button type="submit" class="rounded-sm bg-neutral-900 px-5 py-2.5 text-sm text-white hover:bg-neutral-700">
                    Simpan Perubahan
                </button>
            </form>

            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="mt-4"
                  onsubmit="return confirm('Hapus produk ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-sm text-red-600 hover:underline">Hapus Produk</button>
            </form>
        </div>

        <div>
            <h2 class="mb-3 text-sm font-medium uppercase tracking-wider text-neutral-500">Varian & Stok</h2>

            <form method="POST" action="{{ route('admin.variants.store', $product) }}"
                  class="mb-4 grid grid-cols-2 gap-2 rounded-sm border border-neutral-200 p-3 text-sm">
                @csrf
                <input type="text" name="sku" placeholder="SKU" required
                       class="rounded-sm border border-neutral-300 px-2 py-1.5">
                <input type="text" name="color" placeholder="Warna (mis. Black)" required
                       class="rounded-sm border border-neutral-300 px-2 py-1.5">
                <input type="color" name="color_hex" value="#111111" title="Hex color"
                       class="h-8 rounded-sm border border-neutral-300">
                <input type="text" name="size" placeholder="Ukuran (S/M/L/XL)" required
                       class="rounded-sm border border-neutral-300 px-2 py-1.5">
                <input type="number" name="stock" placeholder="Stok" min="0" required
                       class="rounded-sm border border-neutral-300 px-2 py-1.5">
                <input type="number" name="price_override" placeholder="Harga override (opsional)" min="0"
                       class="rounded-sm border border-neutral-300 px-2 py-1.5">
                <button type="submit" class="col-span-2 rounded-sm bg-neutral-900 px-3 py-1.5 text-white hover:bg-neutral-700">
                    Tambah Varian
                </button>
            </form>

            <div class="space-y-3">
                @forelse ($product->variants as $variant)
                    <form method="POST" action="{{ route('admin.variants.update', [$product, $variant]) }}"
                          class="rounded-sm border border-neutral-200 p-3 text-sm">
                        @csrf
                        @method('PATCH')
                        <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                            <input type="text" name="sku" value="{{ $variant->sku }}" required
                                   class="rounded-sm border border-neutral-300 px-2 py-1.5">
                            <input type="text" name="color" value="{{ $variant->color }}" required
                                   class="rounded-sm border border-neutral-300 px-2 py-1.5">
                            <input type="color" name="color_hex" value="{{ $variant->color_hex }}"
                                   class="h-8 rounded-sm border border-neutral-300">
                            <input type="text" name="size" value="{{ $variant->size }}" required
                                   class="rounded-sm border border-neutral-300 px-2 py-1.5">
                            <input type="number" name="stock" value="{{ $variant->stock }}" min="0" required
                                   class="rounded-sm border border-neutral-300 px-2 py-1.5">
                            <input type="number" name="price_override" value="{{ $variant->price_override }}"
                                   min="0" placeholder="Harga override"
                                   class="rounded-sm border border-neutral-300 px-2 py-1.5">
                        </div>
                        <div class="mt-2 flex items-center justify-between">
                            <span class="text-xs text-neutral-500">
                                Dipakai pesanan: {{ $variant->order_items_count }}
                            </span>
                            <div class="flex gap-3">
                                <button type="submit" class="underline underline-offset-4">Simpan</button>
                            </div>
                        </div>
                    </form>
                    <form method="POST" action="{{ route('admin.variants.destroy', [$product, $variant]) }}"
                          onsubmit="return confirm('Hapus varian ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-red-600 hover:underline">
                            Hapus varian {{ $variant->color }} {{ $variant->size }}
                        </button>
                    </form>
                @empty
                    <p class="text-sm text-neutral-500">Belum ada varian.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
