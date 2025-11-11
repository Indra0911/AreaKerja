@extends('perusahaan.layouts.app')

@section('content')

<div class="max-w-4xl mx-auto p-8 bg-white rounded-2xl shadow mt-10 mb-20">
  <h2 class="text-2xl font-bold text-gray-800 mb-6">Top Up Koin</h2>

  <!-- Pilihan Paket -->
  <div id="coinOptions" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 mb-8">

    <div class="coin-card border rounded-xl overflow-hidden shadow hover:shadow-lg transition cursor-pointer">
      <div class="p-4 text-center">
        <img src="/icon/koin-3.png" class="mx-auto w-12 h-12 mb-2">
        <p class="font-bold text-orange-600 text-lg">1.000</p>
      </div>
      <div class="bg-orange-500 text-white text-sm font-medium py-2 text-center">
        Rp 500.000
      </div>
    </div>

    <div class="coin-card border rounded-xl overflow-hidden shadow hover:shadow-lg transition cursor-pointer">
      <div class="p-4 text-center">
        <img src="/icon/koin-2.png" class="mx-auto w-12 h-12 mb-2">
        <p class="font-bold text-orange-600 text-lg">100</p>
      </div>
      <div class="bg-orange-500 text-white text-sm font-medium py-2 text-center">
        Rp 100.000
      </div>
    </div>

    <div class="coin-card border rounded-xl overflow-hidden shadow hover:shadow-lg transition cursor-pointer">
      <div class="p-4 text-center">
        <img src="/icon/koin-1.png" class="mx-auto w-12 h-12 mb-2">
        <p class="font-bold text-orange-600 text-lg">10</p>
      </div>
      <div class="bg-orange-500 text-white text-sm font-medium py-2 text-center">
        Rp 10.000
      </div>
    </div>

    <div class="coin-card border rounded-xl overflow-hidden shadow hover:shadow-lg transition cursor-pointer">
      <div class="p-4 text-center">
        <img src="/icon/koin-4.png" class="mx-auto w-12 h-12 mb-2">
        <p class="font-bold text-orange-600 text-lg">10.000</p>
      </div>
      <div class="bg-orange-500 text-white text-sm font-medium py-2 text-center">
        Rp 1.000.000
      </div>
    </div>

    <div class="coin-card border rounded-xl overflow-hidden shadow hover:shadow-lg transition cursor-pointer">
      <div class="p-4 text-center">
        <img src="/icon/koin-5.png" class="mx-auto w-12 h-12 mb-2">
        <p class="font-bold text-orange-600 text-lg">100.000</p>
      </div>
      <div class="bg-orange-500 text-white text-sm font-medium py-2 text-center">
        Rp 1.500.000
      </div>
    </div>

    <div class="coin-card border rounded-xl overflow-hidden shadow hover:shadow-lg transition cursor-pointer">
      <div class="p-4 text-center">
        <img src="/icon/koin-6.png" class="mx-auto w-12 h-12 mb-2">
        <p class="font-bold text-orange-600 text-lg">1.000.000</p>
      </div>
      <div class="bg-orange-500 text-white text-sm font-medium py-2 text-center">
        Rp 2.000.000
      </div>
    </div>
  </div>

  <!-- Tombol Konfirmasi -->
  <div class="text-right">
    <a href="{{ route('perusahaan.Koin.metode') }}" 
       id="confirmBtn"
       class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-lg font-medium opacity-50 pointer-events-none transition">
      Konfirmasi
    </a>
  </div>
</div>

<!-- SCRIPT PILIHAN -->
<script>
  const cards = document.querySelectorAll('.coin-card');
  const confirmBtn = document.getElementById('confirmBtn');

  cards.forEach(card => {
    card.addEventListener('click', () => {
      // Hilangkan aktif di semua
      cards.forEach(c => c.classList.remove('selected'));

      // Tambahkan aktif di yang diklik
      card.classList.add('selected');

      // Aktifkan tombol konfirmasi
      confirmBtn.classList.remove('opacity-50', 'pointer-events-none');
    });
  });
</script>

<!-- STYLE EFEK PILIHAN -->
<style>
  .coin-card {
    transition: all 0.25s ease;
  }

  .coin-card.selected {
    border: 2px solid #ff9500; /* orange-500 */
    box-shadow: 0 0 12px rgb(255, 123, 0);
    transform: scale(1.05);
  }
</style>

@endsection
