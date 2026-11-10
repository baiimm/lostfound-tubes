@extends('layouts.app')

@section('title', 'Laporan Saya')

@php
    $badgeStatus = [
        'hilang' => ['danger', 'Hilang'],
        'ditemukan' => ['success', 'Ditemukan'],
        'proses_klaim' => ['warning', 'Proses klaim'],
        'dikembalikan' => ['secondary', 'Dikembalikan'],
    ];
@endphp

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h4 class="mb-0">Laporan Saya</h4>
    <div class="d-flex gap-2">
        @if (auth()->user()->role === 'mahasiswa')
            <a href="{{ route('items.create', 'hilang') }}" class="btn btn-danger">+ Lapor Barang Hilang</a>
        @endif
        <a href="{{ route('items.create', 'ditemukan') }}" class="btn btn-success">+ Lapor Barang Ditemukan</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Foto</th>
                    <th>Barang</th>
                    <th>Kategori</th>
                    <th>Jenis</th>
                    <th>Lokasi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    @php
                        [$warna, $teks] = $badgeStatus[$item->status];
                        $bisaUbah = $item->status === $item->jenis_laporan;
                        $bisaHapus = $bisaUbah && $item->claims_count === 0;
                    @endphp
                    <tr>
                        <td style="width: 80px">
                            @if ($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_barang }}"
                                     class="rounded" style="width: 64px; height: 64px; object-fit: cover">
                            @else
                                <div class="bg-light border rounded d-flex align-items-center justify-content-center text-muted small"
                                     style="width: 64px; height: 64px">Tanpa foto</div>
                            @endif
                        </td>
                        <td class="fw-semibold">
                            <a href="{{ route('catalog.show', $item) }}" class="text-decoration-none">{{ $item->nama_barang }}</a>
                        </td>
                        <td>{{ $item->category->nama_kategori }}</td>
                        <td>{{ ucfirst($item->jenis_laporan) }}</td>
                        <td>{{ $item->lokasi }}</td>
                        <td>{{ $item->tanggal_kejadian->format('d M Y') }}</td>
                        <td><span class="badge text-bg-{{ $warna }}">{{ $teks }}</span></td>
                        <td class="text-nowrap">
                            @if ($bisaUbah)
                                <a href="{{ route('items.edit', $item) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endif

                            @if ($bisaHapus)
                                <form method="POST" action="{{ route('items.destroy', $item) }}" class="d-inline"
                                      onsubmit="return confirm('Hapus laporan {{ e($item->nama_barang) }}? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endif

                            @unless ($bisaUbah)
                                <span class="text-muted small">Terkunci</span>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada laporan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $items->links() }}</div>
@endsection