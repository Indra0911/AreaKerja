@extends('publik.layouts.app')

@section('content')
    {{-- HERO SECTION --}}
    <div class="relative">
        <img src="{{ asset('img/jaba.jpeg') }}" class="w-full h-80 object-cover" alt="Pasang Lowongan">
        <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center">
            <div class="px-8 md:px-16 text-left">
                <h1 class="text-3xl md:text-4xl font-bold text-white">Pasang Lowongan</h1>
                <p class="mt-2 text-gray-200 max-w-xl">
                    Dapatkan karyawan terbaik sesuai kebutuhan perusahaan anda
                </p>
                <a href="{{ route('publik.pasang-lamaran.index') }}"
                    class="mt-4 inline-block bg-orange-500 hover:bg-orange-600 px-6 py-2 rounded text-white font-semibold shadow-lg transition">
                    Daftar Sekarang
                </a>
            </div>
        </div>
    </div>

    {{-- PAKET HARGA --}}
    <section class="py-12 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid md:grid-cols-3 gap-6">
                {{-- GOLD --}}
                <div
                    class="bg-white shadow-lg rounded-lg p-6 border-t-8 border-yellow-400 
                        transform transition duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-yellow-300/40">
                    <h3 class="text-xl font-bold text-yellow-500">GOLD</h3>
                    <p class="text-sm text-gray-500">Lebih banyak benefit</p>
                    <ul class="mt-4 space-y-2 text-gray-700">
                        <li>✔️ 30 hari iklan aktif</li>
                        <li>✔️ Prioritas tampil di atas</li>
                        <li>✔️ Bantuan pencarian kandidat</li>
                        <li>✔️ Notifikasi langsung</li>
                    </ul>
                    <a href="#"
                        class="mt-6 inline-block w-full text-center bg-yellow-500 hover:bg-yellow-600 text-white py-2 rounded-lg font-semibold">Pilih
                        Paket</a>
                </div>

                {{-- SILVER --}}
                <div
                    class="bg-white shadow-lg rounded-lg p-6 border-t-8 border-gray-400 
                        transform transition duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-gray-300/40">
                    <h3 class="text-xl font-bold text-gray-500">SILVER</h3>
                    <p class="text-sm text-gray-500">Lebih terjangkau</p>
                    <ul class="mt-4 space-y-2 text-gray-700">
                        <li>✔️ 15 hari iklan aktif</li>
                        <li>✔️ Tampil normal</li>
                        <li>✔️ Kandidat bisa melamar langsung</li>
                        <li>✔️ Notifikasi langsung</li>
                    </ul>
                    <a href="#"
                        class="mt-6 inline-block w-full text-center bg-gray-500 hover:bg-gray-600 text-white py-2 rounded-lg font-semibold">Pilih
                        Paket</a>
                </div>

                {{-- BRONZE --}}
                <div
                    class="bg-white shadow-lg rounded-lg p-6 border-t-8 border-yellow-700 
                        transform transition duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-yellow-700/40">
                    <h3 class="text-xl font-bold text-yellow-700">BRONZE</h3>
                    <p class="text-sm text-gray-500">Lebih hemat</p>
                    <ul class="mt-4 space-y-2 text-gray-700">
                        <li>✔️ 7 hari iklan aktif</li>
                        <li>✔️ Tampil normal</li>
                        <li>✔️ Notifikasi langsung</li>
                        <li>✔️ 15 hari iklan aktif</li>
                    </ul>
                    <a href="#"
                        class="mt-6 inline-block w-full text-center bg-yellow-700 hover:bg-yellow-800 text-white py-2 rounded-lg font-semibold">Pilih
                        Paket</a>
                </div>
            </div>
        </div>
    </section>


    {{-- LANGKAH - LANGKAH --}}
    <section class="py-12 bg-white">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-2xl font-bold text-yellow-500 mb-6">Langkah - Langkah</h2>
            <div class="grid md:grid-cols-4 gap-6">
                <div class="p-6 bg-orange-500 text-white rounded-lg shadow step-item">
                    <h3 class="font-bold text-2xl">01</h3>
                    <p>Buat akun perusahaan anda</p>
                </div>
                <div class="p-6 bg-yellow-400 text-white rounded-lg shadow step-item">
                    <h3 class="font-bold text-2xl">02</h3>
                    <p>Pilih paket pasang lowongan</p>
                </div>
                <div class="p-6 bg-orange-500 text-white rounded-lg shadow step-item">
                    <h3 class="font-bold text-2xl">03</h3>
                    <p>Isi detail lowongan pekerjaan</p>
                </div>
                <div class="p-6 bg-yellow-400 text-white rounded-lg shadow step-item">
                    <h3 class="font-bold text-2xl">04</h3>
                    <p>Terima kandidat sesuai kriteria</p>
                </div>
            </div>
        </div>
    </section>

    <style>
        @keyframes popUp {
            0% {
                transform: scale(1);
                box-shadow: none;
            }

            /* 30% { transform: scale(1.08) translateY(-5px); box-shadow: 0 0 25px rgb(53, 60, 1); } */
            60% {
                transform: scale(1.02);
                box-shadow: 0 0 15px rgb(200, 226, 5);
            }

            100% {
                transform: scale(1);
                box-shadow: none;
            }
        }

        .step-item.active {
            animation: popUp 1.5s ease-in-out;
        }
    </style>

    <script>
        let currentStep = 0;
        const steps = document.querySelectorAll(".step-item");

        function highlightStep() {
            steps.forEach((step, index) => {
                step.classList.remove("active");
                if (index === currentStep) {
                    step.classList.add("active");
                }
            });

            currentStep = (currentStep + 1) % steps.length;
        }

        setInterval(highlightStep, 2000); // tiap 2 detik berganti
        highlightStep();
    </script>


    {{-- KENAPA HARUS KAMI --}}
    <section class="py-12 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-2xl font-bold text-orange-500 text-center mb-2">Kenapa Harus Area Kerja ?</h2>
            <div class="w-32 h-1 bg-orange-500 mx-auto mb-8"></div>

            <div class="grid md:grid-cols-2 gap-8 items-center">
                {{-- FOTO --}}
                <div class="flex justify-center">
                    <img src="{{ asset('img/human3.png') }}" class="rounded-lg max-w-sm w-full object-cover" alt="Founder">
                </div>

                {{-- KEUNGGULAN --}}
                <div class="space-y-6">
                    <div class="flex items-start space-x-4">
                        <img src="{{ asset('icon/3.png') }}" alt="icon web" class="w-16 h-16">
                        <p class="text-orange-500 font-semibold md:text-xl leading-relaxed">
                            Website kami menjangkau ratusan perusahaan yang siap menerima ribuan pencari kerja
                        </p>
                    </div>
                    <div class="flex items-start space-x-4">
                        <img src="{{ asset('icon/2.png') }}" alt="icon social" class="w-16 h-16">
                        <p class="text-orange-500 font-semibold md:text-xl leading-relaxed">
                            Akun media social kami diikuti ratusan ribu pencari kerja serta memiliki jaringan social media
                            yang lengkap
                        </p>
                    </div>
                    <div class="flex items-start space-x-4">
                        <img src="{{ asset('icon/1.png') }}" alt="icon price" class="w-16 h-16">
                        <p class="text-orange-500 font-semibold md:text-xl leading-relaxed">
                            Harga yang ramah bagi para pencari kerja tetapi dengan keuntungan peluang yang besar
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection
