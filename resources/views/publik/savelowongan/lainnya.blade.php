@extends('publik.layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6">

    {{-- Kolom Kiri (Detail Lowongan) --}}
    <div class="md:col-span-2 bg-white rounded-xl shadow-md p-6 space-y-6">

        {{-- Judul & Perusahaan --}}
        <div class="flex items-start space-x-4">
            <img src="{{ asset('img/logo_sevenInc.webp') }}" alt="Logo" class="w-16 h-16 object-contain">
            <div>
                <h1 class="text-2xl font-semibold">UI/UX Designer</h1>
                <p class="text-gray-600">Seven Inc.</p>
                <p class="text-gray-500">Yogyakarta</p>
                <span class="block mt-2 text-lg font-semibold text-green-600">
                    Rp. 7.000.000 – Rp. 10.000.000 per bulan
                </span>

                {{-- Tombol Aksi --}}
                <div class="flex space-x-3 mt-3">
                    <button class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">Terima</button>
                    <button class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">Tolak</button>
                </div>
            </div>
        </div>

        {{-- Detail Lowongan --}}
        <div>
            <h2 class="text-lg font-semibold mb-2">Detail Lowongan</h2>
            <div class="flex items-center space-x-3 text-gray-600">
                <i class="fas fa-briefcase"></i>
                <span class="bg-gray-100 px-3 py-1 rounded text-sm">Full Time</span>
            </div>
        </div>

        {{-- Lokasi --}}
        <div>
            <h2 class="text-lg font-semibold mb-2">Lokasi</h2>
            <div class="flex items-center space-x-3 text-gray-600">
                <i class="fas fa-map-marker-alt"></i>
                <span>Jakarta</span>
            </div>
        </div>

        {{-- Deskripsi Lowongan --}}
        <div>
            <h2 class="text-lg font-semibold mb-2">Deskripsi Lowongan</h2>
            <h3 class="font-semibold">Requirements</h3>
            <ul class="list-disc ml-5 text-gray-600 space-y-1">
                <li>Terbukti 2 tahun pengalaman sebagai Designer UX / UI.</li>
                <li>Portofolio yang terbukti dari proyek desain grafis yang terkait dengan aplikasi web atau mobile.</li>
                <li>Kemampuan untuk merancang mockup menggunakan HTML & CSS.</li>
                <li>Pemahaman yang baik tentang tren desain dan keterampilan komunikasi yang kuat.</li>
                <li>Kreatif, inovatif, detail-oriented, dan mampu bekerja dalam tim.</li>
            </ul>
        </div>

        {{-- Responsibilities --}}
        <div>
            <h3 class="font-semibold mb-2">Responsibilities</h3>
            <ul class="list-disc ml-5 text-gray-600 space-y-1">
                <li>Menganalisis dan memahami kebutuhan pengguna.</li>
                <li>Mengembangkan desain wireframe, prototipe, dan mockup.</li>
                <li>Berkoordinasi dengan tim developer untuk implementasi desain.</li>
                <li>Membuat dokumentasi desain yang jelas.</li>
                <li>Memastikan konsistensi desain di seluruh platform.</li>
            </ul>
        </div>
    </div>

    {{-- Kolom Kanan (Lowongan Lainnya) --}}
    <div class="space-y-4">
        <h2 class="text-lg font-semibold flex justify-between items-center">
            Lowongan Seven Inc Lainnya
            <a href="#" class="text-sm text-red-500 hover:underline">Lihat Semua</a>
        </h2>

        @for ($i = 0; $i < 4; $i++)
            <a href="{{ url('/lowongan/'.$i) }}" 
               class="block bg-white rounded-lg shadow-md p-4 hover:shadow-lg transition">
                <div class="flex items-start space-x-3">
                    <img src="{{ asset('img/logo_sevenInc.webp') }}" alt="Logo" class="w-12 h-12 object-contain">
                    <div>
                        <p class="text-sm text-gray-500">Seven Inc</p>
                        <h2 class="text-md font-semibold text-blue-600">Lead Graphic Designer – WFH</h2>
                        <p class="text-gray-600 text-sm">Yogyakarta</p>
                        <span class="inline-block mt-2 text-sm bg-gray-100 text-gray-700 px-3 py-1 rounded">
                            Rp. 6.000.000 – Rp. 9.000.000
                        </span>
                    </div>
                </div>
                <div class="text-sm text-gray-500 mt-2">Aktif 3 jam lalu</div>
            </a>
        @endfor
    </div>
</div>
@endsection
