@extends('layouts.app')

@section('title', 'Klaim Saya')

@section('content')
<h1 class="mb-6 text-2xl font-semibold">Klaim Saya</h1>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="th">Barang</th>
                    <th class="th">Tanggal klaim</th>
                    <th class="th">Status</th>
                    <th class="th">Catatan petugas</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($claims as $claim)
                    <tr>
                        <td class="td font-semibold">
                            <a href="{{ route('catalog.show', $claim->item) }}" class="text-brand-700 hover:underline">
                                {{ $claim->item->nama_barang }}
                            </a>
                        </td>
                        <td class="td whitespace-nowrap">{{ $claim->created_at->format('d M Y H:i') }}</td>
                        <td class="td">@include('claims._status', ['status' => $claim->status_klaim])</td>
                        <td class="td text-slate-500">{{ $claim->catatan_petugas ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center text-sm text-slate-500">
                            Belum ada klaim. Cari barangmu di
                            <a href="{{ route('catalog.index') }}" class="font-medium text-brand-600 hover:underline">katalog</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">{{ $claims->links() }}</div>
@endsection