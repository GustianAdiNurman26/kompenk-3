<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Logistik K3 Polman</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-[#002040] via-[#003B73] to-[#0066B2] min-h-screen flex items-center justify-center p-4">

    <div class="bg-white/95 backdrop-blur-md p-8 md:p-10 rounded-3xl shadow-2xl w-full max-w-md border border-white/20">
        
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-[#003B73]">Buat Akun Baru</h2>
            <p class="text-sm text-gray-500 mt-1">Registrasi Khusus Mahasiswa Polman</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- Nama -->
            <div>
                <label for="name" class="block font-semibold text-[#003B73] text-sm mb-1">Nama Lengkap</label>
                <input id="name" type="text" name="name" :value="old('name')" required autofocus 
                       placeholder="Masukkan Nama Lengkap"
                       class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:border-[#003B73] focus:bg-white focus:ring-2 focus:ring-blue-100 outline-none">
                <x-input-error :messages="$errors->get('name')" class="mt-1 text-red-500 text-xs" />
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block font-semibold text-[#003B73] text-sm mb-1">Email</label>
                <input id="email" type="email" name="email" :value="old('email')" required 
                       placeholder="email@polman.ac.id"
                       class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:border-[#003B73] focus:bg-white focus:ring-2 focus:ring-blue-100 outline-none">
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-500 text-xs" />
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block font-semibold text-[#003B73] text-sm mb-1">Password</label>
                <input id="password" type="password" name="password" required 
                       placeholder="••••••••"
                       class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:border-[#003B73] focus:bg-white focus:ring-2 focus:ring-blue-100 outline-none">
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-500 text-xs" />
            </div>

            <!-- Konfirmasi Password -->
            <div>
                <label for="password_confirmation" class="block font-semibold text-[#003B73] text-sm mb-1">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required 
                       placeholder="••••••••"
                       class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:border-[#003B73] focus:bg-white focus:ring-2 focus:ring-blue-100 outline-none">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-red-500 text-xs" />
            </div>

            <button type="submit" 
                    class="w-full bg-[#003B73] hover:bg-[#002850] text-white font-bold py-3 px-4 rounded-xl shadow-lg transition duration-300 mt-2">
                DAFTAR SEKARANG
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-gray-100 text-center">
            <p class="text-sm text-gray-600">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-[#003B73] font-bold hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>

</body>
</html>