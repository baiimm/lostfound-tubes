@extends('layouts.app')

@php
    $jenis = $item->jenis_laporan;
    $judul = $jenis === 'hilang' ? 'Ubah Laporan Barang Hilang' : 'Ubah Laporan Barang Ditemukan';
    $labelLokasi = $jenis === 'hilang' ? 'Lokasi terakhir barang terlihat' : 'Lokasi barang ditemukan';
    $labelTanggal = $jenis === 'hilang' ? 'Tanggal kehilangan' : 'Tanggal ditemukan';
@endphp

@section('title', $judul)

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="card p-6 sm:p-8">
        <h1 class="mb-6 text-2xl font-semibold">{{ $judul }}</h1>

        <form method="POST" action="{{ route('items.update', $item) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <x-field name="nama_barang" label="Nama barang" :value="$item->nama_barang" />

            <div>
                <label for="category_id" class="field-label">Kategori</label>
                <select id="category_id" name="category_id"
                        @class(['field-input', 'border-red-500' => $errors->has('category_id')])>
                    @foreach ($categories as $kategori)
                        <option value="{{ $kategori->id }}"
                                @selected(old('category_id', $item->category_id) == $kategori->id)>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="deskripsi" class="field-label">Deskripsi / ciri-ciri</label>
                <textarea id="deskripsi" name="deskripsi" rows="4"
                          @class(['field-input', 'border-red-500' => $errors->has('deskripsi')])>{{ old('deskripsi', $item->deskripsi) }}</textarea>
                @error('deskripsi') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <x-field name="lokasi" :label="$labelLokasi" :value="$item->lokasi" />

            <x-field name="tanggal_kejadian" :label="$labelTanggal" type="date"
                     :value="$item->tanggal_kejadian->toDateString()" :max="now()->toDateString()" />

            <div>
                <span class="field-label">Foto</span>

                @if ($item->foto)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto saat ini"
                             class="max-h-40 rounded-lg border border-slate-200">
                        <label class="mt-2 flex items-center gap-2 text-sm text-slate-600">
                            <input type="checkbox" name="hapus_foto" value="1" @checked(old('hapus_foto'))
                                   class="size-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                            Hapus foto saat ini
                        </label>
                    </div>
                @endif

                <x-field name="foto" label="{{ $item->foto ? 'Ganti dengan foto baru (opsional)' : 'Unggah foto (opsional)' }}"
                         type="file" accept="image/png,image/jpeg" hint="JPG atau PNG, maksimal 5 MB."
                         class="file:mr-3 file:rounded-md file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-brand-700 hover:file:bg-brand-100" />
                <img id="preview" class="mt-3 hidden max-h-52 rounded-lg border border-slate-200" alt="Pratinjau foto baru">
            </div>

            <div class="flex gap-2 pt-2">
                <button class="btn btn-primary">Simpan Perubahan</button>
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