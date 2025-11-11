@extends('publik.layouts.app')
@section('content')
    <div class="max-w-7xl mx-auto px-6 py-10">
        <!-- Judul -->
        <h1 class="text-2xl font-bold mb-6">Frequently Asked Questions</h1>

        <!-- Search -->
        <div class="flex items-center mb-8">
            <input type="text" placeholder="Apa yang bisa kami bantu?"
                class=" w-80 border border-gray-300 rounded-l-lg px-4 py-2 focus:ring-2 focus:ring-orange-500 focus:outline-none">
            <button class="bg-orange-500 text-white px-6 py-2 rounded-r-lg hover:bg-orange-600 transition">Cari</button>
        </div>

        <!-- Grid FAQ -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Kolom Kiri -->
            <div class="space-y-6">
                <div>
                    <h2 class="font-semibold text-gray-900">Bagaimana Melamar Pekerjaan di Area Kerja?</h2>
                    <p class="text-gray-600 text-sm">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus
                        faucibus lectus viverra id. Lectus habitant nisl, posuere at urna ut vitae hac ultrices.
                        Commodo ridiculus augue condimentum molestie dolor, morbi luctus nullam. Malesuada eget eu
                        ultricies.</p>
                </div>
                <div>
                    <h2 class="font-semibold text-gray-900">Apa itu kandidat Area Kerja?</h2>
                    <p class="text-gray-600 text-sm">Lorem ipsum dolor sit amet, consectetur adipiscing elit. <span
                            class="text-orange-500">Viverra faucibus lectus viverra id.</span> Lectus habitant nisl,
                        posuere at urna ut vitae hac ultrices. Commodo ridiculus augue condimentum molestie dolor,
                        morbi luctus nullam. Malesuada eget eu ultricies.</p>
                </div>
                <div>
                    <h2 class="font-semibold text-gray-900">Apa itu daftar kandidat?</h2>
                    <p class="text-gray-600 text-sm">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Viverra
                        faucibus lectus viverra id. Lectus habitant nisl, posuere at urna ut vitae hac ultrices.
                        Commodo ridiculus augue condimentum molestie dolor, morbi luctus nullam. Malesuada eget eu
                        ultricies.</p>
                </div>
                <div>
                    <h2 class="font-semibold text-gray-900">Apa itu kandidat Area Kerja?</h2>
                    <p class="text-gray-600 text-sm">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Viverra
                        faucibus lectus viverra id. Lectus habitant nisl, posuere at urna ut vitae hac ultrices.
                        Commodo ridiculus augue condimentum molestie dolor, morbi luctus nullam. <span
                            class="text-orange-500">Malesuada eget eu ultricies.</span></p>
                </div>
            </div>

            <!-- Kolom Kanan -->
            <div class="space-y-6">
                <div>
                    <h2 class="font-semibold text-gray-900">Apa itu Area Kerja?</h2>
                    <p class="text-gray-600 text-sm">Lorem ipsum dolor sit amet, consectetur adipiscing elit. <span
                            class="text-orange-500">Viverra faucibus lectus viverra id.</span> Lectus habitant nisl,
                        posuere at urna ut vitae hac ultrices. Commodo ridiculus augue condimentum molestie dolor,
                        morbi luctus nullam. Malesuada eget eu ultricies.</p>
                </div>
                <div>
                    <h2 class="font-semibold text-gray-900">Bagaimana cara melamar kerja lewat Areakerja.com ?</h2>
                    <p class="text-gray-600 text-sm">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus
                        faucibus lectus viverra id. Lectus habitant nisl, posuere at urna ut vitae hac ultrices.
                        Commodo ridiculus augue condimentum molestie dolor, morbi luctus nullam. Malesuada eget eu
                        ultricies.</p>
                </div>
                <div>
                    <h2 class="font-semibold text-gray-900">Bagaimana cara mengganti sandi?</h2>
                    <p class="text-gray-600 text-sm">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Viverra
                        faucibus lectus viverra id. Lectus habitant nisl, posuere at urna ut vitae hac ultrices.
                        Commodo ridiculus augue condimentum molestie dolor, morbi luctus nullam. Malesuada eget eu
                        ultricies.</p>
                </div>
                <div>
                    <h2 class="font-semibold text-gray-900">Bagaimana cara melamar kerja lewat Areakerja.com ?</h2>
                    <p class="text-gray-600 text-sm">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Lectus
                        habitant nisl, posuere at urna ut vitae hac ultrices. Commodo ridiculus augue condimentum
                        molestie dolor, morbi luctus nullam. <span class="text-orange-500">Malesuada eget eu
                            ultricies.</span></p>
                </div>
            </div>
        </div>

        <!-- Tombol -->
        <div class="flex justify-center mt-10">
            <button
                class="bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 transition flex items-center gap-2">
                Lihat semua FAQ
                <span class="text-lg">➜</span>
            </button>
        </div>
    </div>
@endsection
