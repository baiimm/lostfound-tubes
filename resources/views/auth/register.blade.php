@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div class="mx-auto max-w-lg">
    <div class="card p-6 sm:p-8">
        <h1 class="text-2xl font-semibold">Daftar Akun Mahasiswa</h1>
        <p class="mb-6 mt-1 text-sm text-slate-500">Buat akun untuk melaporkan dan mengklaim barang.</p>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <x-field name="name" label="Nama lengkap" />
            <x-field name="nim" label="NIM" />
            <x-field name="prodi" label="Program studi / jurusan" />
            <x-field name="email" label="Email" type="email" />
            <x-field name="no_hp" label="No. HP (opsional)" />
            <x-field name="password" label="Password (minimal 8 karakter)" type="password" />
            <x-field name="password_confirmation" label="Ulangi password" type="password" />

            <button class="btn btn-primary w-full">Daftar</button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-medium text-brand-600 hover:underline">Masuk</a>
        </p>
    </div>
</div>
@endsection