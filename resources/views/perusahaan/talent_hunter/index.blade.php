@extends('perusahaan.layouts.app')

@section('content')
    {{-- HERO SECTION --}}
    <div class="relative overflow-hidden">
        <img src="{{ asset('img/bg3.png') }}" alt="Background" class="w-full h-80 object-cover">
        <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center">
            <div class="px-8 md:px-16 text-left">
                <h1 class="text-3xl font-bold text-white">Talent Hunter</h1>
                <p class="mt-2 text-gray-200 max-w-md">
                    Daftarkan perusahaan anda dan biarkan kami mencarikan kandidat yang cocok untuk anda
                </p>
                <button onclick="openPopup('popupUpss')"
                    class="mt-4 inline-block bg-orange-500 hover:bg-orange-600 px-6 py-2 rounded text-white font-semibold shadow-lg transition">
                    Daftar
                </button>
            </div>
        </div>
    </div>

    {{-- LANGKAH - LANGKAH --}}
    <div class="bg-orange-500 py-12">
        <div class="container mx-auto flex flex-col md:flex-row items-center md:space-x-10 px-6">
            {{-- Gambar --}}
            <div class="w-full md:w-1/2 mb-8 md:mb-0">
                <img src="{{ asset('img/human1.png') }}" alt="Langkah Talent Hunter" class="rounded-lg">
            </div>

            {{-- Timeline --}}
            <div class="w-full md:w-1/2 text-white">
                <h2 class="text-2xl font-bold mb-8">Langkah - Langkah Daftar Talent Hunter</h2>
                <div class="relative border-l-2 border-white pl-6 space-y-8">
                    <div class="relative">
                        <span class="absolute -left-5 top-1 w-4 h-4 bg-white rounded-full"></span>
                        <p>Klik tombol daftar untuk mendaftarkan perusahaan anda.</p>
                    </div>
                    <div class="relative">
                        <span class="absolute -left-5 top-1 w-4 h-4 bg-white rounded-full"></span>
                        <p>Isi formulir pendaftaran dan kirim data perusahaan.</p>
                    </div>
                    <div class="relative">
                        <span class="absolute -left-5 top-1 w-4 h-4 bg-white rounded-full"></span>
                        <p>Tunggu pemberitahuan selanjutnya dari kami.</p>
                    </div>
                    <div class="relative">
                        <span class="absolute -left-5 top-1 w-4 h-4 bg-white rounded-full"></span>
                        <p>Perusahaan berhasil terdaftar di Talent Hunter.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- BENEFIT SECTION --}}
    <div class="py-16 bg-white">
        <div class="container mx-auto text-center">
            <h2 class="text-2xl font-bold text-orange-600 mb-2">Benefit Talent Hunter</h2>
            <div class="w-20 h-1 bg-orange-500 mx-auto mb-10"></div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
  <!-- Item 1 -->
  <div class="text-center">
    <img 
      src="{{ asset('/icon/jam.png') }}" 
      alt="Ikon Jam" 
      class="w-14 h-14 mx-auto mb-4"
    />
    <h3 class="font-semibold text-lg text-gray-800">Kandidat</h3>
    <p class="text-gray-600 text-sm mt-2">
      Mendapatkan kandidat sesuai kebutuhan dan posisi perusahaan.
    </p>
  </div>

  <!-- Item 2 -->
  <div class="text-center">
    <img 
      src="{{ asset('/icon/comp.png') }}" 
      alt="Ikon Komputer" 
      class="w-14 h-14 mx-auto mb-4"
    />
    <h3 class="font-semibold text-lg text-gray-800">Siap Kerja</h3>
    <p class="text-gray-600 text-sm mt-2">
      Kandidat yang direkomendasikan sudah siap bekerja sesuai bidangnya.
    </p>
  </div>

  <!-- Item 3 -->
  <div class="text-center">
    <img 
      src="{{ asset('/icon/roket.png') }}" 
      alt="Ikon Roket" 
      class="w-14 h-14 mx-auto mb-4"
    />
    <h3 class="font-semibold text-lg text-gray-800">Memudahkan</h3>
    <p class="text-gray-600 text-sm mt-2">
      Mempermudah perusahaan dalam proses penyaringan kandidat.
    </p>
  </div>

  <!-- Item 4 -->
  <div class="text-center">
    <img 
      src="{{ asset('/icon/roket.png') }}" 
      alt="Ikon Jaminan" 
      class="w-14 h-14 mx-auto mb-4"
    />
    <h3 class="font-semibold text-lg text-gray-800">Jaminan</h3>
    <p class="text-gray-600 text-sm mt-2">
      Jaminan penggantian kandidat baru jika tidak sesuai kebutuhan.
    </p>
  </div>
</div>

        </div>
    </div>

    {{-- POPUP UPSS --}}
    <div id="popupUpss" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center hidden z-50">
        <div class="bg-white w-[28rem] rounded-lg shadow-lg p-8 text-center relative">
            <button onclick="closePopup('popupUpss')" class="absolute top-3 right-3 text-gray-400 hover:text-black">✕</button>
            <h2 class="text-xl font-bold text-gray-800 mb-4 italic">Upss!!</h2>
            <p class="text-gray-700 mb-6">Koin anda kurang, silakan Top Up terlebih dahulu.</p>
            <a href="{{ route('perusahaan.Koin.index') }}"
                class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-md transition">
                Top Up
            </a>
        </div>
    </div>

    {{-- POPUP SUKSES (DETAIL PEMBAYARAN) --}}
    <div id="popupSuccess" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center hidden z-50">
        <div class="bg-white w-[30rem] rounded-lg shadow-lg p-8 text-center relative">
            <button onclick="closePopup('popupSuccess')" class="absolute top-3 right-3 text-gray-400 hover:text-black">✕</button>
            <h2 class="text-xl font-bold text-green-600 mb-3">Pembayaran Berhasil!</h2>
            <p class="text-gray-700 mb-5">Terima kasih! Paket Anda telah aktif dan siap digunakan.</p>
            <button onclick="closePopup('popupSuccess')"
                class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-md transition">
                Tutup
            </button>
        </div>
    </div>

    {{-- SCRIPT --}}
    <script>
        function openPopup(id) {
            if (id) {
                document.getElementById(id).classList.remove('hidden');
            }
        }

        function closePopup(id) {
            if (id) {
                document.getElementById(id).classList.add('hidden');
            }
        }

        function goToTopup() {
            closePopup('popupUpss');
            openPopup('popupSuccess');
        }
    </script>
@endsection
