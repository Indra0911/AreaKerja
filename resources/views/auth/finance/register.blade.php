<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Finance - AreaKerja</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('img/logo_aker.png') }}">
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-orange-600 to-yellow-400 py-16">

    <div class="grid grid-cols-1 md:grid-cols-2 w-full max-w-6xl rounded-2xl overflow-hidden">

        <!-- Bagian Kiri (Form Register) -->
        <div class="flex items-center justify-center p-6">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-8">
                <h3 class="text-2xl font-bold text-orange-600 mb-6 text-center">Daftar</h3>

                <!-- Form Register -->
                <form action="{{ route('finance.register.submit') }}" method="POST" class="space-y-3 text-sm">
                    @csrf

                    <div class="mb-4">
                        <label for="username">Nama Pengguna</label>
                        <input type="text" name="username" placeholder="Nama Pengguna"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-gray-600 @error('username') border-red-500 @enderror"
                            value="{{ old('username') }}" required>
                        @error('username')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="email">E-mail</label>
                        <input type="email" name="email" placeholder="E-mail"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-gray-600 @error('email') border-red-500 @enderror"
                            value="{{ old('email') }}" required>
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="no_tlp">No. Tlp</label>
                        <input type="text" name="no_tlp" placeholder="No. Tlp"
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-gray-600 @error('no_tlp') border-red-500 @enderror"
                            value="{{ old('no_tlp') }}" required>
                        @error('no_tlp')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4 relative">
                        <label for="password">kata Sandi</label>
                        <div class="relative">
                            <input type="password" name="password" id="password" value="{{ old('password') }}"
                                placeholder="Kata Sandi"
                                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-gray-600 pr-10"
                                required>
                            <span onclick="togglePassword()"
                                class="absolute right-3 top-2.5 text-gray-400 cursor-pointer">
                                <i id="eyeIcon" class="fa-solid fa-eye-slash"></i>
                            </span>
                        </div>
                    </div>

                    <!-- Checkbox -->
                    <div class="flex items-start mb-4 text-sm">
                        <input type="checkbox" id="terms" name="terms"
                            class="mr-2 mt-1 w-4 h-4 border-gray-300 rounded" required>
                        <label for="terms" class="text-gray-600">
                            Saya menyetujui
                            <button type="button" onclick="openModal()"
                                class="text-orange-600 underline hover:text-gray-600">
                                Syarat & Ketentuan
                            </button>
                            yang berlaku
                        </label>
                    </div>

                    <button type="submit"
                        class="w-full bg-orange-500 text-white font-semibold py-2 rounded-full hover:bg-orange-600 transition mt-2">
                        DAFTAR
                    </button>
                </form>

                <p class="text-center text-sm mt-4 text-gray-600">
                    Sudah punya akun?
                    <a href="{{ route('finance.login') }}" class="text-orange-500 font-medium hover:underline">Masuk</a>
                </p>
            </div>
        </div>

        <!-- Bagian Kanan -->
        <div class="text-white flex flex-col justify-between p-8 h-full">
            <div class="flex items-center gap-2 px-4 pt-2">
                <img src="{{ asset('img/logo_aker_putih.png') }}" alt="Logo AreaKerja" class="w-12 h-12">
                <span class="text-xl font-semibold">areakerja.com</span>
            </div>

            <div class="flex flex-col items-center text-center mt-12">
                <h2 class="text-4xl font-bold mb-2">Daftarkan Akun Financemu</h2>
                <p class="text-xl mb-6">Supaya Tetap Terhubung Dengan Kami</p>
                <img src="{{ asset('finance/login.png') }}" alt="AreaKerja Logo" class="w-72 md:w-96">
            </div>
        </div>
    </div>

    <!-- Popup Success -->
    @if (session('success'))
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
            <div class="bg-white rounded-2xl shadow-lg p-8 max-w-sm text-center relative">
                <button onclick="this.parentElement.parentElement.remove()"
                    class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
                <h2 class="text-lg font-semibold text-gray-800 mb-2">Selamat! Akun anda berhasil dibuat.</h2>
                <p class="text-sm text-gray-600 mb-6">Sekarang anda hanya perlu login untuk mulai terhubung.</p>
                <img src="{{ asset('icon/berhasil.png') }}" alt="Ilustrasi" class="w-24 mx-auto mb-6">
                <a href="{{ route('finance.login') }}"
                    class="px-6 py-2 bg-orange-500 text-white rounded-full font-medium hover:bg-orange-600 transition">
                    Masuk
                </a>
            </div>
        </div>
    @endif

    <!-- Popup Error -->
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

    <script>
        function closeErrorPopup() {
            const popup = document.getElementById('errorPopup');
            if (popup) popup.remove();
        }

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

    <!-- Modal Syarat & Ketentuan -->
    <div id="termsModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-2xl max-h-[90vh] flex flex-col">
            <!-- Header -->
            <div class="flex justify-between items-center p-4 border-b">
                <h2 class="text-lg font-semibold">Syarat & Ketentuan</h2>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                    ✕
                </button>
            </div>

            <!-- Body (scrollable) -->
            <div class="p-4 overflow-y-auto text-sm text-gray-700 leading-relaxed">
                <h3 class="font-semibold mb-2">Syarat & Ketentuan Penggunaan</h3>
                <p class="mb-3">
                    Dengan menggunakan layanan ini, Anda menyatakan setuju dengan semua ketentuan yang berlaku.
                    Ketentuan ini mengatur hak dan kewajiban antara penyedia layanan dan pengguna.
                </p>
                <ul class="list-disc list-inside space-y-1 mb-4">
                    <li>Pengguna wajib memberikan informasi yang benar dan valid.</li>
                    <li>Penyedia layanan berhak mengubah ketentuan sewaktu-waktu.</li>
                    <li>Setiap pelanggaran dapat berakibat penghentian layanan.</li>
                </ul>

                <h3 class="font-semibold mb-2">Ketentuan Umum Pengguna</h3>
                <p class="mb-3">
                    Pengguna diharapkan mematuhi seluruh peraturan, termasuk kebijakan mengenai keamanan,
                    privasi, serta hak kekayaan intelektual.
                </p>

                <h4 class="font-medium mb-1">a. Registrasi</h4>
                <p class="mb-3">
                    Untuk menggunakan layanan, pengguna harus mendaftar terlebih dahulu dengan data yang valid.
                </p>

                <h4 class="font-medium mb-1">b. Kekayaan Intelektual</h4>
                <p class="mb-3">
                    Seluruh konten, logo, dan materi pada layanan ini dilindungi undang-undang hak cipta.
                </p>
            </div>


        </div>
    </div>

    <!-- Script Modal -->
    <script>
        function openModal() {
            const modal = document.getElementById('termsModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            const modal = document.getElementById('termsModal');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }
    </script>

</body>

</html>
