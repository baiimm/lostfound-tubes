@extends('layouts.app')

@section('title', 'Tinjau Klaim')

@section('content')
<a href="{{ route('review.index') }}" class="btn btn-sm btn-outline-secondary mb-3">&larr; Kembali ke daftar klaim</a>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header fw-semibold">Laporan barang temuan</div>
            @if ($claim->item->foto)
                <img src="{{ asset('storage/' . $claim->item->foto) }}" alt="{{ $claim->item->nama_barang }}"
                     class="w-100" style="max-height: 260px; object-fit: cover">
            @endif
            <div class="card-body">
                <h5>{{ $claim->item->nama_barang }}</h5>
                <dl class="row mb-0 small">
                    <dt class="col-sm-4">Kategori</dt>
                    <dd class="col-sm-8">{{ $claim->item->category->nama_kategori }}</dd>

                    <dt class="col-sm-4">Lokasi</dt>
                    <dd class="col-sm-8">{{ $claim->item->lokasi }}</dd>

                    <dt class="col-sm-4">Tanggal</dt>
                    <dd class="col-sm-8">{{ $claim->item->tanggal_kejadian->format('d M Y') }}</dd>

                    <dt class="col-sm-4">Dilaporkan oleh</dt>
                    <dd class="col-sm-8">{{ $claim->item->user->name }}</dd>

                    <dt class="col-sm-4">Deskripsi</dt>
                    <dd class="col-sm-8">{!! nl2br(e($claim->item->deskripsi)) !!}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Klaim dari pengguna</span>
                @include('claims._status', ['status' => $claim->status_klaim])
            </div>
            <div class="card-body">
                <dl class="row small">
                    <dt class="col-sm-4">Nama</dt>
                    <dd class="col-sm-8">{{ $claim->user->name }}</dd>

                    <dt class="col-sm-4">NIM</dt>
                    <dd class="col-sm-8">{{ $claim->user->nim ?? '-' }}</dd>

                    <dt class="col-sm-4">No. HP</dt>
                    <dd class="col-sm-8">{{ $claim->user->no_hp ?? '-' }}</dd>

                    <dt class="col-sm-4">Email</dt>
                    <dd class="col-sm-8">{{ $claim->user->email }}</dd>

                    <dt class="col-sm-4">Diajukan</dt>
                    <dd class="col-sm-8">{{ $claim->created_at->format('d M Y H:i') }}</dd>
                </dl>

                <h6>Bukti kepemilikan</h6>
                <p class="text-muted">{!! nl2br(e($claim->bukti_deskripsi)) !!}</p>

                @if ($claim->bukti_foto)
                    <h6>Foto bukti</h6>
                    <img src="{{ asset('storage/' . $claim->bukti_foto) }}" alt="Foto bukti klaim"
                         class="img-thumbnail mb-3" style="max-height: 220px">
                @endif

                <hr>

                @if ($claim->status_klaim === 'menunggu')
                    <form method="POST" action="{{ route('review.decide', $claim) }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Catatan untuk pengklaim</label>
                            <textarea name="catatan_petugas" rows="3"
                                      class="form-control @error('catatan_petugas') is-invalid @enderror"
                                      placeholder="Wajib diisi jika menolak. Jika menyetujui, tulis jadwal atau lokasi pengambilan.">{{ old('catatan_petugas') }}</textarea>
                            @error('catatan_petugas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button name="keputusan" value="setuju" class="btn btn-success"
                                    onclick="return confirm('Setujui klaim ini dan tandai barang sebagai dikembalikan?')">
                                Setujui
                            </button>
                            <button name="keputusan" value="tolak" class="btn btn-outline-danger"
                                    onclick="return confirm('Tolak klaim ini?')">
                                Tolak
                            </button>
                        </div>
                    </form>
                @else
                    <dl class="row small mb-0">
                        <dt class="col-sm-4">Diproses oleh</dt>
                        <dd class="col-sm-8">{{ $claim->petugas->name ?? '-' }}</dd>

                        <dt class="col-sm-4">Waktu</dt>
                        <dd class="col-sm-8">{{ $claim->verified_at?->format('d M Y H:i') ?? '-' }}</dd>

                        <dt class="col-sm-4">Catatan</dt>
                        <dd class="col-sm-8">{{ $claim->catatan_petugas ?? '-' }}</dd>
                    </dl>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection