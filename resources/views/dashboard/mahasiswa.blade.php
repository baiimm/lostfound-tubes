@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
<h4 class="mb-3">Halo, {{ auth()->user()->name }}</h4>
<div class="row g-3">
    <div class="col-md-4">
        @include('dashboard._stat', ['label' => 'Total laporan saya', 'value' => $jumlahLaporan])
    </div>
    <div class="col-md-4">
        @include('dashboard._stat', ['label' => 'Barang hilang yang dilaporkan', 'value' => $laporanHilang])
    </div>
    <div class="col-md-4">
        @include('dashboard._stat', ['label' => 'Klaim yang diajukan', 'value' => $jumlahKlaim])
    </div>
</div>
@endsection