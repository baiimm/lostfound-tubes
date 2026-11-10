@extends('layouts.app')

@php
    $judul = $jenis === 'hilang' ? 'Lapor Barang Hilang' : 'Lapor Barang Ditemukan';
    $labelLokasi = $jenis === 'hilang' ? 'Lokasi terakhir barang terlihat' : 'Lokasi barang ditemukan';
    $labelTanggal = $jenis === 'hilang' ? 'Tanggal kehilangan' : 'Tanggal ditemukan';
@endphp

@section('title', $judul)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="mb-3">{{ $judul }}</h4>

                <form method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="jenis_laporan" value="{{ $jenis }}">

                    <div class="mb-3">
                        <label class="form-label">Nama barang</label>
                        <input type="text" name="nama_barang" value="{{ old('nama_barang') }}"
                               class="form-control @error('nama_barang') is-invalid @enderror">
                        @error('nama_barang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">-- Pilih kategori --</option>
                            @foreach ($categories as $kategori)
                                <option value="{{ $kategori->id }}" @selected(old('category_id') == $kategori->id)>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi / ciri-ciri</label>
                        <textarea name="deskripsi" rows="4"
                                  class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
                        <div class="form-text">Tulis ciri khusus: warna, merek, stiker, isi, atau tanda lainnya.</div>
                        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ $labelLokasi }}</label>
                        <input type="text" name="lokasi" value="{{ old('lokasi') }}"
                               class="form-control @error('lokasi') is-invalid @enderror">
                        @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ $labelTanggal }}</label>
                        <input type="date" name="tanggal_kejadian"
                               value="{{ old('tanggal_kejadian', now()->toDateString()) }}"
                               max="{{ now()->toDateString() }}"
                               class="form-control @error('tanggal_kejadian') is-invalid @enderror">
                        @error('tanggal_kejadian') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto (opsional, JPG atau PNG, maksimal 2 MB)</label>
                        <input type="file" name="foto" id="foto" accept="image/png,image/jpeg"
                               class="form-control @error('foto') is-invalid @enderror">
                        @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <img id="preview" class="img-thumbnail mt-2 d-none" style="max-height: 200px" alt="Pratinjau foto">
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary">Simpan Laporan</button>
                        <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('foto').addEventListener('change', function () {
        const preview = document.getElementById('preview');
        const file = this.files[0];

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        } else {
            preview.classList.add('d-none');
        }
    });
</script>
@endsection