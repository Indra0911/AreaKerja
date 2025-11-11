<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verifikasi Akun - Area Kerja</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex h-screen bg-gray-100">

 <!-- Bagian Kiri -->
<div class="w-1/2 relative bg-cover bg-center text-white"
style="background-image: url('{{ asset('img/office.jpg') }}');">

    <!-- Overlay gelap -->
    <div class="absolute inset-0 bg-black bg-opacity-50"></div>

    <!-- Konten -->
    <div class="relative z-10 flex flex-col justify-center items-center h-full p-10 text-center">
      <h1 class="text-4xl font-extrabold">Verifikasi Kode</h1>
      <p class="mt-4 max-w-md text-lg leading-relaxed">
          Kami telah mengirimkan kode verifikasi ke email Anda.  
          Masukkan kode tersebut untuk melanjutkan proses reset kata sandi.
      </p>
            
    </div>
</div>


  <!-- Bagian Kanan -->
  <div class="w-full md:w-1/2 flex flex-col justify-center items-center bg-white px-8">
    <div class="max-w-md w-full">
      <h2 class="text-xl font-bold text-center">Verifikasi Akun</h2>
      <p class="text-sm text-gray-500 text-center mt-2">
        Silahkan verifikasi akun anda terlebih dahulu untuk bisa melakukan penggantian kata sandi.<br>
        Kode verifikasi telah dikirim ke email 
        <span class="font-semibold">emailpengguna@gmail.com</span>
      </p>

      <!-- Input Kode Verifikasi -->
<form action="{{ route('superadmin.forgot.verifikasi') }}" method="POST" id="otpForm">
  @csrf
  <div class="mt-6 flex justify-between max-w-xs mx-auto">
      <input type="text" name="otp[]" maxlength="1" class="otp-input w-12 h-12 text-center border-b-2 border-orange-400 text-xl focus:outline-none focus:border-orange-500">
      <input type="text" name="otp[]" maxlength="1" class="otp-input w-12 h-12 text-center border-b-2 border-orange-400 text-xl focus:outline-none focus:border-orange-500">
      <input type="text" name="otp[]" maxlength="1" class="otp-input w-12 h-12 text-center border-b-2 border-orange-400 text-xl focus:outline-none focus:border-orange-500">
      <input type="text" name="otp[]" maxlength="1" class="otp-input w-12 h-12 text-center border-b-2 border-orange-400 text-xl focus:outline-none focus:border-orange-500">
      <input type="text" name="otp[]" maxlength="1" class="otp-input w-12 h-12 text-center border-b-2 border-orange-400 text-xl focus:outline-none focus:border-orange-500">
      <input type="text" name="otp[]" maxlength="1" class="otp-input w-12 h-12 text-center border-b-2 border-orange-400 text-xl focus:outline-none focus:border-orange-500">
  </div>
</form>

<script>
  const inputs = document.querySelectorAll(".otp-input");
  const form = document.getElementById("otpForm");

  inputs.forEach((input, index) => {
      input.addEventListener("input", () => {
          if (input.value.length === 1 && index < inputs.length - 1) {
              inputs[index + 1].focus(); // otomatis pindah ke input berikutnya
          }
          if (index === inputs.length - 1 && input.value.length === 1) {
              form.submit(); // auto submit kalau sudah 6 digit
          }
      });

      input.addEventListener("keydown", (e) => {
          if (e.key === "Backspace" && !input.value && index > 0) {
              inputs[index - 1].focus(); // backspace balik ke kotak sebelumnya
          }
      });
  });
</script>


      <!-- Kirim Ulang -->
      <div class="mt-4 text-center text-sm text-gray-600">
        Belum menerima kode verifikasi melalui email?  
        <a href="#" class="text-blue-600 hover:underline">Kirim Ulang Kode Verifikasi (0:25)</a>
      </div>

      <!-- Tombol -->
      <div class="mt-6 space-y-3">
        <a href="{{ route('superadmin.forgot.riset') }}"
           class="block text-center w-full py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-700">
          Lanjutkan
        </a>
        <a href="{{route('superadmin.forgot.email')}}"
           class="block text-center w-full py-2 border border-gray-400 text-gray-700 rounded-lg hover:bg-gray-100">
          Ubah Email
        </a>
      </div>
    </div>
  </div>

</body>
</html>
