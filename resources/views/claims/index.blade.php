@extends('layouts.app')

@section('title', 'Klaim Saya')

@section('content')
<h4 class="mb-3">Klaim Saya</h4>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Barang</th>
                    <th>Tanggal klaim</th>
                    <th>Status</th>
                    <th>Catatan petugas</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($claims as $claim)
                    <tr>
                        <td>
                            <a href="{{ route('catalog.show', $claim->item) }}" class="fw-semibold text-decoration-none">
                                {{ $claim->item->nama_barang }}
                            </a>
                        </td>
                        <td>{{ $claim->created_at->format('d M Y H:i') }}</td>
                        <td>@include('claims._status', ['status' => $claim->status_klaim])</td>
                        <td class="text-muted small">{{ $claim->catatan_petugas ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            Belum ada klaim. Cari barangmu di <a href="{{ route('catalog.index') }}">katalog</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $claims->links() }}</div>
@endsection