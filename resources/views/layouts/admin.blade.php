<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — KAINA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-neutral-50 text-neutral-900 antialiased">
    <header class="border-b border-neutral-200 bg-white">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-4 sm:px-6">
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="text-lg font-semibold tracking-widest">KAINA</a>
                <span class="text-sm text-neutral-500">Admin</span>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('home') }}" class="text-neutral-600 hover:text-neutral-900">Storefront</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-neutral-600 hover:text-neutral-900">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-8 sm:px-6">
        @yield('content')
    </main>
</body>
</html>
