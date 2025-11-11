@extends('perusahaan.layouts.app')

@section('content')

<div class="max-w-2xl mx-auto mt-10 p-8 bg-white border border-gray-300 rounded-xl shadow-sm mb-10">
  <h2 class="text-lg font-bold text-gray-800 mb-3">Konfirmasi Terima Lamaran</h2>
  
  <p class="text-gray-600 mb-4 font-semibold">Silahkan input jadwal wawancara untuk calon kandidat</p>

  <!-- Tanggal -->
  <div class="mb-5">
    <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
    <input type="date" id="tanggal" name="tanggal" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none">
  </div>

  <!-- Waktu -->
  <div class="mb-5">
    <label for="waktu" class="block text-sm font-medium text-gray-700 mb-1">Waktu</label>
    <div class="flex gap-2">
      <select id="jam" name="jam" class="w-1/2 border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none">
        <option>00</option>
        <option>01</option>
        <option>02</option>
        <option>03</option>
        <option>04</option>
        <option>05</option>
        <option>06</option>
        <option>07</option>
        <option>08</option>
        <option>09</option>
        <option>10</option>
        <option>11</option>
        <option>12</option>
        <option>13</option>
        <option>14</option>
        <option>15</option>
        <option>16</option>
        <option>17</option>
        <option>18</option>
        <option>19</option>
        <option>20</option>
        <option>21</option>
        <option>22</option>
        <option>23</option>
      </select>

      <select id="menit" name="menit" class="w-1/2 border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none">
        <option>00</option>
        <option>15</option>
        <option>30</option>
        <option>45</option>
      </select>
    </div>
  </div>

  <!-- Tempat -->
  <div class="mb-5">
    <label for="tempat" class="block text-sm font-medium text-gray-700 mb-1">Tempat</label>
    <textarea id="tempat" name="tempat" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none">Jl. Mangga dua No. 27 RT/RW 001/003, Kecamatan Mangga, Kota Jakarta Timur, Provinsi DKI Jakarta, 13463</textarea>
  </div>

  <!-- Catatan -->
  <div class="mb-7">
    <label for="catatan" class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
    <textarea id="catatan" name="catatan" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none">Jl. Mangga dua No. 27 RT/RW 001/003, Kecamatan Mangga, Kota Jakarta Timur, Provinsi DKI Jakarta, 13463</textarea>
  </div>

  <!-- Tombol -->
  <div class="text-center">
    <a href="{{ route('perusahaan.Pelamar.lolos') }}" type="button" class="bg-orange-500 hover:bg-orange-600 text-white font-medium px-6 py-2.5 rounded-md transition">Selanjutnya</a>
  </div>
</div>

@endsection 