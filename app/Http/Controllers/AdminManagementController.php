<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminManagementController extends Controller
{
    // Menampilkan daftar Admin
    public function index()
    {
        // Ambil semua user yang memiliki role 'admin'
        $admins = User::role('admin')->get();
        return view('superadmin.index', compact('admins'));
    }

    // Menyimpan Admin Baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $admin = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Berikan hak akses 'admin'
        $admin->assignRole('admin');

        return redirect()->back()->with('success', 'Akun Admin berhasil ditambahkan!');
    }

    // Menghapus Admin
    public function destroy($id)
    {
        $admin = User::findOrFail($id);
        $admin->delete();
        return redirect()->back()->with('success', 'Akun Admin berhasil dihapus!');
    }
}
