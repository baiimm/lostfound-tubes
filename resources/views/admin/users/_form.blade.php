@php
    $isEdit = $user->exists;
    $self = $isEdit && $user->id === auth()->id();

    $fields = [
        ['name', 'Nama lengkap', 'text'],
        ['nim', 'NIM (opsional untuk petugas dan admin)', 'text'],
        ['email', 'Email', 'email'],
        ['no_hp', 'No. HP (opsional)', 'text'],
    ];

    $daftarRole = [
        'mahasiswa' => 'Mahasiswa',
        'petugas' => 'Petugas Keamanan',
        'admin' => 'Admin',
    ];
@endphp

@foreach ($fields as [$name, $label, $type])
    <div class="mb-3">
        <label class="form-label">{{ $label }}</label>
        <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $user->$name) }}"
               class="form-control @error($name) is-invalid @enderror">
        @error($name) <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
@endforeach

<div class="mb-3">
    <label class="form-label">Role</label>
    <select name="role" class="form-select @error('role') is-invalid @enderror" @disabled($self)>
        @foreach ($daftarRole as $nilai => $label)
            <option value="{{ $nilai }}" @selected(old('role', $user->role) === $nilai)>{{ $label }}</option>
        @endforeach
    </select>
    @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
    @if ($self)
        <div class="form-text">Kamu tidak dapat mengubah role atau status akunmu sendiri.</div>
    @endif
</div>

@if ($isEdit)
    <div class="form-check form-switch mb-3">
        <input class="form-check-input" type="checkbox" role="switch" name="is_active" id="is_active" value="1"
               @checked(old() ? old('is_active') : $user->is_active) @disabled($self)>
        <label class="form-check-label" for="is_active">Akun aktif (bisa login)</label>
    </div>
@endif

<div class="mb-3">
    <label class="form-label">Password {{ $isEdit ? '(kosongkan jika tidak ingin mengubah)' : '(minimal 8 karakter)' }}</label>
    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Ulangi password</label>
    <input type="password" name="password_confirmation" class="form-control">
</div>