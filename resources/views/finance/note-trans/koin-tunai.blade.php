@extends('finance.layouts.app')

@section('content')
    <main class="flex-1 overflow-y-auto p-4 space-y-6" x-data="{ showDetail: false, detail: {} }" x-init="$watch('showDetail', val => { if (val) feather.replace(); })">

        <!-- Header -->
        <div class="flex justify-between items-center p-2 border-b">
            <h1 class="text-2xl font-bold">Catatan Transaksi</h1>
            <div class="flex items-center space-x-4">
                <!-- Notifikasi -->
                <style>
                    @keyframes ring {
                        0% {
                            transform: rotate(0);
                        }

                        15% {
                            transform: rotate(15deg);
                        }

                        30% {
                            transform: rotate(-15deg);
                        }

                        45% {
                            transform: rotate(10deg);
                        }

                        60% {
                            transform: rotate(-10deg);
                        }

                        75% {
                            transform: rotate(5deg);
                        }

                        100% {
                            transform: rotate(0);
                        }
                    }

                    .ring-hover:hover {
                        animation: ring 0.6s ease-in-out;
                        transform-origin: top center;
                    }
                </style>
                <div class="relative">
                    <i data-feather="bell" class="w-6 h-6 text-gray-700 ring-hover"></i>
                    <span
                        class="absolute -top-2 -right-2 bg-red-600 text-white text-xs font-bold px-1.5 py-0.5 rounded-full">3</span>
                </div>
                <!-- Profil -->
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

        {{-- Riwayat Tunai --}}
        <div class="rounded-lg overflow-hidden">
            <h2 class="px-4 py-2 text-2xl font-semibold text-gray-700">Riwayat Tunai</h2>
            <div class="bg-white shadow-md rounded-lg">
                <table class="w-full border-collapse text-sm">
                    <thead>
                        <tr class="bg-orange-500 text-white">
                            <th class="px-3 py-2">No</th>
                            <th class="px-3 py-2">No. Referensi</th>
                            <th class="px-3 py-2">Jenis</th>
                            <th class="px-3 py-2">Dari</th>
                            <th class="px-3 py-2">Sumber Dana</th>
                            <th class="px-3 py-2">Total</th>
                            <th class="px-3 py-2">Detail</th>
                            <th class="px-3 py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for ($i = 1; $i <= 6; $i++)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-3 py-2 text-center">{{ $i }}</td>
                                <td class="px-3 py-2 text-center">081789873683</td>
                                <td class="px-3 py-2 text-center">Open CV</td>
                                <td class="px-3 py-2 text-center">Seven Inc</td>
                                <td class="px-3 py-2 text-center">Koin AreaKerja</td>
                                <td class="px-3 py-2 text-center">Rp. 1.000.000</td>
                                <td class="px-3 py-2 text-center text-orange-500">
                                    <button
                                        @click="detail={
                            ref:'081789873683',
                            status:'Berhasil',
                            jenis:'Open CV',
                            pengirim:'Seven Inc',
                            penerima:'Area Kerja',
                            metode:'BCA',
                            tanggal:'25 Juni 12:30 WIB',
                            nominal:'Rp. 1.000.000',
                            admin:'Rp. 2.500',
                            total:'Rp. 1.002.500'
                            }; showDetail=true"
                                        class="hover:text-orange-600">
                                        <i data-feather="file-text" class="w-5 h-5"></i>
                                    </button>
                                </td>
                                <td class="px-3 py-2 text-green-600 font-semibold">Sukses</td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Riwayat Koin --}}
        <div class="rounded-lg overflow-hidden">
            <h2 class="px-4 py-2 text-2xl font-semibold text-gray-700">Riwayat Koin</h2>
            <div class="bg-white shadow-md rounded-lg">
                <table class="w-full border-collapse text-sm">
                    <thead>
                        <tr class="bg-orange-500 text-white">
                            <th class="px-3 py-2">No</th>
                            <th class="px-3 py-2">No. Referensi</th>
                            <th class="px-3 py-2">Pesanan</th>
                            <th class="px-3 py-2">Dari</th>
                            <th class="px-3 py-2">Sumber Dana</th>
                            <th class="px-3 py-2">Total Koin</th>
                            <th class="px-3 py-2">Detail</th>
                            <th class="px-3 py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for ($i = 1; $i <= 6; $i++)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-3 py-2 text-center">{{ $i }}</td>
                                <td class="px-3 py-2 text-center">09123456789</td>
                                <td class="px-3 py-2 text-center">Paket Koin</td>
                                <td class="px-3 py-2 text-center">AppleCorp.</td>
                                <td class="px-3 py-2 text-center">Koin AreaKerja</td>
                                <td class="px-3 py-2 text-center">10 Koin</td>
                                <td class="px-3 py-2 text-center text-orange-500">
                                    <button
                                        @click="detail={
                              ref:'09123456789',
                              status:'Berhasil',
                              jenis:'Paket Koin',
                              pengirim:'AppleCorp.',
                              penerima:'Area Kerja',
                              metode:'BCA',
                              tanggal:'26 Juni 15:00 WIB',
                              nominal:'10 Koin',
                              admin:'Rp. 0',
                              total:'10 Koin'
                            }; showDetail=true"
                                        class="hover:text-orange-600">
                                        <i data-feather="file-text" class="w-5 h-5"></i>
                                    </button>
                                </td>
                                <td class="px-3 py-2 text-green-600 font-semibold">Sukses</td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Detail -->
        <div x-show="showDetail" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-90" @click.self="showDetail=false"
            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">

            <!-- Kontainer Modal -->
            <div class="bg-white w-full max-w-md rounded-xl shadow-lg relative overflow-hidden">

                <!-- Tombol Close -->
                <button class="absolute top-3 right-3 text-gray-500 hover:text-gray-700" @click="showDetail=false">
                    <i data-feather="x" class="w-6 h-6"></i>
                </button>

                <!-- Isi Modal -->
                <div class="px-6 py-6 text-center space-y-6">

                    <!-- Icon Sukses -->
                    <div class="flex justify-center">
                        <div class="bg-orange-100 rounded-full p-4">
                            <i data-feather="check" class="w-10 h-10 text-orange-500"></i>
                        </div>
                    </div>

                    <h3 class="text-xl font-bold">Top Up Berhasil</h3>

                    <!-- Detail Transaksi -->
                    <div class="text-sm space-y-3 text-left">
                        <template
                            x-for="(val, key) in { 
                    'No. Transaksi': detail.ref, 
                    'Status': detail.status, 
                    'Jenis Transaksi': detail.jenis, 
                    'Nama Pengirim': detail.pengirim, 
                    'Nama Penerima': detail.penerima, 
                    'Metode Pembayaran': detail.metode, 
                    'Tgl/Waktu': detail.tanggal, 
                    'Nominal': detail.nominal, 
                    'Biaya Admin': detail.admin 
                }"
                            :key="key">
                            <div class="flex justify-between items-center">
                                <span class="font-semibold" x-text="key"></span>
                                <span
                                    :class="key === 'Status' ?
                                        'px-3 py-0.5 rounded-full text-white text-xs font-semibold bg-orange-500' : ''"
                                    x-text="val"></span>
                            </div>
                        </template>

                        <!-- Garis Pembatas -->
                        <hr class="border-dashed my-2">

                        <div class="flex justify-between font-bold">
                            <span>Total Pembayaran</span>
                            <span x-text="detail.total"></span>
                        </div>
                    </div>

                    <!-- Footer / Logo -->
                    <div class="pt-2 pb-4">
                        <img src="{{ asset('img/logo_sevenInc.webp') }}" alt="logo" class="mx-auto w-12">
                        <p class="text-xs text-gray-400">Copyright ©2024 areakerja.com</p>
                    </div>
                </div>
            </div>
        </div>


    </main>
@endsection
