<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::all();
        return view('admin.items.index', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:items',
            'nama_barang' => 'required',
            'kategori' => 'required',
            'stok' => 'required|numeric',
            'foto_barang' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_barang')) {
            $fotoPath = $request->file('foto_barang')->store('katalog_barang', 'public');
        }

        Item::create([
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'kategori' => $request->kategori,
            'stok' => $request->stok,
            'foto_barang' => $fotoPath,
        ]);

        return redirect()->back()->with('success', 'Barang berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $item = Item::findOrFail($id);
        if ($item->foto_barang) {
            Storage::disk('public')->delete($item->foto_barang); // Hapus foto dari server
        }
        $item->delete();
        return redirect()->back()->with('success', 'Barang berhasil dihapus!');
    }

    // ADMIN: Proses Edit Barang
    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        $request->validate([
            'kode_barang' => 'required|unique:items,kode_barang,' . $id,
            'nama_barang' => 'required',
            'kategori' => 'required',
            'stok' => 'required|numeric'
        ]);

        $item->update([
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'kategori' => $request->kategori,
            'stok' => $request->stok,
        ]);

        return redirect()->back()->with('success', 'Data barang berhasil diperbarui!');
    }
}
