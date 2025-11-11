<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AreaKerja</title>

    <!-- Font Awesome-->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('img/logo_aker.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="h-screen flex">

    <!-- Bagian Kiri -->
    <div class="w-1/2 relative flex flex-col justify-center items-center text-white p-10 bg-cover bg-center"
        style="background-image: url('{{ asset('img/bg9.jpg') }}');">

        <!-- Overlay gelap -->
        <div class="absolute inset-0 bg-black/50"></div>

        <!-- Logo -->
        <div class="absolute top-6 left-6 text-xl font-bold z-10">
            <div class="flex items-center gap-2">
                <img src="{{ asset('img/logo_aker_putih.png') }}" alt="Logo" class="h-10 w-10">
                <span class="text-white font-semibold text-lg">areakerja.com</span>
            </div>
        </div>

        <!-- Konten -->
        <div class="text-center max-w-md z-10">
            <h1 class="text-3xl font-bold mb-4">Admin Area Kerja</h1>
            <p class="mb-6 text-gray-200">
                untuk tetap terhubung dengan kami, silakan masuk dengan informasi pribadi Anda
            </p>
            <a href="{{ route('admin.register') }}"
                class="border border-white px-6 py-2 rounded-full hover:bg-white hover:text-black transition inline-block text-center">
                DAFTAR
            </a>
        </div>
    </div>

    <!-- Bagian Kanan -->
    <div class="w-1/2 flex flex-col justify-center items-center bg-white px-10">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Masuk</h2>


        <p class="text-gray-500 mb-6 text-sm">gunakan email Anda untuk pendaftaran</p>

        <!-- Form Login -->
        <form action="{{ route('admin.login.submit') }}" method="POST" class="w-full max-w-sm">
            @csrf
            <div class="mb-4">
                <label for="username"> Nama Pengguna</label>
                <input type="text" name="username" id="username" placeholder="Nama Pengguna"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-gray-600" required autofocus>
            </div>
            <div class="mb-4 relative">
                <label for="password">kata Sandi</label>
                <div class="relative">                    
                    <input type="password" name="password" id="password" value="{{ old('password') }}"
                    placeholder="Kata Sandi"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-gray-600 pr-10" required>
                    <span onclick="togglePassword()" class="absolute right-3 top-2.5 text-gray-400 cursor-pointer">
                        <i id="eyeIcon" class="fa-solid fa-eye-slash"></i>
                    </span>
                    @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="flex items-center justify-between mb-6 text-sm">
                <label class="flex items-center">
                    <input type="checkbox" name="remember" class="mr-2"> Ingat saya
                </label>
                <a href="#" class="text-gray-600 hover:underline">Lupa kata sandi?</a>
            </div>
            <button type="submit"
                class="w-full bg-gray-800 text-white py-2 rounded-lg font-semibold hover:bg-black transition">
                MASUK
            </button>
        </form>

        <p class="mt-6 text-gray-600 text-sm">
            Tidak Memiliki Akun?
            <a href="{{ route('admin.register') }}" class="text-gray-800 font-semibold hover:underline">Daftar
                Sekarang</a>
        </p>
    </div>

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
        
                // Tambahkan baris ini untuk mencegah pergeseran
                didOpen: () => {
                    document.body.classList.add('no-scroll');
                },
                willClose: () => {
                    document.body.classList.remove('no-scroll');
                },
        
                // Styling tombol
                customClass: {
                    confirmButton: 'swal2-confirm-modern',
                    cancelButton: 'swal2-cancel-modern',
                    popup: 'swal2-popup-modern'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('admin.register') }}";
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

            .no-scroll {
                overflow: hidden;
                position: fixed;
                width: 100%;
                height: 100%;
            }
        </style>
    @endif



    <!-- Melihat Sandi -->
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

</body>

</html>
