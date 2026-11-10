<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClaimReviewController extends Controller
{
    public function index()
    {
        $claims = Claim::with(['item', 'user'])
            ->orderByRaw("FIELD(status_klaim, 'menunggu', 'disetujui', 'ditolak')")
            ->latest()
            ->paginate(10);

        return view('review.index', compact('claims'));
    }

    public function show(Claim $claim)
    {
        $claim->load(['item.category', 'item.user', 'user', 'petugas']);

        return view('review.show', compact('claim'));
    }

    public function decide(Request $request, Claim $claim)
    {
        $data = $request->validate([
            'keputusan' => 'required|in:setuju,tolak',
            'catatan_petugas' => 'required_if:keputusan,tolak|nullable|string|max:500',
        ], [
            'catatan_petugas.required_if' => 'Catatan alasan wajib diisi saat menolak klaim.',
        ]);

        DB::transaction(function () use ($request, $claim, $data) {
            $terkunci = Claim::whereKey($claim->id)->lockForUpdate()->firstOrFail();

            abort_unless($terkunci->status_klaim === 'menunggu', 409, 'Klaim ini sudah diproses.');

            $setuju = $data['keputusan'] === 'setuju';

            $terkunci->update([
                'status_klaim' => $setuju ? 'disetujui' : 'ditolak',
                'catatan_petugas' => $data['catatan_petugas'] ?? null,
                'petugas_id' => $request->user()->id,
                'verified_at' => now(),
            ]);

            Item::whereKey($terkunci->item_id)->update([
                'status' => $setuju ? 'dikembalikan' : 'ditemukan',
            ]);
        });

        $pesan = $data['keputusan'] === 'setuju'
            ? 'Klaim disetujui. Barang ditandai sudah dikembalikan.'
            : 'Klaim ditolak. Barang kembali tersedia untuk diklaim.';

        return redirect()->route('review.index')->with('success', $pesan);
    }
}