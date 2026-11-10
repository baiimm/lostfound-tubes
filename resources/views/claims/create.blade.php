@extends('layouts.app')

@section('title', 'Ajukan Klaim')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <a href="{{ route('catalog.show', $item) }}" class="btn btn-sm btn-outline-secondary mb-3">&larr; Kembali ke detail barang</a>

        <div class="card shadow-sm mb-3">
            <div class="card-body d-flex gap-3 align-items-center">
                @if ($item->foto)
                    <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_barang }}"
                         class="rounded" style="width: 80px; height: 80px; object-fit: cover">
                @else
                    <div class="bg-light border rounded d-flex align-items-center justify-content-center text-muted small"
                         style="width: 80px; height: 80px">Tanpa foto</div>
                @endif
                <div>
                    <div class="fw-semibold">{{ $item->nama_barang }}</div>
                    <div class="small text-muted">{{ $item->category->nama_kategori }} · {{ $item->lokasi }}</div>
                    <div class="small text-muted">Ditemukan {{ $item->tanggal_kejadian->format('d M Y') }}</div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="mb-3">Ajukan Klaim</h4>

                <form method="POST" action="{{ route('claims.store', $item) }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Bukti kepemilikan</label>
                        <textarea name="bukti_deskripsi" rows="5"
                                  class="form-control @error('bukti_deskripsi') is-invalid @enderror">{{ old('bukti_deskripsi') }}</textarea>
                        <div class="form-text">
                            Jelaskan hal yang hanya diketahui pemilik asli: isi barang, ciri khusus, goresan, stiker,
                            atau kapan dan di mana barang ini hilang. Minimal 20 karakter.
                        </div>
                        @error('bukti_deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto bukti (opsional, JPG atau PNG, maksimal 5 MB)</label>
                        <input type="file" name="bukti_foto" accept="image/png,image/jpeg"
                               class="form-control @error('bukti_foto') is-invalid @enderror">
                        <div class="form-text">Contoh: foto lama barang, struk pembelian, atau foto kartu identitas di dalam dompet.</div>
                        @error('bukti_foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary">Kirim Klaim</button>
                        <a href="{{ route('catalog.show', $item) }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection