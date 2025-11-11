<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verifikasi OTP - Reset Password</title>
  <link rel="icon" type="image/png" href="{{ asset('img/logo_aker.png') }}">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen bg-gray-100">
  <div class="flex w-full h-full">

    <!-- Bagian Kiri -->
    <div class="w-1/2 relative hidden lg:flex flex-col justify-center items-center text-white p-10 bg-cover bg-center"
         style="background-image: url('{{ asset('img/bg9.jpg') }}');">
      <div class="absolute inset-0 bg-black/50"></div>
      <div class="text-center max-w-md z-10">
        <h1 class="text-3xl font-bold mb-4">Hallo, Pekerja</h1>
        <p class="mb-6 text-gray-200">
          Untuk tetap terhubung dengan kami, silakan masuk dengan informasi pribadi Anda
        </p>
        <a href="{{ route('publik.login') }}"
           class="px-8 py-2 border border-white rounded-full hover:bg-white hover:text-black transition">
          MASUK
        </a>
      </div>
    </div>

    <!-- Bagian Kanan -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-6 md:p-10 bg-white">
      <div class="w-full max-w-sm">
        <h1 class="text-2xl font-bold text-orange-600 text-center">Verifikasi OTP</h1>
        <p class="text-center text-sm text-gray-600 mt-3">
          Masukkan kode verifikasi yang telah dikirim ke email <br>
          <span class="font-semibold text-gray-800">
            {{ $email ?? old('email') }}
          </span>
        </p>

        <!-- Notifikasi -->
        @if (session('success'))
          <div class="mb-3 text-green-600 text-center text-sm">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
          <div class="mb-3 text-red-600 text-center text-sm">{{ $errors->first() }}</div>
        @endif

        <!-- Form OTP -->
        <form action="{{ route('password.otp.verify') }}" method="POST" class="mt-6">
          @csrf
          <input type="hidden" name="email" value="{{ $email ?? old('email') }}">
          <input type="hidden" name="otp" id="otp">

          <p class="text-center text-sm font-semibold text-gray-700 mb-2">Kode Verifikasi</p>
          <div class="flex justify-center gap-2">
            @for ($i = 0; $i < 6; $i++)
              <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" autocomplete="one-time-code"
                class="otp-input w-12 h-12 text-center text-lg font-semibold border rounded-md shadow-sm focus:ring-2 focus:ring-orange-500 focus:outline-none transition">
            @endfor
          </div>

          <button type="submit"
            class="block w-full mt-6 bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 rounded-md transition"
            onclick="return validateOtp()">
            Lanjutkan
          </button>
        </form>

        <!-- Kirim ulang -->
        <div class="mt-4 text-center text-sm text-gray-600">
          Tidak menerima kode?
          <form action="{{ route('password.otp.resend') }}" method="POST" class="inline">
            @csrf
            <input type="hidden" name="email" value="{{ $email ?? old('email') }}">
            <button type="submit" class="font-semibold text-orange-500 hover:underline">
              Kirim Ulang
            </button>
          </form>
        </div>

        <div class="mt-3 text-center">
          <a href="{{ route('publik.login') }}" class="text-orange-500 hover:underline text-sm">Kembali</a>
        </div>
      </div>
    </div>
  </div>

  <script>
    const inputs = document.querySelectorAll(".otp-input");
    const hiddenOtp = document.getElementById("otp");

    inputs.forEach((input, index) => {
      input.addEventListener("input", (e) => {
        e.target.value = e.target.value.replace(/[^0-9]/g, '');
        if (e.target.value.length === 1 && index < inputs.length - 1) {
          inputs[index + 1].focus();
        }
        updateHiddenOtp();
      });

      input.addEventListener("keydown", (e) => {
        if (e.key === "Backspace" && !e.target.value && index > 0) {
          inputs[index - 1].focus();
        }
      });
    });

    function updateHiddenOtp() {
      let otpCode = "";
      inputs.forEach(input => otpCode += input.value);
      hiddenOtp.value = otpCode;
    }

    function validateOtp() {
      updateHiddenOtp();
      if (hiddenOtp.value.length !== 6) {
        alert("Harap masukkan 6 digit kode OTP.");
        return false;
      }
      return true;
    }

    window.onload = () => inputs[0].focus();
  </script>
</body>
</html>
