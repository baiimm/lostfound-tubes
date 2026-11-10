<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index()
    {
        $items = auth()->user()
            ->items()
            ->with('category')
            ->withCount('claims')
            ->latest()
            ->paginate(10);

        return view('items.index', compact('items'));
    }

    public function create(string $jenis)
    {
        $this->pastikanBolehMelapor($jenis);

        return view('items.create', [
            'jenis' => $jenis,
            'categories' => Category::orderBy('nama_kategori')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis_laporan' => 'required|in:hilang,ditemukan',
            'category_id' => 'required|exists:categories,id',
            'nama_barang' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string|max:150',
            'tanggal_kejadian' => 'required|date|before_or_equal:today',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $this->pastikanBolehMelapor($data['jenis_laporan']);

        $data['foto'] = $request->hasFile('foto')
            ? $request->file('foto')->store('items', 'public')
            : null;

        $data['user_id'] = $request->user()->id;
        $data['status'] = $data['jenis_laporan'];

        Item::create($data);

        return redirect()->route('items.index')->with('success', 'Laporan berhasil disimpan.');
    }

    public function edit(Item $item)
    {
        $this->pastikanBolehUbah($item);

        return view('items.edit', [
            'item' => $item,
            'categories' => Category::orderBy('nama_kategori')->get(),
        ]);
    }

    public function update(Request $request, Item $item)
    {
        $this->pastikanBolehUbah($item);

        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nama_barang' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string|max:150',
            'tanggal_kejadian' => 'required|date|before_or_equal:today',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('foto')) {
            $this->hapusFile($item->foto);
            $data['foto'] = $request->file('foto')->store('items', 'public');
        } elseif ($request->boolean('hapus_foto')) {
            $this->hapusFile($item->foto);
            $data['foto'] = null;
        }

        $item->update($data);

        return redirect()->route('items.index')->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        $user = auth()->user();
        $moderasi = $user->role === 'admin';

        if (! $moderasi) {
            $this->pastikanBolehUbah($item);

            abort_if(
                $item->claims()->exists(),
                403,
                'Laporan ini sudah memiliki riwayat klaim sehingga tidak dapat dihapus.'
            );
        }

        // Hapus file foto laporan dan foto bukti klaim dari penyimpanan
        $item->load('claims');
        foreach ($item->claims as $klaim) {
            $this->hapusFile($klaim->bukti_foto);
        }
        $this->hapusFile($item->foto);

        $item->delete();

        return redirect()
            ->route($moderasi ? 'catalog.index' : 'items.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }

    private function pastikanBolehMelapor(string $jenis): void
    {
        if ($jenis === 'hilang' && auth()->user()->role !== 'mahasiswa') {
            abort(403, 'Hanya mahasiswa yang dapat melaporkan barang hilang.');
        }
    }

    private function pastikanBolehUbah(Item $item): void
    {
        abort_unless(
            $item->user_id === auth()->id(),
            403,
            'Kamu hanya dapat mengubah laporanmu sendiri.'
        );

        abort_unless(
            $item->status === $item->jenis_laporan,
            403,
            'Laporan yang sedang atau sudah diproses klaim tidak dapat diubah.'
        );
    }

    private function hapusFile(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}