@extends('layouts.app')

@section('title', 'Tinjau Klaim')

@section('content')
<a href="{{ route('review.index') }}" class="btn btn-outline btn-sm mb-4">&larr; Kembali ke daftar klaim</a>

<div class="grid gap-4 lg:grid-cols-2">
    <div class="card overflow-hidden">
        <div class="border-b border-slate-200 px-5 py-3 font-semibold">Laporan barang temuan</div>

        @if ($claim->item->foto)
            <img src="{{ asset('storage/' . $claim->item->foto) }}" alt="{{ $claim->item->nama_barang }}"
                 class="max-h-64 w-full object-cover">
        @endif

        <div class="p-5">
            <h2 class="mb-3 text-lg font-semibold">{{ $claim->item->nama_barang }}</h2>

            <dl class="grid grid-cols-3 gap-x-4 gap-y-2 text-sm">
                <dt class="font-medium text-slate-500">Kategori</dt>
                <dd class="col-span-2">{{ $claim->item->category->nama_kategori }}</dd>

                <dt class="font-medium text-slate-500">Lokasi</dt>
                <dd class="col-span-2">{{ $claim->item->lokasi }}</dd>

                <dt class="font-medium text-slate-500">Tanggal</dt>
                <dd class="col-span-2">{{ $claim->item->tanggal_kejadian->format('d M Y') }}</dd>

                <dt class="font-medium text-slate-500">Dilaporkan oleh</dt>
                <dd class="col-span-2">{{ $claim->item->user->name }}</dd>

                <dt class="font-medium text-slate-500">Deskripsi</dt>
                <dd class="col-span-2">{!! nl2br(e($claim->item->deskripsi)) !!}</dd>
            </dl>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-3">
            <span class="font-semibold">Klaim dari pengguna</span>
            @include('claims._status', ['status' => $claim->status_klaim])
        </div>

        <div class="p-5">
            <dl class="grid grid-cols-3 gap-x-4 gap-y-2 text-sm">
                <dt class="font-medium text-slate-500">Nama</dt>
                <dd class="col-span-2">{{ $claim->user->name }}</dd>

                <dt class="font-medium text-slate-500">NIM</dt>
                <dd class="col-span-2">{{ $claim->user->nim ?? '-' }}{{ $claim->user->prodi ? ', ' . $claim->user->prodi : '' }}</dd>

                <dt class="font-medium text-slate-500">No. HP</dt>
                <dd class="col-span-2">{{ $claim->user->no_hp ?? '-' }}</dd>

                <dt class="font-medium text-slate-500">Email</dt>
                <dd class="col-span-2">{{ $claim->user->email }}</dd>

                <dt class="font-medium text-slate-500">Diajukan</dt>
                <dd class="col-span-2">{{ $claim->created_at->format('d M Y H:i') }}</dd>
            </dl>

            <h3 class="mb-1 mt-5 text-sm font-semibold">Bukti kepemilikan</h3>
            <p class="text-sm text-slate-600">{!! nl2br(e($claim->bukti_deskripsi)) !!}</p>

            @if ($claim->bukti_foto)
                <h3 class="mb-2 mt-5 text-sm font-semibold">Foto bukti</h3>
                <img src="{{ asset('storage/' . $claim->bukti_foto) }}" alt="Foto bukti klaim"
                     class="max-h-56 rounded-lg border border-slate-200">
            @endif

            <hr class="my-5 border-slate-200">

            @if ($claim->status_klaim === 'menunggu')
                <form method="POST" action="{{ route('review.decide', $claim) }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="catatan_petugas" class="field-label">Catatan untuk pengklaim</label>
                        <textarea id="catatan_petugas" name="catatan_petugas" rows="3"
                                  placeholder="Wajib diisi jika menolak. Jika menyetujui, tulis jadwal atau lokasi pengambilan."
                                  @class(['field-input', 'border-red-500' => $errors->has('catatan_petugas')])>{{ old('catatan_petugas') }}</textarea>
                        @error('catatan_petugas') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex gap-2">
                        <button name="keputusan" value="setuju" class="btn btn-success"
                                onclick="return confirm('Setujui klaim ini dan tandai barang sebagai dikembalikan?')">
                            Setujui
                        </button>
                        <button name="keputusan" value="tolak" class="btn btn-outline-danger"
                                onclick="return confirm('Tolak klaim ini?')">
                            Tolak
                        </button>
                    </div>
                </form>
            @else
                <dl class="grid grid-cols-3 gap-x-4 gap-y-2 text-sm">
                    <dt class="font-medium text-slate-500">Diproses oleh</dt>
                    <dd class="col-span-2">{{ $claim->petugas->name ?? '-' }}</dd>

                    <dt class="font-medium text-slate-500">Waktu</dt>
                    <dd class="col-span-2">{{ $claim->verified_at?->format('d M Y H:i') ?? '-' }}</dd>

                    <dt class="font-medium text-slate-500">Catatan</dt>
                    <dd class="col-span-2">{{ $claim->catatan_petugas ?? '-' }}</dd>
                </dl>
            @endif
        </div>
    </div>
</div>
@endsection