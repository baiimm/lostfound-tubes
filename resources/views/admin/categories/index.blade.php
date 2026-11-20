@extends('layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
<h1 class="mb-6 text-2xl font-semibold">Kelola Kategori Barang</h1>

<form method="POST" action="{{ route('admin.categories.store') }}" class="card mb-6 p-5">
    @csrf

    <label for="nama_kategori" class="field-label">Tambah kategori baru</label>
    <div class="flex gap-2">
        <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}"
               placeholder="Contoh: Buku &amp; Alat Tulis"
               @class(['field-input', 'border-red-500' => $errors->has('nama_kategori')])>
        <button class="btn btn-primary shrink-0">Tambah</button>
    </div>
    @error('nama_kategori') <p class="field-error">{{ $message }}</p> @enderror
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="th">Nama kategori</th>
                    <th class="th text-center">Jumlah laporan</th>
                    <th class="th"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($categories as $kategori)
                    <tr>
                        <td class="td font-semibold">{{ $kategori->nama_kategori }}</td>
                        <td class="td text-center">{{ $kategori->items_count }}</td>
                        <td class="td whitespace-nowrap">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.categories.edit', $kategori) }}" class="btn btn-outline-primary btn-sm">Ubah</a>

                                <form method="POST" action="{{ route('admin.categories.destroy', $kategori) }}"
                                      onsubmit="return confirm('Hapus kategori {{ e($kategori->nama_kategori) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-10 text-center text-sm text-slate-500">Belum ada kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection