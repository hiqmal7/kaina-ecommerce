@extends('layouts.app')

@section('title', 'Register — KAINA')

@section('content')
    <div class="mx-auto max-w-sm">
        <h1 class="mb-1 text-xl font-semibold">Register</h1>
        <p class="mb-6 text-sm text-neutral-500">Buat akun baru untuk mulai belanja.</p>

        @if ($errors->any())
            <div class="mb-4 rounded-sm border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="mb-1 block text-sm">Nama</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                       class="w-full rounded-sm border border-neutral-300 px-3 py-2 text-sm focus:border-neutral-900 focus:outline-none">
            </div>

            <div>
                <label for="email" class="mb-1 block text-sm">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       class="w-full rounded-sm border border-neutral-300 px-3 py-2 text-sm focus:border-neutral-900 focus:outline-none">
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm">Password</label>
                <input type="password" id="password" name="password" required
                       class="w-full rounded-sm border border-neutral-300 px-3 py-2 text-sm focus:border-neutral-900 focus:outline-none">
            </div>

            <div>
                <label for="password_confirmation" class="mb-1 block text-sm">Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                       class="w-full rounded-sm border border-neutral-300 px-3 py-2 text-sm focus:border-neutral-900 focus:outline-none">
            </div>

            <button type="submit"
                    class="w-full rounded-sm bg-neutral-900 px-4 py-2.5 text-sm text-white hover:bg-neutral-700">
                Register
            </button>
        </form>

        <p class="mt-4 text-sm text-neutral-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-neutral-900 underline underline-offset-4">Login</a>
        </p>
    </div>
@endsection
