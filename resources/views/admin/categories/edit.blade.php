@extends('layouts.app')

@section('title', 'Ubah Kategori')

@section('content')
<div class="mx-auto max-w-md">
    <div class="card p-6 sm:p-8">
        <h1 class="mb-6 text-2xl font-semibold">Ubah Kategori</h1>

        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <x-field name="nama_kategori" label="Nama kategori" :value="$category->nama_kategori" />

            <div class="flex gap-2 pt-2">
                <button class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection