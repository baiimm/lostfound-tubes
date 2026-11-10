@extends('layouts.app')

@php
    $jenis = $item->jenis_laporan;
    $judul = $jenis === 'hilang' ? 'Ubah Laporan Barang Hilang' : 'Ubah Laporan Barang Ditemukan';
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

                <form method="POST" action="{{ route('items.update', $item) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama barang</label>
                        <input type="text" name="nama_barang" value="{{ old('nama_barang', $item->nama_barang) }}"
                               class="form-control @error('nama_barang') is-invalid @enderror">
                        @error('nama_barang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            @foreach ($categories as $kategori)
                                <option value="{{ $kategori->id }}"
                                        @selected(old('category_id', $item->category_id) == $kategori->id)>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi / ciri-ciri</label>
                        <textarea name="deskripsi" rows="4"
                                  class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $item->deskripsi) }}</textarea>
                        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ $labelLokasi }}</label>
                        <input type="text" name="lokasi" value="{{ old('lokasi', $item->lokasi) }}"
                               class="form-control @error('lokasi') is-invalid @enderror">
                        @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ $labelTanggal }}</label>
                        <input type="date" name="tanggal_kejadian"
                               value="{{ old('tanggal_kejadian', $item->tanggal_kejadian->toDateString()) }}"
                               max="{{ now()->toDateString() }}"
                               class="form-control @error('tanggal_kejadian') is-invalid @enderror">
                        @error('tanggal_kejadian') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto</label>

                        @if ($item->foto)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto saat ini"
                                     class="img-thumbnail" style="max-height: 160px">
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="hapus_foto" id="hapus_foto" value="1"
                                           @checked(old('hapus_foto'))>
                                    <label class="form-check-label" for="hapus_foto">Hapus foto saat ini</label>
                                </div>
                            </div>
                        @endif

                        <input type="file" name="foto" id="foto" accept="image/png,image/jpeg"
                               class="form-control @error('foto') is-invalid @enderror">
                        <div class="form-text">
                            {{ $item->foto ? 'Pilih file baru untuk mengganti foto.' : 'Opsional.' }}
                            JPG atau PNG, maksimal 5 MB.
                        </div>
                        @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <img id="preview" class="img-thumbnail mt-2 d-none" style="max-height: 200px" alt="Pratinjau foto baru">
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary">Simpan Perubahan</button>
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