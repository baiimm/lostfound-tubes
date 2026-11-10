@extends('layouts.app')

@section('title', $item->nama_barang)

@section('content')
<a href="{{ route('catalog.index') }}" class="btn btn-sm btn-outline-secondary mb-3">&larr; Kembali ke katalog</a>

<div class="card shadow-sm">
    <div class="row g-0">
        <div class="col-md-5">
            @if ($item->foto)
                <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_barang }}"
                     class="img-fluid rounded-start w-100" style="max-height: 420px; object-fit: cover">
            @else
                <div class="bg-light h-100 d-flex align-items-center justify-content-center text-muted"
                     style="min-height: 280px">Tanpa foto</div>
            @endif
        </div>

        <div class="col-md-7">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h4 class="mb-0">{{ $item->nama_barang }}</h4>
                    @include('catalog._status', ['status' => $item->status])
                </div>

                <dl class="row mb-3">
                    <dt class="col-sm-4">Jenis laporan</dt>
                    <dd class="col-sm-8">{{ $item->jenis_laporan === 'hilang' ? 'Barang hilang' : 'Barang ditemukan' }}</dd>

                    <dt class="col-sm-4">Kategori</dt>
                    <dd class="col-sm-8">{{ $item->category->nama_kategori }}</dd>

                    <dt class="col-sm-4">Lokasi</dt>
                    <dd class="col-sm-8">{{ $item->lokasi }}</dd>

                    <dt class="col-sm-4">Tanggal</dt>
                    <dd class="col-sm-8">{{ $item->tanggal_kejadian->format('d M Y') }}</dd>

                    <dt class="col-sm-4">Dilaporkan oleh</dt>
                    <dd class="col-sm-8">{{ $item->user->name }}</dd>

                    <dt class="col-sm-4">Dibuat pada</dt>
                    <dd class="col-sm-8">{{ $item->created_at->format('d M Y H:i') }}</dd>
                </dl>

                <h6>Deskripsi / ciri-ciri</h6>
                <p class="text-muted">{!! nl2br(e($item->deskripsi)) !!}</p>

                @if ($item->jenis_laporan === 'ditemukan')
                    <hr>

                    @if ($item->status === 'ditemukan')
                        @guest
                            <p class="mb-2">Barang ini milikmu? Masuk dulu untuk mengajukan klaim.</p>
                            <a href="{{ route('login') }}" class="btn btn-primary">Masuk untuk Klaim</a>
                        @else
                            @if (auth()->user()->role === 'mahasiswa')
                                @if ($item->user_id === auth()->id())
                                    <p class="text-muted mb-0">Ini laporan milikmu, jadi tidak dapat kamu klaim sendiri.</p>
                                @else
                                    <p class="mb-2">Barang ini milikmu? Ajukan klaim beserta bukti kepemilikan.</p>
                                    <a href="{{ route('claims.create', $item) }}" class="btn btn-primary">Ajukan Klaim</a>
                                @endif
                            @endif
                        @endguest
                    @elseif ($item->status === 'proses_klaim')
                        <p class="text-muted mb-0">Barang ini sedang dalam proses klaim oleh petugas keamanan.</p>
                    @elseif ($item->status === 'dikembalikan')
                        <p class="text-muted mb-0">Barang ini sudah dikembalikan kepada pemiliknya.</p>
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
                        <hr>
                        <div class="d-flex gap-2">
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
                        <hr>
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
    </div>
</div>
@endsection