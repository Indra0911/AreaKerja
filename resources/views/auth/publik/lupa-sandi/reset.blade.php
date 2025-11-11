<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('img/logo_aker.png') }}">

    <title>Reset Kata Sandi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="h-screen w-screen bg-gray-100">
    <div class="flex h-full w-full">

        <!-- Bagian Kiri -->
        <div class="hidden md:flex md:w-1/2 relative bg-cover bg-center"
            style="background-image:url('{{ asset('img/bg9.jpg') }}');">
            <div
                class="absolute inset-0 bg-black/50 flex flex-col items-center justify-center text-center text-white p-8">
                <h2 class="text-3xl font-bold mb-3">Hallo, Pekerja</h2>
                <p class="max-w-md mb-6">Untuk tetap terhubung dengan kami, silakan masuk dengan informasi pribadi Anda</p>
                <a href="{{ route('publik.login') }}"
                    class="px-6 py-2 border border-white rounded-full text-white font-semibold hover:bg-white hover:text-black transition">
                    MASUK
                </a>
            </div>
        </div>

        <!-- Bagian Kanan -->
        <div class="w-full md:w-1/2 flex items-center justify-center bg-white">
            <div class="w-full max-w-md p-10">

                <!-- Judul -->
                <h1 class="text-2xl font-bold text-orange-600 text-center">Reset Kata Sandi</h1>
                <p class="text-sm text-gray-600 mt-2 mb-6 text-center">Silakan atur ulang kata sandi Anda</p>

                <!-- Form Reset -->
                <form method="POST" action="{{ route('publik.lupa-sandi.reset.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token ?? '' }}">
                    <input type="hidden" name="email" value="{{ $email ?? '' }}">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi Baru</label>
                        <input type="password" name="password" required
                            placeholder="Masukkan kata sandi baru"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Kata Sandi</label>
                        <input type="password" name="password_confirmation" required
                            placeholder="Ulangi kata sandi baru"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none" />
                    </div>

                    <button type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 rounded-md transition">
                        Ubah Kata Sandi
                    </button>
                </form>

                <div class="text-center mt-4">
                    <a href="{{ route('publik.login') }}" class="text-orange-600 hover:underline">Kembali ke Login</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Popup (opsional, ditampilkan jika sukses) -->
    @if(session('status') == 'password-reset-success')
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center">
        <div class="bg-white rounded-lg shadow-lg w-[400px] p-6 text-center">
            <h2 class="text-xl font-bold mb-3">Berhasil!</h2>
            <p class="text-gray-600 mb-6">Kata sandi Anda berhasil diubah. Silakan login kembali.</p>
            <img src="{{ asset('icon/berhasil.png') }}" alt="Berhasil" class="w-28 mx-auto mb-6">
            <a href="{{ route('publik.login') }}"
                class="bg-orange-500 text-white font-semibold px-10 py-3 rounded-full hover:bg-orange-600 transition inline-block">
                Masuk
            </a>
        </div>
    </div>
    @endif
</body>

</html>
