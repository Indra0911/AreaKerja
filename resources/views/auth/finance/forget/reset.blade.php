<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Finance - AreaKerja</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('img/logo_aker.png') }}">
    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body >
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-orange-600 to-yellow-400">

        {{-- Bagian Kiri --}}
        <div class="text-white flex flex-col justify-between p-8 h-full">
            <div class="flex items-center gap-2 px-4 pt-2">
                <img src="{{ asset('img/logo_aker_putih.png') }}" alt="Logo AreaKerja" class="w-12 h-12">
                <span class="text-xl font-semibold">areakerja.com</span>
            </div>
        
            <div class="flex flex-col items-center text-center mt-12">
                <h2 class="text-4xl font-bold mb-4">Reset Kata Sandi</h2>
                <p class="text-xl mb-8">Silakan masukkan kata sandi baru Anda untuk melanjutkan proses reset.</p>
                <img src="{{ asset('finance/login.png') }}" alt="Ilustrasi Reset Password" class="w-80 md:w-[28rem]">
            </div>
        </div>
        
<div class="flex items-center justify-center p-6">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-8">
        
        {{-- Judul & deskripsi --}}
        <h2 class="text-2xl font-bold text-orange-600 mb-4">Lupa Kata Sandi</h2>
        <p class="text-gray-700">Masukan kata sandi anda.<br>kata sandi yang harus mengandung:</p>

        {{-- Aturan password --}}
        <div class="grid grid-cols-5 gap-2 text-center text-sm font-medium text-gray-700 my-6">
            <div>
                <p class="text-lg font-bold">8+</p>
                <span>Karakter</span>
            </div>
            <div>
                <p class="text-lg font-bold">AA</p>
                <span>Huruf Besar</span>
            </div>
            <div>
                <p class="text-lg font-bold">aa</p>
                <span>Huruf Kecil</span>
            </div>
            <div>
                <p class="text-lg font-bold">123</p>
                <span>Angka</span>
            </div>
            <div>
                <p class="text-lg font-bold">@#$</p>
                <span>Simbol</span>
            </div>
        </div>

        {{-- Form reset password --}}
        <form action="#" method="POST" class="space-y-4" id="resetForm">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Kata Sandi Baru</label>
                <input type="password" name="password" required 
                       class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-orange-400" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" required 
                       class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-orange-400" />
            </div>

            <button type="submit"
                class="w-full bg-orange-500 text-white font-semibold py-3 rounded-lg hover:bg-orange-600 transition">
                Reset Kata Sandi
            </button>
        </form>
    </div>
</div>
  
</div>

<script>
    document.getElementById("resetForm").addEventListener("submit", function(e) {
        e.preventDefault(); // cegah reload dulu

        // TODO: kalau sudah pakai backend Laravel, hapus preventDefault
        // dan tampilkan SweetAlert setelah response sukses dari server.

        Swal.fire({
            title: 'Berhasil!',
            text: 'Kata sandi anda berhasil diubah. Silahkan login kembali.',
            icon: 'success',
            confirmButtonText: 'Masuk',
            confirmButtonColor: '#f97316'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{ route('finance.login') }}";
            }
        });
    });
</script>

</body>
</html>
