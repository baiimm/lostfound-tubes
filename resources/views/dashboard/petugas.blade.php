@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('content')
<h1 class="mb-6 text-2xl font-semibold">Dashboard Petugas Keamanan</h1>

<div class="grid gap-4 sm:grid-cols-2">
    @include('dashboard._stat', ['label' => 'Klaim menunggu verifikasi', 'value' => $klaimMenunggu])
    @include('dashboard._stat', ['label' => 'Barang temuan tersimpan', 'value' => $barangDisimpan])
</div>
@endsection