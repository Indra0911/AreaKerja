@extends('perusahaan.layouts.app')

@section('content')

<div class="max-w-2xl mx-auto p-8 bg-white rounded-2xl shadow mt-10 mb-20">
  <h2 class="text-2xl font-bold text-gray-800 mb-6">Metode Pembayaran</h2>

  <div class="space-y-4">
    <!-- TRANSFER BANK -->
    <div class="border rounded-xl">
      <button onclick="toggleDropdown('transferBank')" 
        class="w-full flex justify-between items-center px-4 py-3 font-semibold">
        <span class="flex items-center gap-2">
          <i class="fa-solid fa-university"></i> Transfer Bank
        </span>
        <svg id="arrow-transferBank" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 transform transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
      </button>

      <div id="transferBank" class="hidden px-4 py-3 space-y-2">
        <label onclick="selectPayment(this)" class="payment-option flex justify-between items-center border rounded-lg p-3 cursor-pointer transition-all duration-300">
          <div class="flex items-center gap-3">
            <img src="/img/bca.png" class="w-10 h-6" alt="BCA">
            <span>Bank BCA</span>
          </div>
          <input type="radio" name="bank" class="text-orange-500">
        </label>

        <label onclick="selectPayment(this)" class="payment-option flex justify-between items-center border rounded-lg p-3 cursor-pointer transition-all duration-300">
          <div class="flex items-center gap-3">
            <img src="/img/bni.png" class="w-10 h-6" alt="BNI">
            <span>Bank BNI</span>
          </div>
          <input type="radio" name="bank" class="text-orange-500">
        </label>

        <label onclick="selectPayment(this)" class="payment-option flex justify-between items-center border rounded-lg p-3 cursor-pointer transition-all duration-300">
          <div class="flex items-center gap-3">
            <img src="/img/bri.png" class="w-10 h-6" alt="BRI">
            <span>Bank BRI</span>
          </div>
          <input type="radio" name="bank" class="text-orange-500">
        </label>
      </div>
    </div>

    <!-- QRIS -->
    <label onclick="selectPayment(this)" class="payment-option flex justify-between items-center border rounded-lg p-3 cursor-pointer transition-all duration-300">
      <div class="flex items-center gap-3">
        <img src="/icon/qris.png" class="w-10 h-6" alt="QRIS">
        <span>QRIS</span>
      </div>
      <input type="radio" name="bank" class="text-orange-500">
    </label>
  </div>

  <div class="flex justify-between mt-8">
    <a href="topup.html" class="text-orange-500 font-medium">Kembali</a>
    <a href="{{ route('perusahaan.Koin.detail') }}" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-lg font-medium">
      Selanjutnya
    </a>
  </div>
</div>

<script>
  function toggleDropdown(id) {
    const dropdown = document.getElementById(id);
    const arrow = document.getElementById('arrow-' + id);
    dropdown.classList.toggle('hidden');
    arrow.classList.toggle('rotate-180');
  }

  function selectPayment(selected) {
    // Hapus efek dari semua pilihan
    document.querySelectorAll('.payment-option').forEach(opt => {
      opt.classList.remove('border-orange-500', 'bg-orange-50');
    });
    // Tambahkan efek ke pilihan yang diklik
    selected.classList.add('border-orange-500', 'bg-orange-50');
  }
</script>

@endsection
