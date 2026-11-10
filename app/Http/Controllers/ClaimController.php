<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClaimController extends Controller
{
    public function index()
    {
        $claims = auth()->user()
            ->claims()
            ->with('item')
            ->latest()
            ->paginate(10);

        return view('claims.index', compact('claims'));
    }

    public function create(Item $item)
    {
        $this->pastikanBisaKlaim($item);

        return view('claims.create', compact('item'));
    }

    public function store(Request $request, Item $item)
    {
        $data = $request->validate([
            'bukti_deskripsi' => 'required|string|min:20',
            'bukti_foto' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        DB::transaction(function () use ($request, $item, $data) {
            // Kunci baris barang agar dua klaim tidak masuk bersamaan
            $terkunci = Item::whereKey($item->id)->lockForUpdate()->firstOrFail();

            $this->pastikanBisaKlaim($terkunci);

            $path = $request->hasFile('bukti_foto')
                ? $request->file('bukti_foto')->store('claims', 'public')
                : null;

            Claim::create([
                'item_id' => $terkunci->id,
                'user_id' => $request->user()->id,
                'bukti_deskripsi' => $data['bukti_deskripsi'],
                'bukti_foto' => $path,
            ]);

            $terkunci->update(['status' => 'proses_klaim']);
        });

        return redirect()->route('claims.index')
            ->with('success', 'Klaim berhasil diajukan. Tunggu verifikasi dari petugas keamanan.');
    }

    private function pastikanBisaKlaim(Item $item): void
    {
        $user = auth()->user();

        abort_unless(
            $item->jenis_laporan === 'ditemukan' && $item->status === 'ditemukan',
            403,
            'Barang ini tidak dapat diklaim saat ini.'
        );

        abort_if(
            $item->user_id === $user->id,
            403,
            'Kamu tidak dapat mengklaim laporanmu sendiri.'
        );
    }
}