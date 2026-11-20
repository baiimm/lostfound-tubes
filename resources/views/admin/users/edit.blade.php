@extends('layouts.app')

@section('title', 'Ubah Pengguna')

@section('content')
<div class="mx-auto max-w-xl">
    <div class="card p-6 sm:p-8">
        <h1 class="mb-6 text-2xl font-semibold">Ubah Pengguna</h1>

        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
            @csrf
            @method('PUT')

            @include('admin.users._form')

            <div class="flex gap-2 pt-2">
                <button class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection