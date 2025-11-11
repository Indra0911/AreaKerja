<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun - AreaKerja</title>

    <!-- Font Awesome-->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('img/logo_aker.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="h-screen flex">

    <!-- Bagian Kiri (Form Register) -->
    <div class="w-1/2 flex flex-col justify-center items-center bg-white px-10">
        <h2 class="text-2xl font-bold text-orange-600 mb-6">Buat Akun</h2>

        <!-- Tab Pelamar / Perusahaan -->
        <div class="flex mb-3 space-x-2 rounded-full bg-gray-200">
            <!-- Tab Pelamar (Aktif) -->
            <a href="{{ route('publik.register.pelamar') }}">
                <button class="px-6 py-2 text-gray-600 hover:bg-gray-100 font-semibold rounded-full">
                    Pelamar
                </button>
            </a>

            <!-- Tab Perusahaan (Non Aktif) -->
            <a href="{{ route('publik.register.perusahaan') }}">
                <button class="px-6 py-2 bg-orange-500 text-white font-semibold rounded-full transition">
                    Perusahaan
                </button>
            </a>
        </div>

        <!-- Form Register -->
        <form action="{{ route('publik.register.perusahaan.submit') }}" method="POST" class="w-full max-w-sm">
            @csrf
            <div class="mb-4">
                <label for="username" class="block text-gray-700 text-sm mb-2">Nama Perusahaan</label>
                <input type="text" name="username" id="username" placeholder="Nama Perusahaan" required
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500
                    @error('username') border-red-500 @enderror"
                    value="{{ old('username') }}">
                @error('username')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="email" class="block text-gray-700 text-sm mb-2">E-mail</label>
                <input type="text" name="email" id="email" placeholder="E-mail" required
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500
                    @error('email') border-red-500 @enderror"
                    value="{{ old('email') }}">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="no_tlp" class="block text-gray-700 text-sm mb-2">No. Tlp</label>
                <input type="text" name="no_tlp" id="no_tlp" placeholder="No. Tlp" required
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500
                    @error('no_tlp') border-red-500 @enderror"
                    value="{{ old('no_tlp') }}">
                @error('no_tlp')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div> 
            <div class="mb-4">
                <label for="password" class="block text-gray-700 text-sm mb-2">Kata Sandi</label>
                <div class="relative">
                    <input type="password" name="password" id="password" placeholder="Kata Sandi" required
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500">
                    <span onclick="togglePassword()" class="absolute right-3 top-2.5 text-gray-400 cursor-pointer">
                        <i id="eyeIcon" class="fa-solid fa-eye-slash"></i>
                    </span>
                </div>
            </div>
            <div class="flex items-center mb-3">
                <input type="checkbox" id="terms" class="mr-2" required>
                <label for="terms" class="text-sm text-gray-600">
                    Saya menyetujui <a href="#" class="text-orange-500">Syarat dan Ketentuan</a>
                </label>
            </div>
            <!-- Tombol Daftar -->
            <button type="submit" id="btnDaftar"
                class="w-full bg-orange-500 text-white py-2 rounded-lg font-semibold hover:bg-orange-600 transition">
                DAFTAR
            </button>
        </form>
    </div>

    <!-- Bagian Kanan (Welcome Message) -->
    <div class="w-1/2 relative flex flex-col justify-center items-center text-white p-10 bg-cover bg-center"
        style="background-image: url('{{ asset('img/bg9.jpg') }}');">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="absolute top-6 left-6 text-xl font-bold z-10">
            <div class="flex items-center gap-2">
                <img src="{{ asset('img/logo_aker_putih.png') }}" alt="Logo" class="h-10 w-10">
                <span class="text-white font-semibold text-lg">areakerja.com</span>
            </div>
        </div>
        <div class="text-center max-w-md z-10">
            <h1 class="text-3xl font-bold mb-4">Hallo, Pekerja</h1>
            <p class="mb-6 text-gray-200">
                Untuk tetap terhubung dengan kami, silakan masuk dengan informasi pribadi Anda
            </p>
            <a href="{{ route('publik.login') }}"
                class="border border-orange px-6 py-2 rounded-full hover:bg-white hover:text-black transition inline-block text-center">
                MASUK
            </a>
        </div>
    </div>

    <!-- POPUP ERROR -->
    @if ($errors->any())
        <div id="errorPopup" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-red-100 rounded-xl p-8 w-full max-w-md shadow-lg text-center">
                <h2 class="text-xl font-bold text-red-700">Terjadi Kesalahan</h2>
                <ul class="mt-2 text-red-600 text-sm text-left">
                    @foreach ($errors->all() as $error)
                        <li class="mt-1">• {{ $error }}</li>
                    @endforeach
                </ul>
                <button onclick="closeErrorPopup()"
                    class="mt-6 bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-6 rounded-md transition">
                    Tutup
                </button>
            </div>
        </div>
    @endif
   

    @if (session('success'))
        <div id="successPopup" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-xl p-8 w-full max-w-md shadow-lg text-center">
                <h2 class="text-xl font-bold text-green-600 mb-2">Selamat!</h2>
                <p class="text-gray-700 mb-4">{{ session('success') }}</p>

                <!-- Icon -->
                <img src="{{ asset('icon/berhasil.png') }}" alt="Success" class="mx-auto w-24 mb-4">

                <!-- Tombol -->
                <a href="{{ route('publik.login') }}"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 px-6 rounded-full inline-block text-sm">
                    Masuk Sekarang
                </a>
                <button onclick="document.getElementById('successPopup').classList.add('hidden')"
                    class="ml-2 text-sm text-gray-500 hover:underline">Tutup</button>
            </div>
        </div>
        @endif

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById("password");
            const eyeIcon = document.getElementById("eyeIcon");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye");
            } else {
                passwordInput.type = "password";
                eyeIcon.classList.remove("fa-eye");
                eyeIcon.classList.add("fa-eye-slash");
            }
        }
    </script>

<script>
    function closeErrorPopup() {
        document.getElementById('errorPopup').style.display = 'none';
    }
</script>

    
</body>

</html>
