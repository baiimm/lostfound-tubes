@extends('layouts.app')

@section('title', 'Verifikasi Klaim')

@section('content')
<h1 class="mb-6 text-2xl font-semibold">Verifikasi Klaim</h1>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="th">Tanggal</th>
                    <th class="th">Pengklaim</th>
                    <th class="th">Barang</th>
                    <th class="th">Status</th>
                    <th class="th"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($claims as $claim)
                    <tr>
                        <td class="td whitespace-nowrap">{{ $claim->created_at->format('d M Y H:i') }}</td>
                        <td class="td">
                            <div class="font-medium">{{ $claim->user->name }}</div>
                            <div class="text-xs text-slate-500">{{ $claim->user->nim ?? '-' }}{{ $claim->user->prodi ? ', ' . $claim->user->prodi : '' }}</div>
                        </td>
                        <td class="td font-semibold">{{ $claim->item->nama_barang }}</td>
                        <td class="td">@include('claims._status', ['status' => $claim->status_klaim])</td>
                        <td class="td text-right">
                            <a href="{{ route('review.show', $claim) }}" class="btn btn-primary btn-sm">
                                {{ $claim->status_klaim === 'menunggu' ? 'Tinjau' : 'Lihat' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-sm text-slate-500">Belum ada klaim yang masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">{{ $claims->links() }}</div>
@endsection