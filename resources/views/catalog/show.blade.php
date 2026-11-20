@extends('layouts.app')

@section('title', $item->nama_barang)

@section('content')
<a href="{{ route('catalog.index') }}" class="btn btn-outline btn-sm mb-4">&larr; Kembali ke katalog</a>

<div class="card overflow-hidden md:grid md:grid-cols-5">
    <div class="md:col-span-2">
        @if ($item->foto)
            <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_barang }}"
                 class="h-full max-h-[28rem] w-full object-cover">
        @else
            <div class="flex h-full min-h-72 items-center justify-center bg-slate-100 text-slate-400">Tanpa foto</div>
        @endif
    </div>

    <div class="p-6 md:col-span-3">
        <div class="mb-4 flex items-start justify-between gap-3">
            <h1 class="text-2xl font-semibold">{{ $item->nama_barang }}</h1>
            @include('catalog._status', ['status' => $item->status])
        </div>

        <dl class="grid grid-cols-3 gap-x-4 gap-y-2 text-sm">
            <dt class="font-medium text-slate-500">Jenis laporan</dt>
            <dd class="col-span-2">{{ $item->jenis_laporan === 'hilang' ? 'Barang hilang' : 'Barang ditemukan' }}</dd>

            <dt class="font-medium text-slate-500">Kategori</dt>
            <dd class="col-span-2">{{ $item->category->nama_kategori }}</dd>

            <dt class="font-medium text-slate-500">Lokasi</dt>
            <dd class="col-span-2">{{ $item->lokasi }}</dd>

            <dt class="font-medium text-slate-500">Tanggal</dt>
            <dd class="col-span-2">{{ $item->tanggal_kejadian->format('d M Y') }}</dd>

            <dt class="font-medium text-slate-500">Dilaporkan oleh</dt>
            <dd class="col-span-2">{{ $item->user->name }}</dd>

            <dt class="font-medium text-slate-500">Dibuat pada</dt>
            <dd class="col-span-2">{{ $item->created_at->format('d M Y H:i') }}</dd>
        </dl>

        <h2 class="mb-1 mt-6 text-sm font-semibold">Deskripsi / ciri-ciri</h2>
        <p class="text-sm text-slate-600">{!! nl2br(e($item->deskripsi)) !!}</p>

        @if ($item->jenis_laporan === 'ditemukan')
            <hr class="my-6 border-slate-200">

            @if ($item->status === 'ditemukan')
                @guest
                    <p class="mb-3 text-sm">Barang ini milikmu? Masuk dulu untuk mengajukan klaim.</p>
                    <a href="{{ route('login') }}" class="btn btn-primary">Masuk untuk Klaim</a>
                @else
                    @if (auth()->user()->role === 'mahasiswa')
                        @if ($item->user_id === auth()->id())
                            <p class="text-sm text-slate-500">Ini laporan milikmu, jadi tidak dapat kamu klaim sendiri.</p>
                        @else
                            <p class="mb-3 text-sm">Barang ini milikmu? Ajukan klaim beserta bukti kepemilikan.</p>
                            <a href="{{ route('claims.create', $item) }}" class="btn btn-primary">Ajukan Klaim</a>
                        @endif
                    @endif
                @endguest
            @elseif ($item->status === 'proses_klaim')
                <p class="text-sm text-slate-500">Barang ini sedang dalam proses klaim oleh petugas keamanan.</p>
            @elseif ($item->status === 'dikembalikan')
                <p class="text-sm text-slate-500">Barang ini sudah dikembalikan kepada pemiliknya.</p>
            @endif
        @endif

        @auth
            @php
                $pemilik = $item->user_id === auth()->id()
                    && in_array(auth()->user()->role, ['mahasiswa', 'petugas']);
                $bisaUbah = $pemilik && $item->status === $item->jenis_laporan;
                $bisaHapus = $bisaUbah && ! $item->claims()->exists();
            @endphp

            @if ($bisaUbah)
                <hr class="my-6 border-slate-200">
                <div class="flex gap-2">
                    <a href="{{ route('items.edit', $item) }}" class="btn btn-outline-primary btn-sm">Ubah Laporan</a>

                    @if ($bisaHapus)
                        <form method="POST" action="{{ route('items.destroy', $item) }}"
                              onsubmit="return confirm('Hapus laporan ini? Tindakan ini tidak dapat dibatalkan.')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm">Hapus Laporan</button>
                        </form>
                    @endif
                </div>
            @endif

            @if (auth()->user()->role === 'admin')
                <hr class="my-6 border-slate-200">
                <form method="POST" action="{{ route('items.destroy', $item) }}"
                      onsubmit="return confirm('Hapus laporan ini secara permanen beserta klaim dan fotonya?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus Laporan (Moderasi)</button>
                </form>
            @endif
        @endauth
    </div>
</div>
@endsection