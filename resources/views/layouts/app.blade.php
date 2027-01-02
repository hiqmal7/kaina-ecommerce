<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KAINA')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FDFDFC] text-neutral-900 antialiased" x-data="{ menu: false }">
    <header class="border-b border-neutral-200 bg-[#FDFDFC]">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4 sm:px-6">
            <a href="{{ route('home') }}" class="text-lg font-semibold tracking-widest">KAINA</a>

            <nav class="hidden items-center gap-6 text-sm sm:flex">
                <a href="{{ route('products.index', ['category' => 'shirts']) }}"
                   class="text-neutral-600 hover:text-neutral-900">Shirts</a>
                <a href="{{ route('products.index', ['category' => 'pants']) }}"
                   class="text-neutral-600 hover:text-neutral-900">Pants</a>
            </nav>

            <div class="flex items-center gap-3 text-sm">
                @auth
                    <a href="{{ route('cart.index') }}" class="text-neutral-600 hover:text-neutral-900">Cart</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="hidden text-neutral-600 hover:text-neutral-900 sm:inline">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-neutral-600 hover:text-neutral-900">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-neutral-600 hover:text-neutral-900">Login</a>
                    <a href="{{ route('register') }}"
                       class="rounded-sm bg-neutral-900 px-4 py-1.5 text-white hover:bg-neutral-700">Register</a>
                @endauth

                <button type="button" class="sm:hidden" @click="menu = !menu"
                        :aria-expanded="menu" aria-label="Menu">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              :d="menu ? 'M6 18L18 6M6 6l12 12' : 'M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5'" />
                    </svg>
                </button>
            </div>
        </div>

        <nav class="border-t border-neutral-100 px-4 py-2 text-sm sm:hidden" x-show="menu" x-cloak>
            <a href="{{ route('products.index', ['category' => 'shirts']) }}" class="block py-2">Shirts</a>
            <a href="{{ route('products.index', ['category' => 'pants']) }}" class="block py-2">Pants</a>
        </nav>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        @yield('content')
    </main>

    <footer class="border-t border-neutral-200">
        <div class="mx-auto max-w-6xl px-4 py-6 text-sm text-neutral-500 sm:px-6">
            &copy; {{ date('Y') }} KAINA
        </div>
    </footer>
</body>
</html>
