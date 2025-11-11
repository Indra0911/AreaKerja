@extends('perusahaan.layouts.app')

@section('content')
<div class="font-sans bg-white min-h-screen py-10">
    <div class="container mx-auto px-4 space-y-6">

        <!-- Tanggal -->
        <p class="text-sm text-gray-500">25 Juni 2024</p>

        <!-- Gambar -->
        <div class="rounded-xl overflow-hidden shadow">
            <img src="/img/bg_dafdat.jpg" 
                 alt="Seminar" 
                 class="w-full h-72 object-cover">
        </div>

        <!-- Judul & Deskripsi -->
        <div class="space-y-4">
            <h2 class="text-2xl font-bold text-gray-800">Seminar Pekerja</h2>
            <p class="text-gray-600 leading-relaxed">
                Seminar kerja memberikan sejumlah manfaat yang signifikan. 
                Salah satu keuntungannya adalah akses langsung ke talenta potensial, 
                di mana perusahaan dapat mengidentifikasi mahasiswa berbakat yang mungkin cocok untuk direkrut. 
                Selain itu, program seperti ini dapat meningkatkan brand awareness dan membangun reputasi positif 
                di kalangan mahasiswa sebagai tempat kerja yang menarik.
            </p>
        </div>

        <!-- Detail Acara -->
        <div class="space-y-2 text-gray-700">
            <h3 class="font-semibold text-lg">Detail acara :</h3>
            <p>📅 Waktu: <span class="font-medium">20 Agustus 2024 (10.00 – 18.00) WIB</span></p>
            <p>📍 Lokasi: <span class="font-medium">Kantor Seven INC, Bantul, Yogyakarta</span></p>
        </div>

        <!-- Daftar Kegiatan -->
        <div class="space-y-4">
            <h3 class="font-semibold text-lg">Daftar kegiatan:</h3>
            <div class="border-2 border-orange-700 rounded-lg overflow-hidden">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-orange-400">
                            <th class="px-4 py-2 border-b">Waktu</th>
                            <th class="px-4 py-2 border-b">Acara</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr>
                            <td class="px-4 py-2">07.00–08.30</td>
                            <td class="px-4 py-2">Pembukaan</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">08.30–09.00</td>
                            <td class="px-4 py-2">Sambutan</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">09.00–11.30</td>
                            <td class="px-4 py-2">Materi 1</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">11.30–13.00</td>
                            <td class="px-4 py-2">Istirahat Makan Siang</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">13.00–15.00</td>
                            <td class="px-4 py-2">Materi 2</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">15.30–16.30</td>
                            <td class="px-4 py-2">Doorprize</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2">16.30–18.00</td>
                            <td class="px-4 py-2">Penutupan</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tombol -->
        <div class="flex justify-center">
            <a href="{{ route('perusahaan.event.index') }}"
            class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-md shadow">
                    Mend aftar
            </a>        
       </div>
    </div>
</div>


@endsection
