@extends('layouts.admin')

@section('title', 'Tambah Produk — Admin')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.products.index') }}" class="text-sm text-neutral-500 underline underline-offset-4">
            &larr; Produk
        </a>
        <h1 class="mt-2 text-xl font-semibold">Tambah Produk</h1>
    </div>

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data"
          class="max-w-xl space-y-6">
        @csrf

        @include('admin.products._fields', ['product' => null])

        <div>
            <label for="image" class="mb-1 block text-sm">Gambar (opsional — jpg/png/webp, maks 2MB)</label>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
                   class="w-full rounded-sm border border-neutral-300 px-3 py-2 text-sm focus:border-neutral-900 focus:outline-none">
        </div>

        <button type="submit" class="rounded-sm bg-neutral-900 px-5 py-2.5 text-sm text-white hover:bg-neutral-700">
            Simpan Produk
        </button>
    </form>
@endsection
