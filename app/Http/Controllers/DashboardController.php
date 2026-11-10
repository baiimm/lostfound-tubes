<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return redirect()->route(auth()->user()->role . '.dashboard');
    }

    public function mahasiswa()
    {
        $user = auth()->user();

        return view('dashboard.mahasiswa', [
            'jumlahLaporan' => $user->items()->count(),
            'laporanHilang' => $user->items()->where('jenis_laporan', 'hilang')->count(),
            'jumlahKlaim' => $user->claims()->count(),
        ]);
    }

    public function petugas()
    {
        return view('dashboard.petugas', [
            'klaimMenunggu' => Claim::where('status_klaim', 'menunggu')->count(),
            'barangDisimpan' => Item::where('status', 'ditemukan')->count(),
        ]);
    }

    public function admin()
    {
        // 1. Laporan per status (donat)
        $namaStatus = [
            'hilang' => 'Hilang',
            'ditemukan' => 'Ditemukan',
            'proses_klaim' => 'Proses klaim',
            'dikembalikan' => 'Dikembalikan',
        ];

        $hitungStatus = Item::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $grafikStatus = [
            'labels' => array_values($namaStatus),
            'data' => collect(array_keys($namaStatus))
                ->map(fn ($kunci) => $hitungStatus[$kunci] ?? 0)
                ->all(),
            'colors' => ['#dc3545', '#198754', '#ffc107', '#6c757d'],
        ];

        // 2. Laporan per kategori (batang)
        $kategori = Category::withCount('items')
            ->orderByDesc('items_count')
            ->orderBy('nama_kategori')
            ->get();

        $grafikKategori = [
            'labels' => $kategori->pluck('nama_kategori')->all(),
            'data' => $kategori->pluck('items_count')->all(),
        ];

        // 3. Tren 6 bulan terakhir berdasarkan tanggal kejadian (garis)
        $awal = now()->startOfMonth()->subMonths(5);

        $laporanEnamBulan = Item::where('tanggal_kejadian', '>=', $awal)
            ->get(['jenis_laporan', 'tanggal_kejadian']);

        $labelBulan = [];
        $dataHilang = [];
        $dataDitemukan = [];

        for ($i = 0; $i < 6; $i++) {
            $bulan = $awal->copy()->addMonths($i);
            $kunci = $bulan->format('Y-m');

            $labelBulan[] = $bulan->format('M Y');

            $perBulan = $laporanEnamBulan->filter(
                fn ($item) => $item->tanggal_kejadian->format('Y-m') === $kunci
            );

            $dataHilang[] = $perBulan->where('jenis_laporan', 'hilang')->count();
            $dataDitemukan[] = $perBulan->where('jenis_laporan', 'ditemukan')->count();
        }

        $grafikTren = [
            'labels' => $labelBulan,
            'hilang' => $dataHilang,
            'ditemukan' => $dataDitemukan,
        ];

        // 4. Lima lokasi paling sering dilaporkan (batang horizontal)
        $lokasi = Item::select('lokasi', DB::raw('count(*) as total'))
            ->groupBy('lokasi')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $grafikLokasi = [
            'labels' => $lokasi->pluck('lokasi')->all(),
            'data' => $lokasi->pluck('total')->all(),
        ];

        return view('dashboard.admin', [
            'totalUser' => User::count(),
            'totalLaporan' => Item::count(),
            'totalKategori' => Category::count(),
            'klaimMenunggu' => Claim::where('status_klaim', 'menunggu')->count(),
            'grafikStatus' => $grafikStatus,
            'grafikKategori' => $grafikKategori,
            'grafikTren' => $grafikTren,
            'grafikLokasi' => $grafikLokasi,
        ]);
    }
}