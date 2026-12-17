@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@php
    $badgeRole = [
        'admin' => 'badge-red',
        'petugas' => 'badge-blue',
        'mahasiswa' => 'badge-gray',
    ];
@endphp

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold">Kelola Pengguna</h1>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ Tambah Pengguna</a>
</div>

<form method="GET" action="{{ route('admin.users.index') }}" class="card mb-6 p-4">
    <div class="grid gap-3 md:grid-cols-12">
        <div class="md:col-span-6">
            <input type="text" name="q" value="{{ request('q') }}" class="field-input"
                   placeholder="Cari nama, email, atau NIM...">
        </div>

        <div class="md:col-span-3">
            <select name="role" class="field-input">
                <option value="">Semua role</option>
                <option value="mahasiswa" @selected(request('role') === 'mahasiswa')>Mahasiswa</option>
                <option value="petugas" @selected(request('role') === 'petugas')>Petugas Keamanan</option>
                <option value="admin" @selected(request('role') === 'admin')>Admin</option>
            </select>
        </div>

        <div class="flex gap-2 md:col-span-3">
            <button class="btn btn-primary">Cari</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Reset</a>
        </div>
    </div>
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="th">Nama</th>
                    <th class="th">NIM</th>
                    <th class="th">Email</th>
                    <th class="th">Role</th>
                    <th class="th">Status</th>
                    <th class="th text-center">Laporan</th>
                    <th class="th text-center">Klaim</th>
                    <th class="th"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($users as $p)
                    <tr>
                        <td class="td font-semibold">{{ $p->name }}</td>
                        <td class="td">{{ $p->nim ?? '-' }}{{ $p->prodi ? ', ' . $p->prodi : '' }}</td>
                        <td class="td">{{ $p->email }}</td>
                        <td class="td"><span class="badge {{ $badgeRole[$p->role] }}">{{ $p->role }}</span></td>
                        <td class="td">
                            @if ($p->is_active)
                                <span class="badge badge-green">Aktif</span>
                            @else
                                <span class="badge bg-slate-800 text-white">Nonaktif</span>
                            @endif
                        </td>
                        <td class="td text-center">{{ $p->items_count }}</td>
                        <td class="td text-center">{{ $p->claims_count }}</td>
                        <td class="td whitespace-nowrap">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.users.edit', $p) }}" class="btn btn-outline-primary btn-sm">Ubah</a>

                                @if ($p->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.toggle', $p) }}"
                                          onsubmit="return confirm('{{ $p->is_active ? 'Nonaktifkan' : 'Aktifkan kembali' }} akun {{ e($p->name) }}?')">
                                        @csrf
                                        <button class="btn btn-sm {{ $p->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                            {{ $p->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center text-sm text-slate-500">Tidak ada pengguna yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">{{ $users->links() }}</div>
@endsection