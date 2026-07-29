<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#003B73] leading-tight">
            {{ __('Manajemen Inventaris Barang K3') }}
        </h2>
    </x-slot>

    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded">{{ session('success') }}</div>
        @endif

        <!-- Form Tambah Barang -->
        <div class="bg-white p-6 shadow-sm sm:rounded-lg border border-gray-100">
            <h3 class="text-lg font-bold text-[#003B73] mb-4">Tambah Barang Baru</h3>
            <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-2 gap-4">
                @csrf
                <input type="text" name="kode_barang" placeholder="Kode Barang (Contoh: K3-001)" required class="border-gray-300 rounded-md">
                <input type="text" name="nama_barang" placeholder="Nama Barang" required class="border-gray-300 rounded-md">
                <input type="text" name="kategori" placeholder="Kategori (Contoh: P3K, Helm)" required class="border-gray-300 rounded-md">
                <input type="number" name="stok" placeholder="Jumlah Stok Awal" required class="border-gray-300 rounded-md">
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Upload Foto Barang</label>
                    <input type="file" name="foto_barang" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-blue-50 file:text-[#003B73]">
                </div>
                <button type="submit" class="col-span-2 bg-[#003B73] text-white px-4 py-2 rounded-md font-bold hover:bg-[#002850]">SIMPAN BARANG</button>
            </form>
        </div>

        <!-- Tabel Daftar Barang -->
        <div class="bg-white p-6 shadow-sm sm:rounded-lg border border-gray-100">
            <h3 class="text-lg font-bold text-[#003B73] mb-4">Katalog Inventaris</h3>
            <table class="min-w-full text-left text-sm whitespace-nowrap">
                <thead class="border-b-2 border-[#003B73] text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Nama Barang</th>
                        <th class="px-4 py-3">Stok</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                    <!-- Baris Data Utama -->
                    <tr class="border-b" x-data="{ editMode: false }">
                        <td class="px-4 py-3 font-bold">{{ $item->kode_barang }}</td>
                        <td class="px-4 py-3">{{ $item->nama_barang }}</td>
                        <td class="px-4 py-3 font-bold text-green-600">{{ $item->stok }}</td>
                        <td class="px-4 py-3 flex gap-2">
                            <button @click="editMode = !editMode" class="text-blue-600 font-bold hover:underline">Edit</button>
                            <form action="{{ route('items.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus barang ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 font-bold hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <!-- Baris Form Edit (Hanya Muncul saat Klik Edit) -->
                    <tr x-show="editMode" style="display: none;" class="bg-gray-50 border-b">
                        <td colspan="4" class="p-4">
                            <form action="{{ route('items.update', $item->id) }}" method="POST" class="flex gap-4 items-center">
                                @csrf @method('PUT')
                                <input type="text" name="kode_barang" value="{{ $item->kode_barang }}" required class="border-gray-300 rounded text-sm w-1/4">
                                <input type="text" name="nama_barang" value="{{ $item->nama_barang }}" required class="border-gray-300 rounded text-sm w-1/4">
                                <input type="text" name="kategori" value="{{ $item->kategori }}" required class="border-gray-300 rounded text-sm w-1/4">
                                <input type="number" name="stok" value="{{ $item->stok }}" required class="border-gray-300 rounded text-sm w-20">
                                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm font-bold shadow">UPDATE</button>
                                <button type="button" @click="editMode = false" class="text-gray-500 text-sm hover:underline">Batal</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>