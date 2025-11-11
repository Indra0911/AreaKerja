@extends('publik.layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="bg-white">
        <div class="relative overflow-hidden">
            <img src="{{ asset('img/bg_dafdat.jpg') }}" alt="Background" class="w-full h-80 object-cover">
            <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                <div class="text-center text-white" data-aos="zoom-in">
                    <h1 class="text-4xl font-bold mb-3">Daftar Kandidat</h1>
                    <p class="mb-4">Ikuti pelatihan terakreditasi Areakerja.com dan dapatkan pekerjaan impian anda!</p>
                    <a href="#daftar" class="bg-orange-500 hover:bg-orange-600 px-6 py-2 rounded-lg">Daftar</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefit Section -->
    <section class="bg-gradient-to-r from-orange-500 to-yellow-400 py-12">
        <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-8 items-center text-white">
            <div data-aos="fade-right">
                <h2 class="text-2xl font-bold mb-4">Benefit Menjadi Kandidat Areakerja.com</h2>
                <ul class="space-y-2">
                    <li class="flex items-center gap-2"><i data-feather="check-circle"></i> Menjadi prioritas pilihan dari perusahaan mitra Areakerja</li>
                    <li class="flex items-center gap-2"><i data-feather="check-circle"></i> Banyak perusahaan yang membuka lowongan</li>
                    <li class="flex items-center gap-2"><i data-feather="check-circle"></i> Perusahaan terpercaya berbadan hukum</li>
                    <li class="flex items-center gap-2"><i data-feather="check-circle"></i> Server terbaik & stabil</li>
                </ul>
            </div>
            <div class="flex justify-center" data-aos="fade-left">
                <img src="{{ asset('img/human1.png') }}" alt="Kandidat" class="w-80 rounded-lg shadow-lg">
            </div>
        </div>
    </section>

    <!-- Cara Daftar Section -->
    <section id="daftar" class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-6">

            <!-- Judul -->
            <h2 class="text-2xl md:text-3xl font-bold text-center mb-12" data-aos="fade-up">Cara Daftar Kandidat</h2>

            <!-- Step Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                <div class="flex justify-center" data-aos="fade-right">
                    <div class="relative">
                        <img src="{{ asset('img/human1.png') }}" alt="Daftar Kandidat"
                            class="w-72 md:w-80 rounded-3xl shadow-lg">
                        <div class="absolute -right-5 top-1/2 -translate-y-1/2 bg-orange-500 p-3 rounded-full shadow-lg">
                            <i data-feather="arrow-right" class="text-white w-5 h-5"></i>
                        </div>
                    </div>
                </div>
                <div class="space-y-6">
                    <div class="flex items-center gap-4 border-b pb-4"><span class="text-orange-500 font-bold text-xl">1</span><p>Klik <b>Daftar</b> untuk registrasi kandidat</p></div>
                    <div class="flex items-center gap-4 border-b pb-4"><span class="text-orange-500 font-bold text-xl">2</span><p>Lengkapi data yang diperlukan pada proses registrasi</p></div>
                    <div class="flex items-center gap-4 border-b pb-4"><span class="text-orange-500 font-bold text-xl">3</span><p>Tunggu pemberitahuan setelah melakukan registrasi</p></div>
                    <div class="flex items-center gap-4"><span class="text-orange-500 font-bold text-xl">4</span><p>Ikuti pelatihan sesuai prosedur Areakerja.com</p></div>
                </div>
            </div>

            <!-- Form Wizard -->
            <div x-data="formWizard()" class="relative">
                <div class="flex justify-center mt-6">
                    <button @click="openForm = true; step = 1"
                        class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-lg">
                        Daftar Sekarang
                    </button>
                </div>

                <!-- === Modal Form === -->
                <div x-show="openForm" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
                    <div class="bg-white rounded-lg shadow-lg w-96 p-6 relative">
                        <!-- Tombol Close hanya tampil kalau belum masuk status pending -->
                        <template x-if="status === ''">
                            <button @click="openForm = false" class="absolute top-3 right-3 text-gray-600 hover:text-red-500">✕</button>
                        </template>

                        <!-- STEP 1 -->
                        <div x-show="step === 1">
                            <h2 class="text-xl font-bold mb-2">Daftar Kandidat</h2>
                            <div class="h-1 w-16 bg-orange-500 mb-4"></div>
                            <div x-data="dropdownMultiSelect()">
                                <label class="block mb-2 font-semibold">Bidang yang diminati</label>
                                <div class="border rounded-lg px-3 py-2 flex flex-wrap items-center gap-2 cursor-pointer min-h-[42px]"
                                    @click="open = !open">
                                    <template x-for="(item, index) in selected" :key="index">
                                        <div class="flex items-center bg-orange-100 text-orange-700 px-2 py-1 rounded-lg text-sm">
                                            <span x-text="item"></span>
                                            <button @click.stop="remove(index)" class="ml-1 text-red-500">×</button>
                                        </div>
                                    </template>
                                    <span x-show="selected.length === 0" class="text-gray-400">Pilih Divisi</span>
                                    <div class="ml-auto"><svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></div>
                                </div>
                                <div x-show="open" @click.away="open = false" class="mt-2 border rounded-lg bg-white shadow-lg max-h-40 overflow-y-auto">
                                    <template x-for="(item, index) in options" :key="index">
                                        <label class="flex items-center px-3 py-2 hover:bg-gray-100">
                                            <input type="checkbox" class="mr-2" :value="item" @change="toggle(item)" :checked="selected.includes(item)">
                                            <span x-text="item"></span>
                                        </label>
                                    </template>
                                </div>
                            </div>
                            <div class="flex justify-between mt-6 text-orange-500 font-semibold">
                                <button @click="openForm = false" class="hover:underline">Kembali</button>
                                <button @click="step = 2" class="hover:underline">Selanjutnya</button>
                            </div>
                        </div>

                        <!-- STEP 2: Metode Pembayaran -->
                        <div x-show="step === 2">
                            <h2 class="text-xl font-bold mb-2">Metode Pembayaran</h2>
                            <div class="h-1 w-16 bg-orange-500 mb-4"></div>
                            <div class="space-y-3">
                                <template x-for="bank in ['BCA','BNI','BRI','QRIS']" :key="bank">
                                    <label class="flex items-center justify-between border rounded-lg px-3 py-2 cursor-pointer">
                                        <span x-text="bank === 'QRIS' ? 'QRIS' : 'Bank ' + bank"></span>
                                        <input type="radio" name="payment" :value="bank" x-model="payment">
                                    </label>
                                </template>
                            </div>
                            <div class="flex justify-between mt-6 text-orange-500 font-semibold">
                                <button @click="step = 1">Kembali</button>
                                <button @click="step = (payment === 'QRIS' ? 3 : 4)">Selanjutnya</button>
                            </div>
                        </div>

                        <!-- STEP 3: QRIS -->
                        <div x-show="step === 3">
                            <h2 class="text-xl font-bold mb-2">Scan QRIS</h2>
                            <div class="h-1 w-16 bg-orange-500 mb-4"></div>
                            <div class="flex justify-center my-6">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=QRIS-Payment" class="w-48 h-48">
                            </div>
                            <div class="flex justify-between mt-6 text-orange-500 font-semibold">
                                <button @click="step = 2">Kembali</button>
                                <button @click="step = 4">Selanjutnya</button>
                            </div>
                        </div>

                        <!-- STEP 4: Konfirmasi -->
                        <div x-show="step === 4">
                            <h2 class="text-xl font-bold mb-2">Konfirmasi Pembayaran</h2>
                            <div class="h-1 w-16 bg-orange-500 mb-4"></div>
                            <div class="space-y-2 text-sm">
                                <p><b>No. Transaksi:</b> 08172636283</p>
                                <p><b>Nama Pengirim:</b> Jhon Doe</p>
                                <p><b>Nama Penerima:</b> Admin Kandidat</p>
                                <p><b>Metode:</b> <span x-text="payment"></span></p>
                                <p><b>Tanggal:</b> 23-08-2025</p>
                                <p><b>Jumlah:</b> Rp 25.700.000</p>
                                <p><b>Biaya Admin:</b> Rp 2.000</p>
                                <p><b>Total:</b> Rp 25.702.000</p>
                            </div>
                            <div class="flex justify-between mt-6 text-orange-500 font-semibold">
                                <button @click="step = 2">Kembali</button>
                                <button @click="prosesPembayaran()">Selesai</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Overlay Status -->
                <template x-if="status === 'pending'">
                    <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-70 z-50">
                        <div class="bg-white p-6 rounded-lg text-center">
                            <div class="animate-spin border-4 border-orange-500 border-t-transparent rounded-full w-10 h-10 mx-auto"></div>
                            <p class="mt-4">Menunggu pembayaran...</p>
                        </div>
                    </div>
                </template>

                <template x-if="status === 'success'">
                    <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-70 z-50">
                        <div class="bg-white p-6 rounded-2xl text-center w-80 shadow-lg">
                            <div class="flex justify-center items-center w-16 h-16 mx-auto bg-orange-100 rounded-full">
                                <span class="text-orange-500 text-3xl">✔</span>
                            </div>
                            <p class="mt-4 text-lg font-semibold text-gray-800">Pembayaran Berhasil</p>
                            <button @click="status = ''; openForm = false"
                                class="mt-6 w-full bg-orange-500 text-white py-2 rounded-lg hover:bg-orange-600">
                                Selesai
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>

    <script>
        feather.replace();
        function dropdownMultiSelect() {
            return {
                open: false,
                options: ["UI/UX Designer", "Design Grafis", "UX Designer", "UX Research"],
                selected: [],
                toggle(item) {
                    if (this.selected.includes(item)) {
                        this.selected = this.selected.filter(i => i !== item);
                    } else {
                        this.selected.push(item);
                    }
                },
                remove(index) { this.selected.splice(index, 1); }
            }
        }
        function formWizard() {
            return {
                openForm: false,
                step: 1,
                payment: '',
                status: '',
                prosesPembayaran() {
                    this.step = 0;
                    this.status = 'pending';
                    setTimeout(() => { this.status = 'success'; }, 3000);
                }
            }d
        }
    </script>
@endsection

@push('styles')
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
@endpush
@push('scripts')
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>AOS.init({duration: 900, once: true});</script>
@endpush
