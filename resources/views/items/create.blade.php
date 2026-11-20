@extends('layouts.app')

@php
    $judul = $jenis === 'hilang' ? 'Lapor Barang Hilang' : 'Lapor Barang Ditemukan';
    $labelLokasi = $jenis === 'hilang' ? 'Lokasi terakhir barang terlihat' : 'Lokasi barang ditemukan';
    $labelTanggal = $jenis === 'hilang' ? 'Tanggal kehilangan' : 'Tanggal ditemukan';
@endphp

@section('title', $judul)

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="card p-6 sm:p-8">
        <h1 class="mb-6 text-2xl font-semibold">{{ $judul }}</h1>

        <form method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="jenis_laporan" value="{{ $jenis }}">

            <x-field name="nama_barang" label="Nama barang" />

            <div>
                <label for="category_id" class="field-label">Kategori</label>
                <select id="category_id" name="category_id"
                        @class(['field-input', 'border-red-500' => $errors->has('category_id')])>
                    <option value="">-- Pilih kategori --</option>
                    @foreach ($categories as $kategori)
                        <option value="{{ $kategori->id }}" @selected(old('category_id') == $kategori->id)>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="deskripsi" class="field-label">Deskripsi / ciri-ciri</label>
                <textarea id="deskripsi" name="deskripsi" rows="4"
                          @class(['field-input', 'border-red-500' => $errors->has('deskripsi')])>{{ old('deskripsi') }}</textarea>
                <p class="field-hint">Tulis ciri khusus: warna, merek, stiker, isi, atau tanda lainnya.</p>
                @error('deskripsi') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <x-field name="lokasi" :label="$labelLokasi" />

            <x-field name="tanggal_kejadian" :label="$labelTanggal" type="date"
                     :value="now()->toDateString()" :max="now()->toDateString()" />

            <div>
                <x-field name="foto" label="Foto (opsional, JPG atau PNG, maksimal 5 MB)" type="file"
                         accept="image/png,image/jpeg"
                         class="file:mr-3 file:rounded-md file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-brand-700 hover:file:bg-brand-100" />
                <img id="preview" class="mt-3 hidden max-h-52 rounded-lg border border-slate-200" alt="Pratinjau foto">
            </div>

            <div class="flex gap-2 pt-2">
                <button class="btn btn-primary">Simpan Laporan</button>
                <a href="{{ route('items.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('foto').addEventListener('change', function () {
        const preview = document.getElementById('preview');
        const file = this.files[0];

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }
    });
</script>
@endsection