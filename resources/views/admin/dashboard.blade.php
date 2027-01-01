@extends('layouts.admin')

@section('title', 'Dashboard — Admin')

@section('content')
    <h1 class="mb-6 text-xl font-semibold">Dashboard</h1>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-sm border border-neutral-200 bg-white p-5">
            <p class="text-sm text-neutral-500">Produk</p>
            <p class="mt-1 text-3xl font-semibold">{{ $productCount }}</p>
        </div>
        <div class="rounded-sm border border-neutral-200 bg-white p-5">
            <p class="text-sm text-neutral-500">Varian</p>
            <p class="mt-1 text-3xl font-semibold">{{ $variantCount }}</p>
        </div>
        <div class="rounded-sm border border-neutral-200 bg-white p-5">
            <p class="text-sm text-neutral-500">Pesanan</p>
            <p class="mt-1 text-3xl font-semibold">{{ $orderCount }}</p>
        </div>
    </div>
@endsection
