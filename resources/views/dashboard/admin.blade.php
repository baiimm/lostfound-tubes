@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<h1 class="mb-6 text-2xl font-semibold">Dashboard Admin</h1>

<div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
    @include('dashboard._stat', ['label' => 'Total pengguna', 'value' => $totalUser])
    @include('dashboard._stat', ['label' => 'Total laporan', 'value' => $totalLaporan])
    @include('dashboard._stat', ['label' => 'Kategori barang', 'value' => $totalKategori])
    @include('dashboard._stat', ['label' => 'Klaim menunggu verifikasi', 'value' => $klaimMenunggu])
</div>

@if ($totalLaporan === 0)
    <div class="alert alert-info mb-6">Belum ada laporan, jadi grafik masih kosong.</div>
@endif

<div class="mb-4 grid gap-4 lg:grid-cols-5">
    <div class="card p-5 lg:col-span-2">
        <h2 class="mb-3 text-sm font-medium text-slate-500">Laporan per status</h2>
        <div class="relative h-72">
            <canvas id="chartStatus"></canvas>
        </div>
    </div>

    <div class="card p-5 lg:col-span-3">
        <h2 class="mb-3 text-sm font-medium text-slate-500">Laporan per kategori</h2>
        <div class="relative h-72">
            <canvas id="chartKategori"></canvas>
        </div>
    </div>
</div>

<div class="grid gap-4 lg:grid-cols-5">
    <div class="card p-5 lg:col-span-3">
        <h2 class="mb-3 text-sm font-medium text-slate-500">Tren laporan 6 bulan terakhir</h2>
        <div class="relative h-72">
            <canvas id="chartTren"></canvas>
        </div>
    </div>

    <div class="card p-5 lg:col-span-2">
        <h2 class="mb-3 text-sm font-medium text-slate-500">5 lokasi paling sering dilaporkan</h2>
        <div class="relative h-72">
            <canvas id="chartLokasi"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.js"></script>
<script>
    const grafikStatus = @json($grafikStatus);
    const grafikKategori = @json($grafikKategori);
    const grafikTren = @json($grafikTren);
    const grafikLokasi = @json($grafikLokasi);

    // 1. Donat: laporan per status
    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: grafikStatus.labels,
            datasets: [{ data: grafikStatus.data, backgroundColor: grafikStatus.colors }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });

    // 2. Batang: laporan per kategori
    new Chart(document.getElementById('chartKategori'), {
        type: 'bar',
        data: {
            labels: grafikKategori.labels,
            datasets: [{ label: 'Jumlah laporan', data: grafikKategori.data, backgroundColor: '#800000' }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    // 3. Garis: tren bulanan, hilang vs ditemukan
    new Chart(document.getElementById('chartTren'), {
        type: 'line',
        data: {
            labels: grafikTren.labels,
            datasets: [
                { label: 'Barang hilang', data: grafikTren.hilang, borderColor: '#dc3545', backgroundColor: '#dc3545', tension: 0.3 },
                { label: 'Barang ditemukan', data: grafikTren.ditemukan, borderColor: '#198754', backgroundColor: '#198754', tension: 0.3 }
            ]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    // 4. Batang horizontal: lokasi terbanyak
    new Chart(document.getElementById('chartLokasi'), {
        type: 'bar',
        data: {
            labels: grafikLokasi.labels,
            datasets: [{ label: 'Jumlah laporan', data: grafikLokasi.data, backgroundColor: '#c84a4a' }]
        },
        options: {
            indexAxis: 'y',
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });
</script>
@endsection