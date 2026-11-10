<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'q' => 'nullable|string|max:100',
            'jenis' => 'nullable|in:hilang,ditemukan',
            'category_id' => 'nullable|integer',
            'status' => 'nullable|in:hilang,ditemukan,proses_klaim,dikembalikan',
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date',
        ]);

        $query = Item::with('category')->latest();

        if ($request->filled('q')) {
            $kata = $request->q;
            $query->where(function ($w) use ($kata) {
                $w->where('nama_barang', 'like', "%{$kata}%")
                  ->orWhere('deskripsi', 'like', "%{$kata}%")
                  ->orWhere('lokasi', 'like', "%{$kata}%");
            });
        }

        if ($request->filled('jenis')) {
            $query->where('jenis_laporan', $request->jenis);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_kejadian', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_kejadian', '<=', $request->sampai);
        }

        return view('catalog.index', [
            'items' => $query->paginate(9)->withQueryString(),
            'categories' => Category::orderBy('nama_kategori')->get(),
        ]);
    }

    public function show(Item $item)
    {
        $item->load(['category', 'user']);

        return view('catalog.show', compact('item'));
    }
}