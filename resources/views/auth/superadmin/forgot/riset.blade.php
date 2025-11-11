<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lupa Kata Sandi - Area Kerja</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen w-screen bg-gray-100">

  <div class="flex h-full w-full">

    <!-- Bagian Kiri -->
    <div class="w-1/2 relative bg-cover bg-center text-white"
      style="background-image: url('{{ asset('img/bg9.jpg') }}');">

      <!-- Overlay gelap -->
      <div class="absolute inset-0 bg-black bg-opacity-50"></div>

      <!-- Konten -->
      <div class="relative z-10 flex flex-col justify-center items-center h-full p-10 text-center">
          <h2 class="text-3xl font-bold">Atur Ulang Kata Sandi</h2>
          <p class="mt-3 max-w-md">
              Masukkan kata sandi baru Anda, lalu konfirmasi untuk menyelesaikan proses reset.
          </p>
      </div>
    </div>

    <!-- Bagian Kanan -->
    <div class="w-1/2 flex items-center justify-center bg-white shadow-lg">
      <div class="max-w-md w-full px-10 py-8">
        <h2 class="text-xl font-bold">Lupa Kata Sandi</h2>
        <p class="text-sm text-gray-500 mt-2 mb-6">
          Masukkan kata sandi baru Anda.
        </p>

        <!-- Form -->
        <form class="space-y-5" onsubmit="event.preventDefault(); document.getElementById('popup').classList.remove('hidden');">

          <!-- Syarat Password -->
          <div class="grid grid-cols-5 gap-2 text-center text-sm mt-1">
            <div>
              <div class="font-bold">8+</div>
              <div class="text-gray-500 text-xs">Karakter</div>
            </div>
            <div>
              <div class="font-bold">AA</div>
              <div class="text-gray-500 text-xs">Huruf Besar</div>
            </div>
            <div>
              <div class="font-bold">aa</div>
              <div class="text-gray-500 text-xs">Huruf Kecil</div>
            </div>
            <div>
              <div class="font-bold">123</div>
              <div class="text-gray-500 text-xs">Angka</div>
            </div>
            <div>
              <div class="font-bold">@#$</div>
              <div class="text-gray-500 text-xs">Simbol</div>
            </div>
          </div>
          
          <div>
            <label for="password" class="block text-sm font-medium">Kata Sandi Baru</label>
            <input type="password" id="password" name="password"
                   class="mt-1 w-full border px-3 py-2 rounded-lg focus:ring-2 focus:ring-orange-500 focus:outline-none">
          </div>

          <div>
            <label for="password_confirmation" class="block text-sm font-medium">Konfirmasi Kata Sandi</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   class="mt-1 w-full border px-3 py-2 rounded-lg focus:ring-2 focus:ring-orange-500 focus:outline-none">
          </div>

          <div>
            <button type="submit"
                    class="w-full bg-orange-500 text-white py-2 rounded-lg hover:bg-orange-600 transition">
              Ulang Kata Sandi
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- POPUP -->
  <div id="popup" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden">
    <!-- konten popup -->
    <div class="bg-white rounded-lg shadow-lg max-w-md w-full p-8 text-center"
         onclick="event.stopPropagation()">
      <h3 class="text-lg font-semibold mb-2">Selamat! Kata Sandi anda berhasil diubah.</h3>
      <p class="text-sm text-gray-600 mb-6">Silahkan masuk terlebih dahulu.</p>
      
      <!-- Gambar ilustrasi -->
      <div class="flex justify-center my-6">
        <img src="{{ asset('icon/berhasil.png') }}" alt="berhasil" class="w-40">
      </div>

      <a href="{{ route('superadmin.login') }}"
         class="inline-block bg-orange-500 text-white px-6 py-2 rounded-full hover:bg-orange-600 transition">
         Masuk
      </a>
    </div>
  </div>

  <script>
    // Tutup popup jika klik di luar konten
    document.getElementById('popup').addEventListener('click', function() {
      this.classList.add('hidden');
    });
  </script>

</body>
</html>
