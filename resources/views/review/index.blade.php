@extends('layouts.app')

@section('title', 'Verifikasi Klaim')

@section('content')
<h4 class="mb-3">Verifikasi Klaim</h4>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Pengklaim</th>
                    <th>Barang</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($claims as $claim)
                    <tr>
                        <td>{{ $claim->created_at->format('d M Y H:i') }}</td>
                        <td>
                            {{ $claim->user->name }}
                            <div class="small text-muted">{{ $claim->user->nim ?? '-' }}</div>
                        </td>
                        <td class="fw-semibold">{{ $claim->item->nama_barang }}</td>
                        <td>@include('claims._status', ['status' => $claim->status_klaim])</td>
                        <td class="text-end">
                            <a href="{{ route('review.show', $claim) }}" class="btn btn-sm btn-primary">
                                {{ $claim->status_klaim === 'menunggu' ? 'Tinjau' : 'Lihat' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada klaim yang masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $claims->links() }}</div>
@endsection