@extends('layouts.app')

@section('content')
<section class="grid overflow-hidden rounded-3xl bg-ink text-white lg:grid-cols-5">
    <div class="p-8 sm:p-12 lg:col-span-3">
        <h1 class="hero-title font-display text-4xl font-extrabold leading-tight sm:text-5xl">Barangmu hilang? Cari di sini dulu.</h1>
        <p class="mt-4 max-w-lg text-neutral-300">Laporkan, cari, dan klaim barang kampus dalam satu portal.</p>
        <form method="GET" action="{{ route('catalog.index') }}" class="mt-8 flex flex-col gap-3 sm:flex-row">
            <input type="text" name="q" placeholder="Contoh: dompet, kunci motor" aria-label="Cari barang" class="field-input flex-1">
            <button class="btn btn-primary hover:bg-white hover:text-ink">Cari barang</button>
        </form>
    </div>
    <div class="flex flex-col justify-center gap-3 bg-brand-700 p-8 sm:p-12 lg:col-span-2">
        <p class="font-display text-2xl font-bold">Menemukan barang orang lain?</p>
        <p class="text-brand-100">Buat laporan supaya pemiliknya bisa mengambilnya kembali.</p>
        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-lg bg-white text-ink hover:bg-ink hover:text-white">Buka dashboard</a>
        @else
            <a href="{{ route('register') }}" class="btn btn-lg bg-white text-ink hover:bg-ink hover:text-white">Daftar akun</a>
        @endauth
    </div>
</section>

<section class="mt-10 grid gap-4 sm:grid-cols-3">
    <div class="card p-6">
        <div class="mb-3 flex size-10 items-center justify-center rounded-full bg-brand-700 font-bold text-white">1</div>
        <h2 class="font-semibold">Laporkan</h2>
        <p class="mt-1 text-sm text-slate-600">
            Kehilangan sesuatu atau menemukan barang orang lain? Buat laporan lengkap dengan foto, lokasi, dan ciri-cirinya.
        </p>
    </div>

    <div class="card p-6">
        <div class="mb-3 flex size-10 items-center justify-center rounded-full bg-brand-700 font-bold text-white">2</div>
        <h2 class="font-semibold">Cari</h2>
        <p class="mt-1 text-sm text-slate-600">
            Telusuri katalog berdasarkan kata kunci, kategori, status, dan tanggal untuk menemukan barangmu.
        </p>
    </div>

    <div class="card p-6">
        <div class="mb-3 flex size-10 items-center justify-center rounded-full bg-brand-700 font-bold text-white">3</div>
        <h2 class="font-semibold">Klaim</h2>
        <p class="mt-1 text-sm text-slate-600">
            Ajukan klaim dengan bukti kepemilikan. Petugas keamanan memverifikasi sebelum barang dikembalikan.
        </p>
    </div>
</section>

@guest
<section class="mt-10 rounded-3xl bg-brand-700 px-6 py-10 text-center text-white">
    <h2 class="font-display text-3xl font-extrabold">Belum punya akun?</h2>
    <p class="mt-2 text-brand-100">Daftar dulu supaya bisa melaporkan dan mengklaim barang.</p>
    <div class="mt-6 flex flex-wrap justify-center gap-3">
        <a href="{{ route('register') }}" class="btn btn-lg bg-white text-ink hover:bg-ink hover:text-white">Daftar sekarang</a>
        <a href="{{ route('login') }}" class="btn btn-lg border border-white/60 text-white hover:bg-white/10">Sudah punya akun, masuk</a>
    </div>
</section>
@endguest
@endsection