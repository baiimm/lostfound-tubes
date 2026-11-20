@extends('layouts.app')

@section('title', 'Laporan Saya')

@php
    $badgeStatus = [
        'hilang' => ['badge-red', 'Hilang'],
        'ditemukan' => ['badge-green', 'Ditemukan'],
        'proses_klaim' => ['badge-yellow', 'Proses klaim'],
        'dikembalikan' => ['badge-gray', 'Dikembalikan'],
    ];
@endphp

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold">Laporan Saya</h1>

    <div class="flex flex-wrap gap-2">
        @if (auth()->user()->role === 'mahasiswa')
            <a href="{{ route('items.create', 'hilang') }}" class="btn btn-danger">+ Lapor Barang Hilang</a>
        @endif
        <a href="{{ route('items.create', 'ditemukan') }}" class="btn btn-success">+ Lapor Barang Ditemukan</a>
    </div>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="th">Foto</th>
                    <th class="th">Barang</th>
                    <th class="th">Kategori</th>
                    <th class="th">Jenis</th>
                    <th class="th">Lokasi</th>
                    <th class="th">Tanggal</th>
                    <th class="th">Status</th>
                    <th class="th">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($items as $item)
                    @php
                        [$kelas, $teks] = $badgeStatus[$item->status];
                        $bisaUbah = $item->status === $item->jenis_laporan;
                        $bisaHapus = $bisaUbah && $item->claims_count === 0;
                    @endphp
                    <tr>
                        <td class="td">
                            @if ($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_barang }}"
                                     class="size-16 rounded-lg object-cover">
                            @else
                                <div class="flex size-16 items-center justify-center rounded-lg bg-slate-100 text-center text-xs text-slate-400">
                                    Tanpa foto
                                </div>
                            @endif
                        </td>
                        <td class="td font-semibold">
                            <a href="{{ route('catalog.show', $item) }}" class="text-brand-700 hover:underline">{{ $item->nama_barang }}</a>
                        </td>
                        <td class="td">{{ $item->category->nama_kategori }}</td>
                        <td class="td">{{ ucfirst($item->jenis_laporan) }}</td>
                        <td class="td">{{ $item->lokasi }}</td>
                        <td class="td whitespace-nowrap">{{ $item->tanggal_kejadian->format('d M Y') }}</td>
                        <td class="td"><span class="badge {{ $kelas }}">{{ $teks }}</span></td>
                        <td class="td whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                @if ($bisaUbah)
                                    <a href="{{ route('items.edit', $item) }}" class="btn btn-outline-primary btn-sm">Ubah</a>
                                @endif

                                @if ($bisaHapus)
                                    <form method="POST" action="{{ route('items.destroy', $item) }}"
                                          onsubmit="return confirm('Hapus laporan {{ e($item->nama_barang) }}? Tindakan ini tidak dapat dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                @endif

                                @unless ($bisaUbah)
                                    <span class="text-xs text-slate-400">Terkunci</span>
                                @endunless
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center text-sm text-slate-500">Belum ada laporan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">{{ $items->links() }}</div>
@endsection