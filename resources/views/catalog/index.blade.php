@extends('layouts.app')

@section('title', 'Katalog Barang')

@section('content')
<h4 class="mb-3">Katalog Barang Hilang dan Ditemukan</h4>

<form method="GET" action="{{ route('catalog.index') }}" class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-12">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                       placeholder="Cari nama barang, ciri-ciri, atau lokasi...">
            </div>

            <div class="col-md-3">
                <label class="form-label small text-muted">Jenis laporan</label>
                <select name="jenis" class="form-select">
                    <option value="">Semua</option>
                    <option value="hilang" @selected(request('jenis') === 'hilang')>Barang hilang</option>
                    <option value="ditemukan" @selected(request('jenis') === 'ditemukan')>Barang ditemukan</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small text-muted">Kategori</label>
                <select name="category_id" class="form-select">
                    <option value="">Semua</option>
                    @foreach ($categories as $kategori)
                        <option value="{{ $kategori->id }}" @selected(request('category_id') == $kategori->id)>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label small text-muted">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="hilang" @selected(request('status') === 'hilang')>Hilang</option>
                    <option value="ditemukan" @selected(request('status') === 'ditemukan')>Ditemukan</option>
                    <option value="proses_klaim" @selected(request('status') === 'proses_klaim')>Proses klaim</option>
                    <option value="dikembalikan" @selected(request('status') === 'dikembalikan')>Dikembalikan</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label small text-muted">Dari tanggal</label>
                <input type="date" name="dari" value="{{ request('dari') }}" class="form-control">
            </div>

            <div class="col-md-2">
                <label class="form-label small text-muted">Sampai tanggal</label>
                <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control">
            </div>
        </div>

        <div class="d-flex gap-2 mt-3">
            <button class="btn btn-primary">Cari</button>
            <a href="{{ route('catalog.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

@if ($errors->any())
    <div class="alert alert-danger">Filter tidak valid. Periksa kembali isian pencarian.</div>
@endif

<p class="text-muted small">Menampilkan {{ $items->total() }} laporan</p>

<div class="row g-3">
    @forelse ($items as $item)
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('catalog.show', $item) }}" class="text-decoration-none text-reset">
                <div class="card shadow-sm h-100">
                    @if ($item->foto)
                        <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_barang }}"
                             class="card-img-top" style="height: 180px; object-fit: cover">
                    @else
                        <div class="bg-light border-bottom d-flex align-items-center justify-content-center text-muted"
                             style="height: 180px">Tanpa foto</div>
                    @endif
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <h6 class="card-title mb-0">{{ $item->nama_barang }}</h6>
                            @include('catalog._status', ['status' => $item->status])
                        </div>
                        <div class="small text-muted mb-2">{{ $item->category->nama_kategori }}</div>
                        <div class="small">{{ $item->lokasi }}</div>
                        <div class="small text-muted">{{ $item->tanggal_kejadian->format('d M Y') }}</div>
                    </div>
                </div>
            </a>
        </div>
    @empty
        <div class="col-12">
            <div class="text-center text-muted py-5 bg-white rounded shadow-sm">
                Tidak ada laporan yang cocok dengan pencarianmu.
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $items->links() }}</div>
@endsection