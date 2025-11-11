<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - Area Kerja</title>
    <link rel="icon" href="{{ asset('img/logo_aker.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">

    <div class="min-h-screen flex">
        <!-- Left Side (hanya untuk layar besar) -->
        <div class="hidden lg:flex w-1/2 bg-gray-900 text-white relative">
            <img src="{{ asset('img/bg_dafdat.jpg') }}" class="absolute inset-0 w-full h-full object-cover opacity-70">
            <div class="relative z-10 flex flex-col justify-center items-center w-full text-center p-10">
                <h1 class="text-3xl font-bold mb-4">Hallo, Pekerja</h1>
                <p class="text-lg mb-6">Untuk tetap terhubung dengan kami, silakan masuk dengan informasi pribadi Anda</p>
                <a href="{{ route('publik.login') }}" 
                   class="bg-white text-gray-900 px-6 py-2 rounded font-semibold hover:bg-gray-200 transition">
                   MASUK
                </a>
            </div>
        </div>

        <!-- Right Side -->
        <div class="flex flex-col justify-center w-full lg:w-1/2 bg-white p-10">
            <div class="max-w-md w-full mx-auto">
                <h2 class="text-2xl font-bold text-center text-orange-500 mb-2">Verifikasi Akun</h2>
                <p class="text-center text-gray-600 mb-6">Kata sandi Anda akan diatur ulang melalui email</p>
                
                @if(session('status'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-center">
                        {{ session('status') }}
                    </div>
                @endif

                <form action="{{ route('forgot.password.form') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">E-mail</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" 
                               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none transition duration-150" 
                               placeholder="Masukkan email Anda" required>
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <button type="submit" 
                                class="w-full bg-orange-400 text-white py-2 rounded font-semibold hover:bg-orange-600 focus:ring-2 focus:ring-orange-400 transition duration-150">
                            Lanjutkan
                        </button>
                    </div>
                </form>

                <div class="mt-6 text-center">
                    <a href="{{ route('publik.login') }}" class="text-orange-500 hover:underline">Kembali</a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
