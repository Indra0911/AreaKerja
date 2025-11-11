<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Super Admin - AreaKerja</title>

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('img/logo_aker.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="h-screen flex">

    <!-- Bagian Kiri (Form Register) -->
    <div class="w-1/2 flex flex-col justify-center items-center bg-white px-10">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Daftar</h2>

        <p class="text-gray-500 mb-6 text-sm">gunakan email Anda untuk membuat akun</p>

        <!-- Form Register -->
        <form action="#" method="POST" class="w-full max-w-sm">
            @csrf
            <div class="mb-4">
                <label class="text-sm text-gray-700">Nama Lengkap</label>
                <input type="text" name="username" placeholder="Nama Lengkap"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500" required autofocus>
            </div>
            <div class="mb-4">
                <label class="text-sm text-gray-700">Email</label>
                <input type="email" name="email" placeholder="Email"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500" required>
            </div>
            <div class="mb-4">
                <label class="text-sm text-gray-700">No. Tlp</label>
                <input type="no_tlp" name="no_tlp" placeholder="No. Tlp"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500" required>
            </div>
            <div class="mb-4 relative">
                <label class="text-sm text-gray-700">Kata Sandi</label>
                <div class="relative">
                    <input type="password" name="password" id="password" placeholder="Kata Sandi"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 pr-10" required>
                    
                    <!-- Icon mata -->
                    <span onclick="togglePassword()" class="absolute right-3 top-2.5 text-gray-400 cursor-pointer">
                        <i id="eyeIcon" class="fa-solid fa-eye-slash"></i>
                    </span>
                </div>
            </div>

            <!-- Checkbox -->
            <div class="flex items-start mb-4 text-sm">
                <input type="checkbox" id="terms" name="terms" class="mr-2 mt-1 w-4 h-4 border-gray-300 rounded"
                    required>
                <label for="terms" class="text-gray-600">
                    Saya menyetujui
                    <button type="button" onclick="openModal()" class="text-orange-600 underline hover:text-gray-600">
                        Syarat & Ketentuan
                    </button>
                    yang berlaku
                </label>
            </div>

            <!-- Tombol Daftar -->
            <button type="submit" id="btnDaftar"
                class="w-full bg-orange-500 text-white py-2 rounded-lg font-semibold hover:bg-orange-600 transition">
                DAFTAR
            </button>



        </form>
    </div>

    <!-- Bagian Kanan (Background + Konten) -->
    <div class="w-1/2 relative flex flex-col justify-center items-center text-white p-10 bg-cover bg-center"
        style="background-image: url('{{ asset('img/bg9.jpg') }}');">

        <!-- Overlay gelap -->
        <div class="absolute inset-0 bg-black/50"></div>

        <!-- Logo -->
        <div class="absolute top-6 left-6 flex items-center gap-2 z-10">
            <img src="{{ asset('img/logo_aker_putih.png') }}" alt="Logo" class="h-10">
            <span class="text-white font-semibold text-lg">areakerja.com</span>
        </div>

        <!-- Konten -->
        <div class="text-center max-w-md z-10">
            <h1 class="text-3xl font-bold mb-4">Super Admin Area Kerja</h1>
            <p class="mb-6 text-gray-200">
                untuk tetap terhubung dengan kami, silakan daftar menggunakan informasi pribadi Anda
            </p>
            <a href="{{ route('superadmin.login') }}"
                class="border border-white px-6 py-2 rounded-full hover:bg-white hover:text-black transition inline-block text-center">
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
                <a href="{{ route('superadmin.login') }}"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 px-6 rounded-full inline-block text-sm">
                    Masuk Sekarang
                </a>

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
