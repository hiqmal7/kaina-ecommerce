@extends('layouts.admin')

@section('title', 'Produk — Admin')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-xl font-semibold">Produk</h1>
        <a href="{{ route('admin.products.create') }}"
           class="rounded-sm bg-neutral-900 px-4 py-2 text-sm text-white hover:bg-neutral-700">
            Tambah Produk
        </a>
    </div>

    <form method="GET" action="{{ route('admin.products.index') }}"
          class="mb-6 flex flex-wrap items-center gap-3 text-sm">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama / slug..."
               class="w-48 rounded-sm border border-neutral-300 px-3 py-2 focus:border-neutral-900 focus:outline-none">

        <select name="category_id" class="rounded-sm border border-neutral-300 px-3 py-2 focus:border-neutral-900 focus:outline-none">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="rounded-sm bg-neutral-900 px-4 py-2 text-white hover:bg-neutral-700">
            Terapkan
        </button>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-neutral-200 text-left text-neutral-500">
                    <th class="py-3 pr-4 font-medium">Nama</th>
                    <th class="py-3 pr-4 font-medium">Kategori</th>
                    <th class="py-3 pr-4 text-right font-medium">Total Stok</th>
                    <th class="py-3 pr-4 font-medium">Status</th>
                    <th class="py-3 pr-4 font-medium"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr class="border-b border-neutral-100">
                        <td class="py-3 pr-4">
                            <p class="font-medium">{{ $product->name }}</p>
                            <p class="text-xs text-neutral-500">{{ $product->slug }}</p>
                        </td>
                        <td class="py-3 pr-4 text-neutral-600">{{ $product->category->name }}</td>
                        <td class="py-3 pr-4 text-right">{{ $product->variants_sum_stock ?? 0 }}</td>
                        <td class="py-3 pr-4">
                            @if ($product->is_active)
                                <span class="rounded-sm bg-neutral-100 px-2 py-0.5 text-xs">Aktif</span>
                            @else
                                <span class="rounded-sm bg-neutral-200 px-2 py-0.5 text-xs text-neutral-500">Nonaktif</span>
                            @endif
                        </td>
                        <td class="py-3 pr-4 text-right">
                            <a href="{{ route('admin.products.edit', $product) }}" class="underline underline-offset-4">
                                Edit
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-neutral-500">Belum ada produk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>
@endsection
