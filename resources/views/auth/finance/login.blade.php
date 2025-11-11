<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Finance - AreaKerja</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('img/logo_aker.png') }}">
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-orange-600 to-yellow-400">

    <div class="grid grid-cols-1 md:grid-cols-2 w-full max-w-6xl rounded-2xl overflow-hidden">

        <!-- Bagian Kiri -->
        <div class="text-white flex flex-col justify-between p-8 h-full">
            <div class="flex items-center gap-2 px-4 pt-2">
                <img src="{{ asset('img/logo_aker_putih.png') }}" alt="Logo AreaKerja" class="w-12 h-12">
                <span class="text-xl font-semibold">areakerja.com</span>
            </div>

            <div class="flex flex-col items-center text-center mt-12">
                <h2 class="text-4xl font-bold mb-2">Selamat Datang Kembali!</h2>
                <p class="text-xl mb-6">Finance Area Kerja</p>
                <img src="{{ asset('finance/login.png') }}" alt="AreaKerja Logo" class="w-80 md:w-96">
            </div>
        </div>

        <!-- Bagian Kanan (Form Login) -->
        <div class="flex items-center justify-center p-6">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-8">
                <h3 class="text-2xl font-bold text-orange-600 mb-6 text-center">Masuk</h3>

                <p class="text-center text-gray-500 text-sm mb-6">Gunakan email atau username Anda untuk masuk</p>

                <!-- Form Login -->
                <form action="{{ route('finance.login.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium">Nama Pengguna</label>
                        <input type="text" name="username" value="{{ old('username') }}" required
                            class="w-full border rounded-lg p-2 mt-1 focus:ring-2 focus:ring-orange-400">
                        @error('username')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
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
                            @error('password')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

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

                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center gap-2 mt-3 mb-2">
                            <input type="checkbox" name="remember" class="rounded">
                            Ingat saya
                        </label>
                        <a href="#" class="text-orange-500 hover:underline">
                            Lupa kata sandi?
                        </a>
                    </div>

                    <button type="submit"
                        class="w-full bg-orange-500 text-white font-semibold py-2 rounded-full hover:bg-orange-600 transition">
                        MASUK
                    </button>
                </form>

                <p class="text-center text-sm mt-4 text-gray-600">
                    Tidak punya akun?
                    <a href="{{ route('finance.register') }}"
                        class="text-orange-500 font-medium hover:underline">Daftar</a>
                </p>
            </div>
        </div>
    </div>

    <!-- Popup Jika Belum Registrasi -->
    @if (session('need_register'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                icon: 'warning',
                title: '<span style="font-size:20px; font-weight:600; color:#1e40af;">Akun belum terdaftar</span>',
                html: '<p style="color:#374151; font-size:14px;">Silakan daftar terlebih dahulu sebelum login.</p>',
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-user-plus mr-2"></i> Daftar Sekarang',
                cancelButtonText: '<i class="fas fa-times mr-2"></i> Tutup',
                backdrop: `rgba(0,0,0,0.6)`,
                allowOutsideClick: false,
                heightAuto: false,

                // Styling tombol
                customClass: {
                    confirmButton: 'swal2-confirm-modern',
                    cancelButton: 'swal2-cancel-modern',
                    popup: 'swal2-popup-modern'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('finance.register') }}";
                }
            });
        </script>

        <style>
            .swal2-popup-modern {
                border-radius: 1rem !important;
                padding: 2rem !important;
            }

            .swal2-confirm-modern {
                background-color: #2563eb !important;
                /* biru Tailwind */
                border-radius: 0.75rem !important;
                padding: 0.6rem 1.5rem !important;
                font-size: 14px !important;
                font-weight: 600 !important;
            }

            .swal2-confirm-modern:hover {
                background-color: #1d4ed8 !important;
            }

            .swal2-cancel-modern {
                background-color: #f3f4f6 !important;
                /* abu Tailwind */
                color: #374151 !important;
                border-radius: 0.75rem !important;
                padding: 0.6rem 1.5rem !important;
                font-size: 14px !important;
                font-weight: 500 !important;
            }

            .swal2-cancel-modern:hover {
                background-color: #e5e7eb !important;
            }
        </style>
    @endif
</body>

</html>
