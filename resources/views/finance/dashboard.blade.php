@extends('finance.layouts.app')
@section('content')
    <main class="flex-1 overflow-y-auto" x-data="{ showLogout: false }">
        <!-- Header -->
        <div class="flex justify-between items-center p-2 border-b bg-transparan">
            <h1 class="text-2xl font-bold">Dashboard</h1>
            <div class="flex items-center space-x-4">

                <!-- Notifikasi -->
                <style>
                    @keyframes ring {
                        0% { transform: rotate(0); }
                        15% { transform: rotate(15deg); }
                        30% { transform: rotate(-15deg); }
                        45% { transform: rotate(10deg); }
                        60% { transform: rotate(-10deg); }
                        75% { transform: rotate(5deg); }
                        100% { transform: rotate(0); }
                    }
                    .ring-hover:hover {
                        animation: ring 0.6s ease-in-out;
                        transform-origin: top center;
                    }
                </style>

                <div class="relative">
                    <i id="notifBell" data-feather="bell" class="w-6 h-6 text-gray-700 ring-hover cursor-pointer"></i>
                    <span
                        class="absolute -top-2 -right-2 bg-red-600 text-white text-xs font-bold px-1.5 py-0.5 rounded-full">7</span>
                </div>

                <!-- File suara -->
                <audio id="bellSound" preload="auto">
                    <source src="{{ asset('sounds/timer.mp3') }}" type="audio/mpeg">
                </audio>

                <script>
                    document.addEventListener("DOMContentLoaded", () => {
                        const bell = document.getElementById('notifBell');
                        const sound = document.getElementById('bellSound');

                        if (bell && sound) {
                            bell.addEventListener('mouseenter', () => {
                                sound.currentTime = 0;
                                sound.play().catch(err => console.log("Play gagal:", err));
                            });
                        }
                    });
                </script>

                <!-- Kartu Profil Mini -->
                <div
                    class="flex items-center gap-2 border border-orange-500 px-3 py-2 rounded-lg shadow-sm hover:shadow-md transition">
                    <img src="{{ asset('img/logo_sevenInc.webp') }}" alt="logo" class="w-10 h-10">
                    <div>
                        <p class="font-semibold text-sm">Seven Inc</p>
                        <p class="text-xs text-gray-500">financeseven@gmail.com</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik -->
        <div class="grid grid-cols-2 gap-4 p-6">
            <div class="bg-orange-500 text-white p-6 rounded-lg shadow flex items-center justify-between">
                <div>
                    <p class="text-sm">Total Omset</p>
                    <p class="text-2xl font-bold">Rp. 2.000.000</p>
                </div>
                <i data-feather="credit-card" class="w-10 h-10"></i>
            </div>
            <div class="bg-orange-500 text-white p-6 rounded-lg shadow flex items-center justify-between">
                <div>
                    <p class="text-sm">Total Transaksi Koin</p>
                    <p class="text-2xl font-bold">40.000</p>
                </div>
                <div class="w-12 h-12 bg-orange rounded-full flex items-center justify-center">
                    <img src="{{ asset('icon/koin-1.png') }}" alt="Koin" class="w-10 h-10">
                </div>
            </div>
        </div>

        <!-- Riwayat Transaksi -->
        <div class="space-y-6 p-6">
            <div class="bg-white rounded-lg shadow">
                <div class="bg-orange-500 text-white font-semibold px-4 py-2 rounded-t-lg">
                    Riwayat Transaksi Koin Terbaru
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left">
                        <thead>
                            <tr class="bg-orange-100">
                                <th class="px-4 py-2">No.</th>
                                <th class="px-4 py-2">No. Referensi</th>
                                <th class="px-4 py-2">Pesanan</th>
                                <th class="px-4 py-2">Dari</th>
                                <th class="px-4 py-2">Sumber Dana</th>
                                <th class="px-4 py-2">Tanggal</th>
                                <th class="px-4 py-2">Koin</th>
                                <th class="px-4 py-2">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b">
                                <td class="px-4 py-2">1</td>
                                <td class="px-4 py-2">991773498331</td>
                                <td class="px-4 py-2">Open CV</td>
                                <td class="px-4 py-2">AppleCorp.</td>
                                <td class="px-4 py-2">Koin Areakerja</td>
                                <td class="px-4 py-2">17 Juni 2024</td>
                                <td class="px-4 py-2">10 Koin</td>
                                <td class="px-4 py-2 text-red-500 font-semibold">Gagal</td>
                            </tr>
                            <tr class="border-b">
                                <td class="px-4 py-2">2</td>
                                <td class="px-4 py-2">991773498331</td>
                                <td class="px-4 py-2">Open CV</td>
                                <td class="px-4 py-2">AppleCorp.</td>
                                <td class="px-4 py-2">Koin Areakerja</td>
                                <td class="px-4 py-2">17 Juni 2024</td>
                                <td class="px-4 py-2">10 Koin</td>
                                <td class="px-4 py-2 text-green-600 font-semibold">Sukses</td>
                            </tr>
                            <tr class="border-b">
                                <td class="px-4 py-2">2</td>
                                <td class="px-4 py-2">991773498331</td>
                                <td class="px-4 py-2">Open CV</td>
                                <td class="px-4 py-2">AppleCorp.</td>
                                <td class="px-4 py-2">Koin Areakerja</td>
                                <td class="px-4 py-2">17 Juni 2024</td>
                                <td class="px-4 py-2">10 Koin</td>
                                <td class="px-4 py-2 text-green-600 font-semibold">Sukses</td>
                            </tr>
                            <tr class="border-b">
                                <td class="px-4 py-2">2</td>
                                <td class="px-4 py-2">991773498331</td>
                                <td class="px-4 py-2">Open CV</td>
                                <td class="px-4 py-2">AppleCorp.</td>
                                <td class="px-4 py-2">Koin Areakerja</td>
                                <td class="px-4 py-2">17 Juni 2024</td>
                                <td class="px-4 py-2">10 Koin</td>
                                <td class="px-4 py-2 text-green-600 font-semibold">Sukses</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Table kedua -->
            <div class="bg-white rounded-lg shadow">
                <div class="bg-orange-500 text-white font-semibold px-4 py-2 rounded-t-lg">
                    Riwayat Transaksi Koin Terbaru
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left">
                        <thead>
                            <tr class="bg-orange-100">
                                <th class="px-4 py-2">No.</th>
                                <th class="px-4 py-2">No. Referensi</th>
                                <th class="px-4 py-2">Pesanan</th>
                                <th class="px-4 py-2">Dari</th>
                                <th class="px-4 py-2">Sumber Dana</th>
                                <th class="px-4 py-2">Tanggal</th>
                                <th class="px-4 py-2">Koin</th>
                                <th class="px-4 py-2">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b">
                                <td class="px-4 py-2">1</td>
                                <td class="px-4 py-2">991773498331</td>
                                <td class="px-4 py-2">Open CV</td>
                                <td class="px-4 py-2">AppleCorp.</td>
                                <td class="px-4 py-2">Koin Areakerja</td>
                                <td class="px-4 py-2">17 Juni 2024</td>
                                <td class="px-4 py-2">10 Koin</td>
                                <td class="px-4 py-2 text-green-600 font-semibold">Sukses</td>
                            </tr>
                            <tr class="border-b">
                                <td class="px-4 py-2">1</td>
                                <td class="px-4 py-2">991773498331</td>
                                <td class="px-4 py-2">Open CV</td>
                                <td class="px-4 py-2">AppleCorp.</td>
                                <td class="px-4 py-2">Koin Areakerja</td>
                                <td class="px-4 py-2">17 Juni 2024</td>
                                <td class="px-4 py-2">10 Koin</td>
                                <td class="px-4 py-2 text-green-600 font-semibold">Sukses</td>
                            </tr>
                            <tr class="border-b">
                                <td class="px-4 py-2">1</td>
                                <td class="px-4 py-2">991773498331</td>
                                <td class="px-4 py-2">Open CV</td>
                                <td class="px-4 py-2">AppleCorp.</td>
                                <td class="px-4 py-2">Koin Areakerja</td>
                                <td class="px-4 py-2">17 Juni 2024</td>
                                <td class="px-4 py-2">10 Koin</td>
                                <td class="px-4 py-2 text-green-600 font-semibold">Sukses</td>
                            </tr>
                            <tr class="border-b">
                                <td class="px-4 py-2">1</td>
                                <td class="px-4 py-2">991773498331</td>
                                <td class="px-4 py-2">Open CV</td>
                                <td class="px-4 py-2">AppleCorp.</td>
                                <td class="px-4 py-2">Koin Areakerja</td>
                                <td class="px-4 py-2">17 Juni 2024</td>
                                <td class="px-4 py-2">10 Koin</td>
                                <td class="px-4 py-2 text-red-600 font-semibold">Gagal</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Popup Konfirmasi Keluar -->
        <div x-show="showLogout" x-transition
            class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">

            <div class="bg-white rounded-xl shadow-lg p-8 max-w-sm text-center relative">
                <h2 class="text-lg font-bold mb-2">Konfimasi Keluar</h2>
                <p class="text-gray-600 mb-6">Apakah anda yakin ingin keluar</p>

                <div class="flex justify-center gap-4">
                    <a href="{{ route('finance.login') }}"
                        class="px-4 py-2 bg-green-500 text-white rounded-full hover:bg-green-600">
                        Keluar
                    </a>
                    <button @click="showLogout = false"
                        class="px-4 py-2 bg-red-500 text-white rounded-full hover:bg-red-600">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </main>

    <!-- Script trigger untuk tombol sidebar Keluar -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const keluarBtn = document.querySelector('.sidebar-keluar'); 
            if (keluarBtn) {
                keluarBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    document.querySelector('main').__x.$data.showLogout = true;
                });
            }
        });
    </script>
@endsection
