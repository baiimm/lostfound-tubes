@extends('layouts.app')

@section('title', 'Ajukan Klaim')

@section('content')
<div class="mx-auto max-w-2xl">
    <a href="{{ route('catalog.show', $item) }}" class="btn btn-outline btn-sm mb-4">&larr; Kembali ke detail barang</a>

    <div class="card mb-4 flex items-center gap-4 p-4">
        @if ($item->foto)
            <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_barang }}"
                 class="size-20 rounded-lg object-cover">
        @else
            <div class="flex size-20 items-center justify-center rounded-lg bg-slate-100 text-center text-xs text-slate-400">
                Tanpa foto
            </div>
        @endif
        <div>
            <div class="font-semibold">{{ $item->nama_barang }}</div>
            <div class="text-sm text-slate-500">{{ $item->category->nama_kategori }} · {{ $item->lokasi }}</div>
            <div class="text-sm text-slate-500">Ditemukan {{ $item->tanggal_kejadian->format('d M Y') }}</div>
        </div>
    </div>

    <div class="card p-6 sm:p-8">
        <h1 class="mb-6 text-2xl font-semibold">Ajukan Klaim</h1>

        <form method="POST" action="{{ route('claims.store', $item) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label for="bukti_deskripsi" class="field-label">Bukti kepemilikan</label>
                <textarea id="bukti_deskripsi" name="bukti_deskripsi" rows="5"
                          @class(['field-input', 'border-red-500' => $errors->has('bukti_deskripsi')])>{{ old('bukti_deskripsi') }}</textarea>
                <p class="field-hint">
                    Jelaskan hal yang hanya diketahui pemilik asli: isi barang, ciri khusus, goresan, stiker,
                    atau kapan dan di mana barang ini hilang. Minimal 20 karakter.
                </p>
                @error('bukti_deskripsi') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <x-field name="bukti_foto" label="Foto bukti (opsional, JPG atau PNG, maksimal 5 MB)" type="file"
                     accept="image/png,image/jpeg"
                     hint="Contoh: foto lama barang, struk pembelian, atau foto kartu identitas di dalam dompet."
                     class="file:mr-3 file:rounded-md file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-brand-700 hover:file:bg-brand-100" />

            <div class="flex gap-2 pt-2">
                <button class="btn btn-primary">Kirim Klaim</button>
                <a href="{{ route('catalog.show', $item) }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection