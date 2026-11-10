@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@php
    $badgeRole = [
        'admin' => 'danger',
        'petugas' => 'info',
        'mahasiswa' => 'secondary',
    ];
@endphp

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h4 class="mb-0">Kelola Pengguna</h4>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ Tambah Pengguna</a>
</div>

<form method="GET" action="{{ route('admin.users.index') }}" class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="row g-2">
            <div class="col-md-6">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                       placeholder="Cari nama, email, atau NIM...">
            </div>
            <div class="col-md-3">
                <select name="role" class="form-select">
                    <option value="">Semua role</option>
                    <option value="mahasiswa" @selected(request('role') === 'mahasiswa')>Mahasiswa</option>
                    <option value="petugas" @selected(request('role') === 'petugas')>Petugas Keamanan</option>
                    <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary">Cari</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="text-center">Laporan</th>
                    <th class="text-center">Klaim</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $p)
                    <tr>
                        <td class="fw-semibold">{{ $p->name }}</td>
                        <td>{{ $p->nim ?? '-' }}</td>
                        <td>{{ $p->email }}</td>
                        <td><span class="badge text-bg-{{ $badgeRole[$p->role] }}">{{ $p->role }}</span></td>
                        <td>
                            @if ($p->is_active)
                                <span class="badge text-bg-success">Aktif</span>
                            @else
                                <span class="badge text-bg-dark">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-center">{{ $p->items_count }}</td>
                        <td class="text-center">{{ $p->claims_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.users.edit', $p) }}" class="btn btn-sm btn-outline-primary">Ubah</a>

                            @if ($p->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.toggle', $p) }}" class="d-inline"
                                      onsubmit="return confirm('{{ $p->is_active ? 'Nonaktifkan' : 'Aktifkan kembali' }} akun {{ e($p->name) }}?')">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-{{ $p->is_active ? 'danger' : 'success' }}">
                                        {{ $p->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada pengguna yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $users->links() }}</div>
@endsection