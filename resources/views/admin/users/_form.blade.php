@php
    $isEdit = $user->exists;
    $self = $isEdit && $user->id === auth()->id();

    $daftarRole = [
        'mahasiswa' => 'Mahasiswa',
        'petugas' => 'Petugas Keamanan',
        'admin' => 'Admin',
    ];
@endphp

<x-field name="name" label="Nama lengkap" :value="$user->name" />
<x-field name="nim" label="NIM (opsional untuk petugas dan admin)" :value="$user->nim" />
<x-field name="prodi" label="Program studi / jurusan (opsional)" :value="$user->prodi" />
<x-field name="email" label="Email" type="email" :value="$user->email" />
<x-field name="no_hp" label="No. HP (opsional)" :value="$user->no_hp" />

<div>
    <label for="role" class="field-label">Role</label>
    <select id="role" name="role" @disabled($self)
            @class(['field-input', 'border-red-500' => $errors->has('role')])>
        @foreach ($daftarRole as $nilai => $label)
            <option value="{{ $nilai }}" @selected(old('role', $user->role) === $nilai)>{{ $label }}</option>
        @endforeach
    </select>
    @if ($self)
        <p class="field-hint">Kamu tidak dapat mengubah role atau status akunmu sendiri.</p>
    @endif
    @error('role') <p class="field-error">{{ $message }}</p> @enderror
</div>

@if ($isEdit)
    <label class="flex items-center gap-2 text-sm text-slate-700">
        <input type="checkbox" name="is_active" value="1" @checked(old() ? old('is_active') : $user->is_active)
               @disabled($self)
               class="size-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500 disabled:opacity-50">
        Akun aktif (bisa login)
    </label>
@endif

<x-field name="password"
         :label="'Password ' . ($isEdit ? '(kosongkan jika tidak ingin mengubah)' : '(minimal 8 karakter)')"
         type="password" />
<x-field name="password_confirmation" label="Ulangi password" type="password" />