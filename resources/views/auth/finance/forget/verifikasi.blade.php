<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Finance - AreaKerja</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('img/logo_aker.png') }}">

</head>
<body >
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-orange-600 to-yellow-400">

    <div class="grid grid-cols-1 md:grid-cols-2 w-full max-w-6xl rounded-2xl overflow-hidden">
        
        {{-- Bagian Kiri --}}
        <div class="text-white flex flex-col justify-between p-8 h-full">
            <div class="flex items-center gap-2 px-4 pt-2">
                <img src="{{ asset('img/logo_aker_putih.png') }}" alt="Logo AreaKerja" class="w-12 h-12">
                <span class="text-xl font-semibold">areakerja.com</span>
            </div>
        
            <div class="flex flex-col items-center text-center mt-12">
                <h2 class="text-4xl font-bold mb-4">Verifikasi Kode</h2>
                <p class="text-xl mb-8">Masukkan kode verifikasi yang telah dikirim ke email Anda</p>
                <img src="{{ asset('finance/login.png') }}" alt="Ilustrasi Verifikasi" class="w-80 md:w-[28rem]">
            </div>
        </div>
        

        {{-- Bagian Kanan --}}
<div class="flex items-center justify-center p-6">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-8">
        
        {{-- Judul & deskripsi --}}
        <h2 class="text-2xl font-bold text-orange-600 mb-4">Verifikasi Akun</h2>
        <p class="text-gray-700 mb-1">
            Silahkan verifikasi akun anda terlebih dahulu untuk bisa melakukan penggantian kata sandi
        </p>
        <p class="text-gray-700 mb-6">
            Kode verifikasi telah dikirim ke email 
            <span class="font-semibold">emailpengguna@gmail.com</span>.
        </p>

        {{-- Form verifikasi --}}
        <form action="{{route('finance.forget.reset')}}" method="GET" class="space-y-6">
            <label class="block text-center text-base font-medium mb-2">Kode Verifikasi</label>
            
            {{-- Input OTP --}}
            <div class="flex justify-between gap-2">
                @for ($i = 1; $i <= 6; $i++)
                    <input type="text" maxlength="1"
                        class="w-12 h-12 border rounded-lg text-center text-lg font-bold focus:ring-2 focus:ring-orange-400 otp-input" />
                @endfor
            </div>
        
            <button type="submit"
                class="w-full bg-orange-500 text-white font-semibold py-2 rounded-full hover:bg-orange-600 transition">
                Verifikasi
            </button>
        </form>
        
        <p class="text-center text-sm mt-6 text-gray-600">
            Belum menerima kode verifikasi melalui email? <br>
            <a href="#" class="text-orange-500 font-medium hover:underline">Kirim Ulang Kode Verifikasi</a>
            <span id="timer" class="text-gray-500 ml-1">(01:00)</span>
        </p>

        <script>
            // Fokus otomatis input OTP
            const inputs = document.querySelectorAll('.otp-input');
            inputs.forEach((input, index) => {
                input.addEventListener('input', (e) => {
                    if (e.target.value.length === 1 && index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    }
                });
            });

            // Countdown timer (1 menit)
            let timeLeft = 60;
            const timerElement = document.getElementById('timer');
            const countdown = setInterval(() => {
                if (timeLeft <= 0) {
                    clearInterval(countdown);
                    timerElement.textContent = "";
                } else {
                    let minutes = String(Math.floor(timeLeft / 60)).padStart(2, '0');
                    let seconds = String(timeLeft % 60).padStart(2, '0');
                    timerElement.textContent = `(${minutes}:${seconds})`;
                }
                timeLeft--;
            }, 1000);
        </script>
    </div>
</div>

    </div>
</div>
</body>
</html>