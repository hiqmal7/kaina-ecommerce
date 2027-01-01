@extends('layouts.app')

@section('title', 'Login — KAINA')

@section('content')
    <div class="mx-auto max-w-sm">
        <h1 class="mb-1 text-xl font-semibold">Login</h1>
        <p class="mb-6 text-sm text-neutral-500">Masuk ke akun KAINA Anda.</p>

        @if ($errors->any())
            <div class="mb-4 rounded-sm border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="mb-1 block text-sm">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-sm border border-neutral-300 px-3 py-2 text-sm focus:border-neutral-900 focus:outline-none">
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm">Password</label>
                <input type="password" id="password" name="password" required
                       class="w-full rounded-sm border border-neutral-300 px-3 py-2 text-sm focus:border-neutral-900 focus:outline-none">
            </div>

            <label class="flex items-center gap-2 text-sm text-neutral-600">
                <input type="checkbox" name="remember" value="1" class="rounded-sm border-neutral-300">
                Ingat saya
            </label>

            <button type="submit"
                    class="w-full rounded-sm bg-neutral-900 px-4 py-2.5 text-sm text-white hover:bg-neutral-700">
                Login
            </button>
        </form>

        <p class="mt-4 text-sm text-neutral-500">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-neutral-900 underline underline-offset-4">Register</a>
        </p>
    </div>
@endsection
