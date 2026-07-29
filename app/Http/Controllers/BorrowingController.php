<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowingController extends Controller
{
    // USER: Ajukan Peminjaman
    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'tanggal_pinjam' => 'required|date',
            'foto_bukti' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Cek apakah stok masih ada (mencegah bentrok jika ada 2 user pinjam bersamaan)
        $item = Item::findOrFail($request->item_id);
        if ($item->stok < 1) {
            return redirect()->back()->with('error', 'Maaf, stok barang ini sudah habis.');
        }

        $fotoPath = $request->file('foto_bukti')->store('bukti_pinjam', 'public');

        Borrowing::create([
            'user_id' => Auth::id(),
            'item_id' => $request->item_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'foto_bukti' => $fotoPath,
            'status' => 'pending' // Status awal selalu pending
        ]);

        return redirect()->back()->with('success', 'Pengajuan berhasil dikirim! Menunggu persetujuan admin.');
    }

    // ADMIN: Validasi Setujui / Tolak
    public function updateStatus(Request $request, $id)
    {
        $borrowing = Borrowing::findOrFail($id);

        // Jika disetujui, kurangi stok barang
        if ($request->status == 'approved' && $borrowing->status == 'pending') {
            $item = Item::findOrFail($borrowing->item_id);
            if ($item->stok > 0) {
                $item->decrement('stok'); // Kurangi 1
            } else {
                return redirect()->back()->with('error', 'Gagal menyetujui, stok barang kosong.');
            }
        }

        $borrowing->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status peminjaman berhasil diperbarui!');
    }
}
