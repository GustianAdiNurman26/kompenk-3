<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#003B73] leading-tight">
            {{ __('Katalog Peminjaman Alat K3') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($items as $item)
                    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100 flex flex-col">
                        <!-- Jika ada foto barang -->
                        @if($item->foto_barang)
                            <img src="{{ asset('storage/' . $item->foto_barang) }}" alt="{{ $item->nama_barang }}" class="w-full h-48 object-cover">
                        @endif
                        
                        <div class="p-6 flex-1">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $item->nama_barang }}</h3>
                            <p class="text-sm text-gray-500 mb-4">Kategori: {{ $item->kategori }} | Sisa Stok: <span class="font-bold text-green-600">{{ $item->stok }}</span></p>
                            
                            <form action="{{ route('pinjam.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="item_id" value="{{ $item->id }}">
                                
                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700">Tanggal Pinjam</label>
                                    <input type="date" name="tanggal_pinjam" required class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-[#003B73]">
                                </div>

                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700">Upload Bukti</label>
                                    <input type="file" name="foto_bukti" accept="image/*" required class="mt-1 w-full text-sm file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-blue-50 file:text-[#003B73]">
                                </div>

                                <button type="submit" class="w-full bg-[#003B73] text-white font-bold py-2 px-4 rounded hover:bg-[#002850]">AJUKAN PINJAMAN</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-10 text-gray-500">
                        Belum ada barang yang tersedia atau stok sedang kosong.
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>