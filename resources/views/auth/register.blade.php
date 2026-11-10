@extends('layouts.app')

@section('title', 'Daftar')

@php
    $fields = [
        ['name', 'Nama lengkap', 'text'],
        ['nim', 'NIM', 'text'],
        ['email', 'Email', 'email'],
        ['no_hp', 'No. HP (opsional)', 'text'],
    ];
@endphp

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="mb-3">Daftar Akun Mahasiswa</h4>
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    @foreach ($fields as [$name, $label, $type])
                        <div class="mb-3">
                            <label class="form-label">{{ $label }}</label>
                            <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name) }}"
                                   class="form-control @error($name) is-invalid @enderror">
                            @error($name) <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    @endforeach

                    <div class="mb-3">
                        <label class="form-label">Password (minimal 8 karakter)</label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ulangi password</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                    <button class="btn btn-primary w-100">Daftar</button>
                </form>
                <p class="text-center mt-3 mb-0 small">
                    Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection