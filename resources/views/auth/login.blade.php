<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Logistik K3 Polman</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-[#002040] via-[#003B73] to-[#0066B2] min-h-screen flex items-center justify-center p-4">

    <!-- Card Container Utama -->
    <div class="bg-white/95 backdrop-blur-md p-8 md:p-10 rounded-3xl shadow-2xl w-full max-w-md border border-white/20">
        
        <!-- Header / Logo -->
        <div class="text-center mb-8">
            <div class="inline-block p-3 bg-blue-50 rounded-2xl mb-3">
                <span class="text-3xl font-black tracking-wider text-[#003B73]">POLMAN</span>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">Selamat Datang!</h2>
            <p class="text-sm text-gray-500 mt-1">Sistem Peminjaman Logistik & Alat K3</p>
        </div>

        <!-- Form Login -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Input Email -->
            <div>
                <label for="email" class="block font-semibold text-[#003B73] text-sm mb-1.5">Email Mahasiswa / Admin</label>
                <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                       placeholder="masukkan.email@polman.ac.id"
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:border-[#003B73] focus:bg-white focus:ring-2 focus:ring-blue-100 outline-none transition duration-200">
                <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-red-500 text-xs font-semibold" />
            </div>

            <!-- Input Password -->
            <div>
                <label for="password" class="block font-semibold text-[#003B73] text-sm mb-1.5">Password</label>
                <input id="password" type="password" name="password" required 
                       placeholder="••••••••"
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:border-[#003B73] focus:bg-white focus:ring-2 focus:ring-blue-100 outline-none transition duration-200">
                <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-red-500 text-xs font-semibold" />
            </div>

            <!-- Tombol Submit -->
            <button type="submit" 
                    class="w-full bg-[#003B73] hover:bg-[#002850] text-white font-bold py-3.5 px-4 rounded-xl shadow-lg shadow-blue-900/30 transition duration-300 transform active:scale-[0.98]">
                MASUK KE SISTEM
            </button>
        </form>

        <!-- Footer Card -->
        <div class="mt-8 pt-6 border-t border-gray-100 text-center">
            <p class="text-sm text-gray-600">
                Belum memiliki akun? 
                <a href="{{ route('register') }}" class="text-[#003B73] font-bold hover:underline">Daftar Akun Baru</a>
            </p>
        </div>
    </div>

</body>
</html>