<!DOCTYPE html>
<html lang="id" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Lost & Found Kampus')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col text-slate-800 antialiased">

<nav class="bg-brand-700 shadow">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between px-4 py-3">
        <a href="{{ route('home') }}" class="text-lg font-bold text-white">Lost &amp; Found Kampus</a>

        <button type="button" id="menu-toggle" aria-label="Buka menu"
                class="rounded-md p-2 text-brand-100 hover:bg-brand-600 lg:hidden">
            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <div id="menu" class="mt-3 hidden w-full flex-col gap-1 lg:mt-0 lg:flex lg:w-auto lg:flex-row lg:items-center">
            <x-nav-link :href="route('catalog.index')" :active="request()->routeIs('catalog.*')">Katalog</x-nav-link>

            @auth
                <x-nav-link :href="route('dashboard')"
                            :active="request()->routeIs('dashboard', 'mahasiswa.dashboard', 'petugas.dashboard', 'admin.dashboard')">
                    Dashboard
                </x-nav-link>

                @if (in_array(auth()->user()->role, ['mahasiswa', 'petugas']))
                    <x-nav-link :href="route('items.index')" :active="request()->routeIs('items.*')">Laporan Saya</x-nav-link>
                @endif

                @if (auth()->user()->role === 'mahasiswa')
                    <x-nav-link :href="route('claims.index')" :active="request()->routeIs('claims.*')">Klaim Saya</x-nav-link>
                @endif

                @if (auth()->user()->role === 'petugas')
                    <x-nav-link :href="route('review.index')" :active="request()->routeIs('review.*')">Verifikasi Klaim</x-nav-link>
                @endif

                @if (auth()->user()->role === 'admin')
                    <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">Pengguna</x-nav-link>
                    <x-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">Kategori</x-nav-link>
                @endif

                <x-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
                    {{ auth()->user()->name }}
                    <span class="ml-1 rounded-full bg-white/20 px-2 py-0.5 text-xs">{{ auth()->user()->role }}</span>
                </x-nav-link>

                <form method="POST" action="{{ route('logout') }}" class="lg:ml-1">
                    @csrf
                    <button class="btn btn-sm border border-brand-300 text-white hover:bg-brand-600 focus:ring-white">Keluar</button>
                </form>
            @else
                <x-nav-link :href="route('login')" :active="request()->routeIs('login')">Masuk</x-nav-link>
                <a href="{{ route('register') }}" class="btn btn-sm bg-white text-brand-700 hover:bg-brand-50 focus:ring-white">Daftar</a>
            @endauth
        </div>
    </div>
</nav>

<main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
    @if (session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-error mb-4">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>

<footer class="border-t border-slate-200 py-4 text-center text-xs text-slate-500">
    Kelompok 10 · Pemrograman Web
</footer>

<script>
    document.getElementById('menu-toggle').addEventListener('click', function () {
        const menu = document.getElementById('menu');
        menu.classList.toggle('hidden');
        menu.classList.toggle('flex');
    });
</script>
</body>
</html>