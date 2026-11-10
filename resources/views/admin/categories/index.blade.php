@extends('layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
<h4 class="mb-3">Kelola Kategori Barang</h4>

<form method="POST" action="{{ route('admin.categories.store') }}" class="card shadow-sm mb-3">
    @csrf
    <div class="card-body">
        <label class="form-label">Tambah kategori baru</label>
        <div class="input-group">
            <input type="text" name="nama_kategori" value="{{ old('nama_kategori') }}"
                   class="form-control @error('nama_kategori') is-invalid @enderror"
                   placeholder="Contoh: Buku & Alat Tulis">
            <button class="btn btn-primary">Tambah</button>
            @error('nama_kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama kategori</th>
                    <th class="text-center">Jumlah laporan</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $kategori)
                    <tr>
                        <td class="fw-semibold">{{ $kategori->nama_kategori }}</td>
                        <td class="text-center">{{ $kategori->items_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.categories.edit', $kategori) }}" class="btn btn-sm btn-outline-primary">Ubah</a>

                            <form method="POST" action="{{ route('admin.categories.destroy', $kategori) }}" class="d-inline"
                                  onsubmit="return confirm('Hapus kategori {{ e($kategori->nama_kategori) }}?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">Belum ada kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection