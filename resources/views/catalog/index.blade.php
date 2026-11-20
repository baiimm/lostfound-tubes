@extends('layouts.app')

@section('title', 'Katalog Barang')

@section('content')
<h1 class="mb-6 text-2xl font-semibold">Katalog Barang Hilang dan Ditemukan</h1>

<form method="GET" action="{{ route('catalog.index') }}" class="card mb-6 p-5">
    <div class="grid gap-4 md:grid-cols-12">
        <div class="md:col-span-12">
            <input type="text" name="q" value="{{ request('q') }}" class="field-input"
                   placeholder="Cari nama barang, ciri-ciri, atau lokasi...">
        </div>

        <div class="md:col-span-3">
            <label class="field-label">Jenis laporan</label>
            <select name="jenis" class="field-input">
                <option value="">Semua</option>
                <option value="hilang" @selected(request('jenis') === 'hilang')>Barang hilang</option>
                <option value="ditemukan" @selected(request('jenis') === 'ditemukan')>Barang ditemukan</option>
            </select>
        </div>

        <div class="md:col-span-3">
            <label class="field-label">Kategori</label>
            <select name="category_id" class="field-input">
                <option value="">Semua</option>
                @foreach ($categories as $kategori)
                    <option value="{{ $kategori->id }}" @selected(request('category_id') == $kategori->id)>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="field-label">Status</label>
            <select name="status" class="field-input">
                <option value="">Semua</option>
                <option value="hilang" @selected(request('status') === 'hilang')>Hilang</option>
                <option value="ditemukan" @selected(request('status') === 'ditemukan')>Ditemukan</option>
                <option value="proses_klaim" @selected(request('status') === 'proses_klaim')>Proses klaim</option>
                <option value="dikembalikan" @selected(request('status') === 'dikembalikan')>Dikembalikan</option>
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="field-label">Dari tanggal</label>
            <input type="date" name="dari" value="{{ request('dari') }}" class="field-input">
        </div>

        <div class="md:col-span-2">
            <label class="field-label">Sampai tanggal</label>
            <input type="date" name="sampai" value="{{ request('sampai') }}" class="field-input">
        </div>
    </div>

    <div class="mt-4 flex gap-2">
        <button class="btn btn-primary">Cari</button>
        <a href="{{ route('catalog.index') }}" class="btn btn-outline">Reset</a>
    </div>
</form>

@if ($errors->any())
    <div class="alert alert-error mb-4">Filter tidak valid. Periksa kembali isian pencarian.</div>
@endif

<p class="mb-3 text-sm text-slate-500">Menampilkan {{ $items->total() }} laporan</p>

<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($items as $item)
        <a href="{{ route('catalog.show', $item) }}"
           class="card group flex flex-col overflow-hidden transition hover:shadow-md">
            @if ($item->foto)
                <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_barang }}"
                     class="h-44 w-full object-cover">
            @else
                <div class="flex h-44 items-center justify-center bg-slate-100 text-sm text-slate-400">Tanpa foto</div>
            @endif

            <div class="flex flex-1 flex-col p-4">
                <div class="mb-1 flex items-start justify-between gap-2">
                    <h2 class="font-semibold text-slate-900 group-hover:text-brand-700">{{ $item->nama_barang }}</h2>
                    @include('catalog._status', ['status' => $item->status])
                </div>
                <div class="text-xs text-slate-500">{{ $item->category->nama_kategori }}</div>
                <div class="mt-3 text-sm text-slate-700">{{ $item->lokasi }}</div>
                <div class="text-xs text-slate-500">{{ $item->tanggal_kejadian->format('d M Y') }}</div>
            </div>
        </a>
    @empty
        <div class="card col-span-full py-12 text-center text-slate-500">
            Tidak ada laporan yang cocok dengan pencarianmu.
        </div>
    @endforelse
</div>

<div class="mt-6">{{ $items->links() }}</div>
@endsection