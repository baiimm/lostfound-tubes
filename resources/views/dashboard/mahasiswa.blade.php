@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
<h1 class="mb-6 text-2xl font-semibold">Halo, {{ auth()->user()->name }}</h1>

<div class="grid gap-4 sm:grid-cols-3">
    @include('dashboard._stat', ['label' => 'Total laporan saya', 'value' => $jumlahLaporan])
    @include('dashboard._stat', ['label' => 'Barang hilang yang dilaporkan', 'value' => $laporanHilang])
    @include('dashboard._stat', ['label' => 'Klaim yang diajukan', 'value' => $jumlahKlaim])
</div>
@endsection