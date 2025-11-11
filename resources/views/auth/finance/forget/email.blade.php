<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Finance - AreaKerja</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('img/logo_aker.png') }}">

</head>
<body >
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-orange-600 to-yellow-400">

    <div class="grid grid-cols-1 md:grid-cols-2 w-full max-w-6xl rounded-2xl overflow-hidden">
        
        {{-- Bagian Kiri --}}
        <div class="text-white flex flex-col justify-between p-8 h-full">
            <!-- Logo -->
            <div class="flex items-center gap-2 px-4 pt-2">
                <img src="{{ asset('img/logo_aker_putih.png') }}" alt="Logo AreaKerja" class="w-12 h-12">
                <span class="text-xl font-semibold">areakerja.com</span>
            </div>
        
            <!-- Konten -->
            <div class="flex flex-col items-center text-center mt-12">
                <h2 class="text-4xl font-bold mb-4">Lupa Kata Sandi?</h2>
                <p class="text-xl mb-8">Masukkan email Anda untuk reset password</p>
                <img src="{{ asset('finance/login.png') }}" alt="Ilustrasi Forgot Password" class="w-80 md:w-[28rem]">
            </div>
        </div>
        

        {{-- Bagian Kanan --}}
        <div class="flex items-center justify-center p-6">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-8">
                <h3 class="text-2xl font-bold text-orange-600 mb-6 text-center">Reset Password</h3>

                {{-- Form forgot password --}}
                {{-- <form action="{{ route('finance.account.forgot.email.send') }}" method="POST" class="space-y-4"> --}}
                    @csrf
                    <div>
                        <label class="block text-sm font-medium">Alamat Email</label>
                        <input type="email" name="email" required placeholder="contoh@email.com"
                               class="w-full border rounded-lg p-2 mt-1 focus:ring-2 focus:ring-orange-400 mb-3">
                    </div>

                    {{-- Tombol kirim langsung ke halaman verifikasi --}}
                    <a href="{{ route('finance.forget.verifikasi') }}"
                    class="block w-full text-center bg-orange-500 text-white font-semibold py-2 rounded-full hover:bg-orange-600 transition">
                    Kirim Link Reset
                    </a>

                </form>

                <p class="text-center text-sm mt-4 text-gray-600">
                    Kembali ke 
                    <a href="{{ route('finance.login') }}" class="text-orange-500 font-medium hover:underline">Login</a>
                </p>
            </div>
        </div>
    </div>
</div>

</body>
</html>
