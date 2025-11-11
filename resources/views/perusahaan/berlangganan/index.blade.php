@extends('perusahaan.layouts.app')

@section('content')

<div class="font-sans w-full">

    <!-- Section 1: Hero -->
    <section class="bg-white py-16 px-6 md:px-20 flex flex-col md:flex-row items-center gap-10">
        <!-- Text -->
        <div class="flex-1 space-y-4">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">
                Berlangganan Bersama Kami <br> Menjadi Yang Terdepan
            </h2>
            <p class="text-gray-600">
                Jangan lewatkan kesempatan untuk selalu mendapatkan penawaran menarik dengan berlangganan.
            </p>
            <button class="bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 hover:shadow-[0_0_12px_rgba(249,115,22,0.5)] active:scale-[0.96] transition-all duration-300 ease-in-out">
                Berlangganan
            </button>
        </div>

        <!-- Image -->
        <div class="flex-1 flex justify-center">
            <img src="/icon/present.png" alt="Ilustrasi" class="max-w-sm">
        </div>
    </section>

    <!-- Section 2: Benefit -->
    <section class="bg-orange-500 text-white w-full">
        <div class="flex flex-col items-center justify-center py-28">
            <h3 class="text-3xl font-bold mb-16 text-center">
                Benefit Berlangganan Di AreaKerja
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 w-full px-6 md:px-20">
                <!-- Benefit 1 -->
                <div class="flex flex-col items-center space-y-4">
                    <div class="bg-white text-orange-500 w-20 h-20 flex items-center justify-center rounded-full text-4xl font-bold shadow-lg">
                        🌐
                    </div>
                    <p class="text-lg font-semibold text-center">
                        Diundang ke dalam event yang diadakan oleh AreaKerja
                    </p>
                </div>
                <!-- Benefit 2 -->
                <div class="flex flex-col items-center space-y-4">
                    <div class="bg-white text-orange-500 w-20 h-20 flex items-center justify-center rounded-full text-4xl font-bold shadow-lg">
                        💬
                    </div>
                    <p class="text-lg font-semibold text-center">
                        Konsultasi bersama dalam mencari pekerjaan
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 3: Extra Info -->
    <section class="bg-white py-16 px-6 md:px-20">
        <div class="border-2 border-orange-500 rounded-lg p-8 flex flex-col md:flex-row items-center gap-8 shadow-md hover:shadow-lg transition-all duration-300">
            <!-- Text -->
            <div class="flex-1 space-y-4">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-800">
                    Berlangganan Bersama Kami
                </h2>
                <p class="text-gray-600">
                    Dapatkan benefit luar biasa untuk perjalanan karier Anda hanya dengan 
                    <span class="font-bold text-orange-500">Rp 1000 koin / per tahun</span>.
                </p>
                <button onclick="bukaPopupPembayaran()" 
                    class="bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 hover:shadow-[0_0_12px_rgba(249,115,22,0.5)] active:scale-[0.96] transition-all duration-300 ease-in-out">
                    Berlangganan
                </button>
            </div>

            <!-- Image -->
            <div class="flex-1 flex justify-center">
                <img src="/icon/present2.png" alt="Ilustrasi" class="max-w-sm">
            </div>
        </div>
    </section>
</div>

<!-- ✅ POPUP 1: Konfirmasi Pembayaran -->
<div id="popupPembayaran" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 transition-all duration-300">
  <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6 relative transform scale-95 opacity-0 transition-all duration-300">
    <button onclick="tutupSemuaPopup()" class="absolute top-3 right-3 text-gray-500 text-xl hover:text-gray-700">&times;</button>

    <h3 class="text-xl font-bold text-gray-800 mb-4">Pembayaran</h3>

    <div class="border-2 border-orange-500 rounded-lg p-4 mb-3">
      <p class="text-sm text-gray-700 mb-1">Berlangganan</p>
      <div class="flex items-center space-x-2">
        <img src="{{ asset('icon/koin-1.png') }}" alt="koin" class="w-8 h-8">
        <span class="text-2xl font-bold text-orange-500">1.000</span>
      </div>
    </div>

    <div class="flex justify-between items-center mb-6">
      <span class="text-sm text-gray-700">Tagihan Tahunan</span>
      <span class="text-sm text-gray-700">1000 Koin</span>
    </div>

    <div class="flex items-center justify-between space-x-3">
      <div class="flex items-center space-x-2 border-2 border-orange-500 rounded-lg px-2 py-2 flex-1">
        <img src="{{ asset('icon/koin-1.png') }}" alt="koin" class="w-6 h-6">
        <span class="font-bold text-orange-500">1.000</span>
      </div>
      <a href="#" class="text-green-600 text-xs ml-2">Top Up Koin</a>
      <button onclick="prosesPembayaran()" 
        class="bg-orange-500 text-white px-6 py-3 rounded-lg hover:bg-orange-600 hover:shadow-[0_0_10px_rgba(249,115,22,0.6)] active:scale-[0.96] transition-all duration-300">
        Bayar
      </button>
    </div>
  </div>
</div>

