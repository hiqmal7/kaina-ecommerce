<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'KAINA' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-zinc-900 antialiased" x-data="{ menuOpen: false }">
    <header class="sticky top-0 z-30 border-b border-zinc-200 bg-white">
        <div class="mx-auto flex h-14 max-w-6xl items-center justify-between px-4 sm:px-6">
            <div class="flex items-center gap-6">
                <button type="button" class="text-xs uppercase tracking-widest lg:hidden" @click="menuOpen = true">Menu</button>
                <a href="{{ route('home') }}" class="text-sm font-medium tracking-[0.2em] uppercase">KAINA</a>
                <nav class="hidden gap-5 text-xs uppercase tracking-wider text-zinc-600 lg:flex">
                    <a href="{{ route('products.index') }}" class="hover:text-zinc-900">All</a>
                    <a href="{{ route('products.index', ['category' => 'shirts']) }}" class="hover:text-zinc-900">Shirts</a>
                    <a href="{{ route('products.index', ['category' => 'pants']) }}" class="hover:text-zinc-900">Pants</a>
                </nav>
            </div>

            <div class="flex items-center gap-4 text-xs">
                @auth
                    <a href="{{ route('orders.index') }}" class="hidden text-zinc-600 hover:text-zinc-900 sm:inline">Orders</a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="hidden text-zinc-600 hover:text-zinc-900 sm:inline">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="hidden sm:inline">
                        @csrf
                        <button type="submit" class="text-zinc-600 hover:text-zinc-900">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-zinc-600 hover:text-zinc-900">Login</a>
                @endauth

                <a href="{{ route('cart.index') }}" class="font-medium text-zinc-900">
                    Cart{{ ($cartCount ?? 0) > 0 ? " ({$cartCount})" : '' }}
                </a>
            </div>
        </div>
    </header>

    <div x-show="menuOpen" x-cloak class="fixed inset-0 z-40 lg:hidden">
        <div class="fixed inset-0 bg-zinc-950/25" @click="menuOpen = false"></div>
        <aside class="relative flex h-full w-64 flex-col gap-4 bg-white p-6 text-sm">
            <div class="flex items-center justify-between border-b border-zinc-200 pb-3">
                <span class="text-xs font-medium tracking-[0.2em] uppercase">KAINA</span>
                <button type="button" class="text-xs text-zinc-500" @click="menuOpen = false">Close</button>
            </div>
            <a href="{{ route('products.index') }}">All</a>
            <a href="{{ route('products.index', ['category' => 'shirts']) }}">Shirts</a>
            <a href="{{ route('products.index', ['category' => 'pants']) }}">Pants</a>
            <hr class="border-zinc-200">
            @auth
                <a href="{{ route('orders.index') }}">Orders</a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}">Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-zinc-600">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}" class="text-zinc-600">Register</a>
            @endauth
        </aside>
    </div>

    @if(session('status') || session('success') || $errors->any())
        <div class="mx-auto max-w-6xl px-4 pt-4 sm:px-6">
            @if(session('status') || session('success'))
                <p class="border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-xs text-zinc-800">
                    {{ session('status') ?? session('success') }}
                </p>
            @endif
            @if($errors->any())
                <ul class="border border-zinc-900 bg-zinc-50 px-4 py-2.5 text-xs text-zinc-900">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        @yield('content')
    </main>

    <footer class="mt-16 border-t border-zinc-200">
        <div class="mx-auto flex max-w-6xl flex-col justify-between gap-4 px-4 py-8 text-xs text-zinc-500 sm:flex-row sm:px-6">
            <span>KAINA — Shirts &amp; Pants</span>
            <div class="flex gap-5">
                <a href="{{ route('products.index', ['category' => 'shirts']) }}" class="hover:text-zinc-900">Shirts</a>
                <a href="{{ route('products.index', ['category' => 'pants']) }}" class="hover:text-zinc-900">Pants</a>
                <a href="{{ route('cart.index') }}" class="hover:text-zinc-900">Cart</a>
            </div>
        </div>
    </footer>
</body>
</html>
