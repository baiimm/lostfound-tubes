@extends('layouts.app')

@section('content')
<section class="rounded-2xl bg-brand-700 bg-linear-to-br from-brand-600 to-brand-900 px-6 py-14 text-center text-white shadow-lg sm:px-12">
    <h1 class="text-3xl font-bold sm:text-4xl">Kehilangan atau menemukan barang di kampus?</h1>
    <p class="mx-auto mt-3 max-w-2xl text-brand-100">Laporkan, cari, dan klaim barang dalam satu portal.</p>

    <div class="mt-8 flex flex-wrap justify-center gap-3">
        <a href="{{ route('catalog.index') }}" class="btn btn-lg bg-white text-brand-700 hover:bg-brand-50 focus:ring-white">
            Lihat Katalog Barang
        </a>
        @guest
            <a href="{{ route('register') }}" class="btn btn-lg border border-white/60 text-white hover:bg-white/10 focus:ring-white">
                Daftar Akun
            </a>
        @endguest
    </div>
</section>

<section class="mt-10 grid gap-4 sm:grid-cols-3">
    <div class="card p-6">
        <div class="mb-3 flex size-10 items-center justify-center rounded-full bg-brand-100 font-bold text-brand-700">1</div>
        <h2 class="font-semibold">Laporkan</h2>
        <p class="mt-1 text-sm text-slate-600">
            Kehilangan sesuatu atau menemukan barang orang lain? Buat laporan lengkap dengan foto, lokasi, dan ciri-cirinya.
        </p>
    </div>

    <div class="card p-6">
        <div class="mb-3 flex size-10 items-center justify-center rounded-full bg-brand-100 font-bold text-brand-700">2</div>
        <h2 class="font-semibold">Cari</h2>
        <p class="mt-1 text-sm text-slate-600">
            Telusuri katalog berdasarkan kata kunci, kategori, status, dan tanggal untuk menemukan barangmu.
        </p>
    </div>

    <div class="card p-6">
        <div class="mb-3 flex size-10 items-center justify-center rounded-full bg-brand-100 font-bold text-brand-700">3</div>
        <h2 class="font-semibold">Klaim</h2>
        <p class="mt-1 text-sm text-slate-600">
            Ajukan klaim dengan bukti kepemilikan. Petugas keamanan memverifikasi sebelum barang dikembalikan.
        </p>
    </div>
</section>
@endsection