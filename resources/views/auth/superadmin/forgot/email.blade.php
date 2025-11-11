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
        <h2 class="text-3xl font-bold">Lupa Kata Sandi</h2>
        <p class="mt-3 max-w-md">
            Masukkan alamat email yang terhubung dengan akun Anda.  
            Kami akan mengirimkan kode verifikasi untuk mengatur ulang kata sandi.
        </p>
        
    </div>
</div>


  
  <!-- Bagian Kanan -->
  <div class="w-full md:w-1/2 flex flex-col justify-center items-center bg-white px-8">
    <div class="max-w-md w-full">
      <h2 class="text-xl font-bold text-center">Verifikasi Akun</h2>
      <p class="text-sm text-gray-500 text-center mt-2">Masuk kembali setelah akun anda masuk email</p>
      
      <div class="mt-6 space-y-4">
  <input type="email" placeholder="E-mail" 
         class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

  <a href="{{ route('superadmin.forgot.verifikasi') }}" 
     class="block text-center w-full py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-700">
    Lanjutkan
  </a>
</div>

      
      <div class="text-center mt-4">
        <a href="{{ route('superadmin.login') }}" class="text-gray-600 hover:text-gray-900">Kembali</a>
      </div>
    </div>
  </div>

</body>
</html>