<!-- ✅ POPUP 2: Pembayaran Berhasil -->
<div id="modalPembayaranBerhasil" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 transition-all duration-300">
  <div class="bg-white rounded-xl shadow-xl max-w-md w-full overflow-hidden transform scale-95 opacity-0 transition-all duration-300">
    <div class="bg-orange-500 text-white flex items-center justify-between px-4 py-3">
      <span class="font-bold text-sm">Pembayaran Sukses</span>
      <div class="flex items-center space-x-1">
        <img src="/img/logo_aker_putih.png" alt="logo" class="h-4">
        <span class="text-sm">areakerja.com</span>
      </div>
    </div>

    <div class="p-8 text-center">
      <div class="mx-auto mb-6 w-16 h-16 flex items-center justify-center rounded-full bg-orange-500">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
          <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
        </svg>
      </div>

      <h3 class="text-base md:text-lg font-bold mb-6">
        Pembayaran dengan 
        <span class="inline-flex items-center space-x-1">
          <img src="/img/logo_aker.png" alt="logo" class="h-4">
          <span class="text-orange-500 font-bold">areakerja.com</span>
        </span> sukses
      </h3>

      <div class="bg-white shadow-md rounded-lg flex items-center justify-between px-4 py-3 mb-6">
        <div class="flex items-center space-x-2">
          <i class="fa-solid fa-envelope"></i>
          <div class="text-left text-sm">
            <p class="text-gray-700">Kirim bukti pembayaran ke email</p>
            <p class="font-bold text-gray-900">seveninc@gmail.com</p>
          </div>
        </div>
        <label class="relative inline-flex items-center cursor-pointer">
          <input type="checkbox" value="" class="sr-only peer" checked>
          <div class="w-12 h-6 bg-orange-300 rounded-full peer peer-checked:bg-orange-300
                      after:content-[''] after:absolute after:top-[2px] after:left-[2px] 
                      after:bg-orange-500 after:rounded-full after:h-5 after:w-5 after:transition-all 
                      peer-checked:after:translate-x-6"></div>
        </label>
      </div>

      <button onclick="lanjutKePopupTunggu()" 
        class="bg-orange-500 text-white px-8 py-2 rounded-lg hover:bg-orange-600 hover:shadow-[0_0_10px_rgba(249,115,22,0.5)] active:scale-[0.96] transition-all duration-300">
        Selesai
      </button>
    </div>
  </div>
</div>

<!-- ✅ POPUP 3: Tunggu 1x24 Jam -->
<div id="modalTunggu" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 transition-all duration-300">
  <div class="bg-white rounded-xl shadow-xl max-w-md w-full overflow-hidden text-center transform scale-95 opacity-0 transition-all duration-300">
    <div class="bg-orange-500 flex items-center justify-center py-3">
      <img src="/img/logo_aker_putih.png" alt="logo" class="h-5 mr-2">
      <span class="text-white font-bold text-sm">areakerja.com</span>
    </div>

    <div class="p-8">
      <div class="mx-auto mb-6 w-12 h-12 flex items-center justify-center rounded-full bg-orange-500">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
          <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
        </svg>
      </div>

      <p class="text-base font-medium mb-1">Permintaan panggilan Anda sudah terkirim</p>
      <p class="text-sm text-gray-600 mb-6">Mohon tunggu 1x24 jam untuk kami hubungi</p>

      <a href="{{ route ('perusahaan.berlangganan.detail') }}" 
         onclick="tutupSemuaPopup()" 
         class="bg-orange-500 text-white px-6 py-2 rounded-md hover:bg-orange-600 hover:shadow-[0_0_10px_rgba(249,115,22,0.5)] active:scale-[0.96] transition-all duration-300">
        Selesai
      </a>
    </div>
  </div>
</div>

<script>
    function bukaPopupPembayaran() {
        const popup = document.getElementById("popupPembayaran");
        popup.classList.remove("hidden");
        popup.classList.add("flex");
        setTimeout(() => popup.children[0].classList.add("opacity-100", "scale-100"), 10);
    }

    function prosesPembayaran() {
        const popup = document.getElementById("popupPembayaran");
        popup.classList.add("hidden");
        popup.classList.remove("flex");

        setTimeout(() => {
            const modal = document.getElementById("modalPembayaranBerhasil");
            modal.classList.remove("hidden");
            modal.classList.add("flex");
            setTimeout(() => modal.children[0].classList.add("opacity-100", "scale-100"), 10);
        }, 400);
    }

    function lanjutKePopupTunggu() {
        const modal = document.getElementById("modalPembayaranBerhasil");
        modal.classList.add("hidden");
        modal.classList.remove("flex");

        setTimeout(() => {
            const tunggu = document.getElementById("modalTunggu");
            tunggu.classList.remove("hidden");
            tunggu.classList.add("flex");
            setTimeout(() => tunggu.children[0].classList.add("opacity-100", "scale-100"), 10);
        }, 300);
    }

    function tutupSemuaPopup() {
        ["popupPembayaran", "modalPembayaranBerhasil", "modalTunggu"].forEach(id => {
            const el = document.getElementById(id);
            el.classList.add("hidden");
            el.classList.remove("flex");
        });
    }
</script>

@endsection
