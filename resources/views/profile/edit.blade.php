@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="mx-auto max-w-xl">
    <div class="card p-6 sm:p-8">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-semibold">Profil Saya</h1>
            <span class="badge badge-gray">{{ $user->role }}</span>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <x-field name="name" label="Nama lengkap" :value="$user->name" />
            <x-field name="nim" label="NIM (opsional)" :value="$user->nim" />
            <x-field name="prodi" label="Program studi / jurusan (opsional)" :value="$user->prodi" />
            <x-field name="email" label="Email" type="email" :value="$user->email" />
            <x-field name="no_hp" label="No. HP (opsional)" :value="$user->no_hp" />

            <hr class="border-slate-200">

            <div>
                <h2 class="font-semibold">Ganti password</h2>
                <p class="text-sm text-slate-500">Kosongkan bagian ini jika tidak ingin mengganti password.</p>
            </div>

            <x-field name="current_password" label="Password saat ini" type="password" />
            <x-field name="password" label="Password baru (minimal 8 karakter)" type="password" />
            <x-field name="password_confirmation" label="Ulangi password baru" type="password" />

            <button class="btn btn-primary">Simpan Profil</button>
        </form>
    </div>
</div>
@endsection