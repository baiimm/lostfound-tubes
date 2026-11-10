@extends('layouts.app')

@section('title', 'Profil Saya')

@php
    $fields = [
        ['name', 'Nama lengkap', 'text'],
        ['nim', 'NIM (opsional)', 'text'],
        ['email', 'Email', 'email'],
        ['no_hp', 'No. HP (opsional)', 'text'],
    ];
@endphp

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">Profil Saya</h4>
                    <span class="badge text-bg-secondary">{{ $user->role }}</span>
                </div>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    @foreach ($fields as [$name, $label, $type])
                        <div class="mb-3">
                            <label class="form-label">{{ $label }}</label>
                            <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $user->$name) }}"
                                   class="form-control @error($name) is-invalid @enderror">
                            @error($name) <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    @endforeach

                    <hr>
                    <h6 class="mb-1">Ganti password</h6>
                    <p class="text-muted small">Kosongkan bagian ini jika tidak ingin mengganti password.</p>

                    <div class="mb-3">
                        <label class="form-label">Password saat ini</label>
                        <input type="password" name="current_password"
                               class="form-control @error('current_password') is-invalid @enderror">
                        @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password baru (minimal 8 karakter)</label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ulangi password baru</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>

                    <button class="btn btn-primary">Simpan Profil</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection