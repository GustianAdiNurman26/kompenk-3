<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-[#003B73] leading-tight">
                {{ __('Dashboard Admin K3') }}
            </h2>
            
            <!-- Tombol Mengarahkan ke Halaman CRUD Barang -->
            <a href="{{ route('items.index') }}" class="bg-[#003B73] text-white px-4 py-2 rounded-lg font-bold hover:bg-[#002850] shadow transition duration-200 flex items-center gap-2 text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                Tambah & Kelola Barang
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Notifikasi -->
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Tabel Validasi Peminjaman -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold text-[#003B73] mb-4">Daftar Pengajuan Peminjaman</h3>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-sm whitespace-nowrap">
                            <thead class="uppercase tracking-wider border-b-2 border-[#003B73] text-gray-600">
                                <tr>
                                    <th class="px-4 py-3">Nama Mahasiswa</th>
                                    <th class="px-4 py-3">Barang</th>
                                    <th class="px-4 py-3">Tanggal Pinjam</th>
                                    <th class="px-4 py-3">Foto Bukti</th>
                                    <th class="px-4 py-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($borrowings as $pinjam)
                                <tr class="border-b">
                                    <td class="px-4 py-4 font-medium">{{ $pinjam->user->name }}</td>
                                    <td class="px-4 py-4">{{ $pinjam->item->nama_barang }}</td>
                                    <td class="px-4 py-4">{{ $pinjam->tanggal_pinjam }}</td>
                                    <td class="px-4 py-4">
                                        <a href="{{ asset('storage/' . $pinjam->foto_bukti) }}" target="_blank" class="text-blue-600 underline text-sm hover:text-blue-800">Lihat Bukti</a>
                                    </td>
                                    <td class="px-4 py-4 flex gap-2">
                                        @if($pinjam->status == 'pending')
                                            <!-- Tombol Approve -->
                                            <form action="{{ route('pinjam.status', $pinjam->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="approved">
                                                <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded text-xs font-bold hover:bg-green-700 shadow">SETUJUI</button>
                                            </form>
                                            <!-- Tombol Reject -->
                                            <form action="{{ route('pinjam.status', $pinjam->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-xs font-bold hover:bg-red-700 shadow">TOLAK</button>
                                            </form>
                                        @else
                                            <!-- Badge Status -->
                                            <span class="px-3 py-1 rounded text-xs font-bold text-white shadow-sm
                                                {{ $pinjam->status == 'approved' ? 'bg-green-500' : 'bg-red-500' }}">
                                                {{ strtoupper($pinjam->status) }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada pengajuan peminjaman saat ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>