@extends('perusahaan.layouts.app')

@Section('content')
    <section class="relative h-screen">
        <img src="/img/bg_dafdat.jpg" alt="background" class="absolute inset-0 w-full h-full object-cover opacity-100">
        <div class="absolute inset-0 bg-black/50"></div>
        <!-- Overlay teks kiri -->
        <div class="relative max-w-6xl mx-auto h-full flex flex-col justify-center px-6">
            <div class="text-left">
                <h1 class="text-5xl md:text-6xl font-bold text-white mb-4">Selamat Datang</h1>
                <p class="text-gray-200 text-lg max-w-xl">
                    Sambutlah hari ini dengan semangat, dan manfaatkan sepenuhnya fasilitas yang kami berikan demi
                    kenyamanan anda.
                </p>
            </div>
        </div>
    </section>



    <!-- Section Cards -->
    <section class="bg-white py-12">
        <div class="max-w-5xl mx-auto grid md:grid-cols-2 gap-8 px-4">
            <!-- Card 1 -->
            <div class="bg-white rounded-lg shadow hover:shadow-lg transition flex space-x-4 p-4">
                <img src="/img/bg_dafdat.jpg" alt="Request Data" class="w-24 h-24 object-cover rounded-md">
                <div>
                    <h3 class="text-lg font-bold mb-1">Request Data Pekerja</h3>
                    <p class="text-sm text-gray-600 mb-2">
                        Dapatkan akses untuk bisa melihat statistik para pekerja seperti list pekerja yang bermasalah, list
                        pekerja yang terdaftar, hingga membuat laporan harian pekerja.
                    </p>
                    <a href="{{ route('perusahaan.berlangganan.request') }}"
                        class="text-orange-500 text-sm font-semibold hover:underline">> Lebih Detail</a>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-lg shadow hover:shadow-lg transition flex space-x-4 p-4">
                <img src="/img/bg_dafdat.jpg" alt="Diskon Fitur Area Kerja" class="w-24 h-24 object-cover rounded-md">
                <div>
                    <h3 class="text-lg font-bold mb-1">Diskon Fitur Area Kerja</h3>
                    <p class="text-sm text-gray-600 mb-2">
                        Dengan berlangganan, Anda mendapatkan diskon fitur serta berbagai manfaat tambahan dan informasi
                        terbaru setiap saat.
                    </p>
                    <a href="#" class="text-orange-500 text-sm font-semibold hover:underline">> Lebih Detail</a>
                </div>
            </div>
        </div>

        <!-- Garis bawah oranye -->
        <div class="border-t-4 border-orange-500 mt-12"></div>
    </section>
@endsection
