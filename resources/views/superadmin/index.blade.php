<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#003B73] leading-tight">
            {{ __('Manajemen Akun Admin') }}
        </h2>
    </x-slot>

    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded">{{ session('success') }}</div>
        @endif

        <!-- Form Tambah Admin -->
        <div class="bg-white p-6 shadow-sm sm:rounded-lg border border-gray-100">
            <h3 class="text-lg font-bold text-[#003B73] mb-4">Tambah Admin Baru</h3>
            <form action="{{ route('superadmin.store') }}" method="POST" class="flex gap-4">
                @csrf
                <input type="text" name="name" placeholder="Nama Lengkap" required class="border-gray-300 rounded-md shadow-sm w-1/3">
                <input type="email" name="email" placeholder="Email Admin" required class="border-gray-300 rounded-md shadow-sm w-1/3">
                <input type="password" name="password" placeholder="Password" required class="border-gray-300 rounded-md shadow-sm w-1/3">
                <button type="submit" class="bg-[#003B73] text-white px-4 py-2 rounded-md font-bold hover:bg-[#002850]">TAMBAH</button>
            </form>
        </div>

        <!-- Tabel Daftar Admin -->
        <div class="bg-white p-6 shadow-sm sm:rounded-lg border border-gray-100">
            <h3 class="text-lg font-bold text-[#003B73] mb-4">Daftar Admin Aktif</h3>
            <table class="min-w-full text-left text-sm whitespace-nowrap">
                <thead class="border-b-2 border-[#003B73] text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($admins as $admin)
                    <tr class="border-b">
                        <td class="px-4 py-3 font-bold">{{ $admin->name }}</td>
                        <td class="px-4 py-3">{{ $admin->email }}</td>
                        <td class="px-4 py-3">
                            <form action="{{ route('superadmin.destroy', $admin->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 font-bold hover:underline">Hapus Akses</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>