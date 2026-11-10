@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<h4 class="mb-3">Dashboard Admin</h4>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        @include('dashboard._stat', ['label' => 'Total pengguna', 'value' => $totalUser])
    </div>
    <div class="col-6 col-lg-3">
        @include('dashboard._stat', ['label' => 'Total laporan', 'value' => $totalLaporan])
    </div>
    <div class="col-6 col-lg-3">
        @include('dashboard._stat', ['label' => 'Kategori barang', 'value' => $totalKategori])
    </div>
    <div class="col-6 col-lg-3">
        @include('dashboard._stat', ['label' => 'Klaim menunggu verifikasi', 'value' => $klaimMenunggu])
    </div>
</div>

@if ($totalLaporan === 0)
    <div class="alert alert-info">Belum ada laporan, jadi grafik masih kosong.</div>
@endif

<div class="row g-3 mb-3">
    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted">Laporan per status</h6>
                <div style="position: relative; height: 280px">
                    <canvas id="chartStatus"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted">Laporan per kategori</h6>
                <div style="position: relative; height: 280px">
                    <canvas id="chartKategori"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted">Tren laporan 6 bulan terakhir</h6>
                <div style="position: relative; height: 280px">
                    <canvas id="chartTren"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted">5 lokasi paling sering dilaporkan</h6>
                <div style="position: relative; height: 280px">
                    <canvas id="chartLokasi"></canvas>
                </div>
            </div>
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
            datasets: [{ label: 'Jumlah laporan', data: grafikKategori.data, backgroundColor: '#0d6efd' }]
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
            datasets: [{ label: 'Jumlah laporan', data: grafikLokasi.data, backgroundColor: '#6f42c1' }]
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