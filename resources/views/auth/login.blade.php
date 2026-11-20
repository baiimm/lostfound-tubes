@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="mx-auto max-w-md">
    <div class="card p-6 sm:p-8">
        <h1 class="text-2xl font-semibold">Masuk</h1>
        <p class="mb-6 mt-1 text-sm text-slate-500">Masuk untuk melapor dan mengklaim barang.</p>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <x-field name="email" label="Email" type="email" required autofocus />
            <x-field name="password" label="Password" type="password" required />

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="size-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                Ingat saya
            </label>

            <button class="btn btn-primary w-full">Masuk</button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-medium text-brand-600 hover:underline">Daftar</a>
        </p>
    </div>
</div>
@endsection