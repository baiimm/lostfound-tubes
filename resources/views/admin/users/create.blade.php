@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
<div class="mx-auto max-w-xl">
    <div class="card p-6 sm:p-8">
        <h1 class="mb-6 text-2xl font-semibold">Tambah Pengguna</h1>

        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
            @csrf

            @include('admin.users._form')

            <div class="flex gap-2 pt-2">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection