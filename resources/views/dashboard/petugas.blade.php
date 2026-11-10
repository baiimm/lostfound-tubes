@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('content')
<h4 class="mb-3">Dashboard Petugas Keamanan</h4>
<div class="row g-3">
    <div class="col-md-6">
        @include('dashboard._stat', ['label' => 'Klaim menunggu verifikasi', 'value' => $klaimMenunggu])
    </div>
    <div class="col-md-6">
        @include('dashboard._stat', ['label' => 'Barang temuan tersimpan', 'value' => $barangDisimpan])
    </div>
</div>
@endsection