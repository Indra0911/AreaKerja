@extends('admin.layouts.app')
@section('content')
    @include('admin.layouts.header', ['title' => 'Data Kandidat'])

    <div class="mt-6">
        <!-- Content -->
        <div class="max-w-7xl mx-auto bg-white shadow-lg rounded-lg p-8">

            <div class="flex justify-end mb-4">
                <a href="{{ route('admin.pelamar.kandidat.index') }}" class="text-gray-400 hover:text-gray-600 text-xl">
                    ✕
                </a>
            </div>
            <!-- HEADER -->
            <div class="flex justify-between items-center border-b pb-6">
                <!-- Foto + Info -->
                <div class="flex items-center gap-6">
                    <img src="{{ asset('img/99.jpg') }}" alt="Profile" class="w-28 h-28 rounded-full object-cover">
                    <div>
                        <h1 class="text-2xl font-bold mb-1 text-orange-600">Bambang Kurnia</h1>
                        <p class="text-gray-700 text-1xl">
                            Jalan Prapatan Dalam No. 04 Rt. 47<br>
                            BALIKPAPAN KOTA, KOTA BALIKPAPAN,<br>
                            KALIMANTAN TIMUR, ID, 76111
                        </p>
                    </div>
                </div>

                <!-- Kontak -->
                <div class="flex flex-col gap-2 text-md">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-envelope text-orange-500"></i>
                        <span>bambangkurnia@gmail.com</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-phone text-orange-500"></i>
                        <span>08123456789</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-brands fa-instagram text-orange-500"></i>
                        <span>bambang_kurnia</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-brands fa-linkedin text-orange-500"></i>
                        <span>Bambang Kurnia</span>
                    </div>
                </div>
            </div>

            <!-- BODY (2 kolom) -->
            <div class="grid grid-cols-2 gap-8 mt-8 text-sm leading-relaxed">
                <!-- Kiri -->
                <div class="space-y-6">
                    <!-- Tentang Saya -->
                    <div>
                        <!-- Judul -->
                        <h2 class="text-orange-600 font-bold text-2xl mb-2">TENTANG SAYA</h2>

                        <hr class="border border-orange-500">

                        <!-- Isi teks -->
                        <p class="text-justify font-normal text-gray-800 leading-relaxed mt-3">
                            Saya adalah lulusan Teknik Informatika di Universitas Gadjah Mada
                            yang memiliki minat besar dalam pengembangan web dan aplikasi.
                            Dengan keahlian dalam Flutter untuk pengembangan aplikasi berbasis Android
                            serta PHP untuk pemrograman web, saya terus mengasah kemampuan saya di bidang teknologi.
                            Saya bercita-cita menjadi seorang programmer full-stack yang mampu mengembangkan
                            aplikasi atau website sendiri, dengan harapan dapat memberikan kontribusi positif
                            bagi masyarakat dalam menghadapi perkembangan dunia digital yang semakin pesat.
                        </p>
                    </div>

                    <!-- Skill -->
                    <div>
                        <h2 class="text-orange-600 font-bold text-2xl mb-2">KEAHLIAN & KOMPETENSI</h2>
                        <hr class="border border-orange-500">
                        <ul class="space-y-1 mt-3">
                            <li class="flex justify-between border-b pb-1">
                                <span>Laravel</span> <span>Expert</span>
                            </li>
                            <li class="flex justify-between border-b pb-1">
                                <span>PHP</span> <span>Intermediate</span>
                            </li>
                            <li class="flex justify-between border-b pb-1">
                                <span>CSS</span> <span>Intermediate</span>
                            </li>
                            <li class="flex justify-between border-b pb-1">
                                <span>JavaScript</span> <span>Expert</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Organisasi -->
                    <div>
                        <h2 class="text-orange-600 text-2xl font-bold mb-2">ORGANISASI</h2>
                        <hr class="border border-orange-500">
                        <div class="mb-3">
                            <ul class="space=y-1 mt-3">
                                <li class="flex justify-between font-semibold">
                                    <span>Jabatan - Tim Kreatif</span> <span>( 2018-2019 )</span>
                                </li>
                            </ul>
                            <h3 class="font-semibold">HIMA ILKOM UGM</h3>
                            <p class="text-gray-500">
                                Sebagai anggota tim kreatif, saya bertanggung jawab
                                dalam menghasilkan konsep kreatif untuk berbagai kegiatan
                                dan acara yang diselenggarakan oleh himpunan. saya
                                berkolaborasi dengan tim merencanakan desain visual,
                                materi promosi, serta konten media sosial yang menarik dan efektif
                                dalam menyampaikan pesan kepada anggota dan masyarakat.
                            </p>
                        </div>
                        <div class="mb-3">
                            <ul class="space=y-1 mt-3">
                                <li class="flex justify-between font-semibold">
                                    <span>Jabatan - Divisi Humas</span> <span>( 2018-2019 )</span>
                                </li>
                            </ul>
                            <h3 class="font-semibold">BEM KM UGM</h3>
                            <p class="text-gray-500">
                                Sebagai bagian Divisi Humas BEM KM UGM, saya berperan dalam menjaga komunikasi
                                yang baik antara organisasi dan mahasiswa, pihak universitas, serta masyarakat
                                umum. Tugas saya meliputi penyusunstrategi komunikasi, penyebaran informasi terkait
                                BEM melalui berbagai platform seperti media sosial, efbsite, dan publikasi langsung
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Kanan -->
                <div class="space-y-6">
                    <!-- Pengalaman Kerja -->
                    <div>
                        <h2 class="text-orange-600 text-2xl font-bold mb-2">PENGALAMAN KERJA</h2>
                        <hr class="border border-orange-500">
                        <div class="mb-3">
                            <ul class="space=y-1 mt-3">
                                <li class="flex justify-between font-semibold">
                                    <span>Jabatan - UI/UX Designer</span> <span>( 2020-2022 )</span>
                                </li>
                            </ul>
                            <h3 class="font-semibold">PT. Mega Jaya Permata</h3>
                            <p class="text-gray-500">
                                Bertanggung jawab untuk merancang antarmuka pengguna yang intuitif dan menyenangkan.
                                Saya berkolaborasi dengan tim pengembang untuk memastikan setiap elemen desain tidak
                                hanya estetis tetapi juga fungsional. Dalam pekerjaan ini, saya menggunakan tools seperti
                                Figma dan Adobe XD untuk membuat wireframes, prototipe, serta user flow yang efektif.
                            </p>
                        </div>

                        <div class="mb-3">
                            <ul class="space=y-1 mt-3">
                                <li class="flex justify-between font-semibold">
                                    <span>Jabatan - Front End Developer</span> <span>( 2022-2023 )</span>
                                </li>
                            </ul>
                            <h3 class="font-semibold">PT. Pertamina (Persero)</h3>
                            <p class="text-gray-500">
                                Bertugas untuk mengimplementasikan desain UI/UX ke dalam kode yang berfungsi
                                dengan baik di sisi klien. Saya menggunakan teknologi seperti HTML, CSS, JavaScript,
                                serta framework seperti React dan Vue.js untuk membangun antarmuka pengguna yang responsif
                                dan interaktif.
                            </p>
                        </div>

                        <div class="mb-3">
                            <ul class="space=y-1 mt-3">
                                <li class="flex justify-between font-semibold">
                                    <span>Jabatan - Back End Developer</span> <span>( 2023-2024 )</span>
                                </li>
                            </ul>
                            <h3 class="font-semibold">PT. Haryanto Group</h3>
                            <p class="text-gray-500">
                                Fokus utama saya adalah pada pengembangan dan pengelolaan server,
                                basis data, serta logika aplikasi di sisi server. Saya menggunakan bahasa
                                pemrograman seperti PHP dan Node.js untuk membangun API dan sistem back-end
                                yang handal, efisien, dan aman. Saya juga bertanggung jawab untuk memastikan
                                data yang diolah dapat diakses secara cepat dan aman oleh pengguna melalui front-end,
                                serta memastikan aplikasi dapat berkembang dengan baik seiring dengan meningkatnya
                                permintaan
                                dan penggunaan.
                            </p>
                        </div>
                    </div>

                    <!-- Pendidikan -->
                    <div>
                        <h2 class="text-orange-600 text-2xl font-bold mb-2">LATAR BELAKANG PENDIDIKAN</h2>
                        <hr class="border border-orange-500">
                        <div class="mb-3">
                            <ul class="space-y-1 mt-3">
                                <li class="flex justify-between font-semibold">
                                    <span>Universitas Gadjah Mada</span> <span>( 2018-2019 )</span>
                                </li>
                                <h3 class="font-semibold">Teknik Informatika</h3>
                            </ul>
                        </div>
                        <div class="mb-3">
                            <ul class="space-y-1 mt-3">
                                <li class="flex justify-between font-semibold">
                                    <span>Universitas Gadjah Mada</span> <span>( 2018-2019 )</span>
                                </li>
                                <h3 class="font-semibold">Teknik Informatika</h3>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center text-xs text-gray-500 mt-8 border-t pt-4">
                <div class="flex justify-center">
                    <img src="{{ asset('img/logo_aker.png') }}" alt="Logo" class="w-20 h-20">
                </div>
                <p>Copyright© BambangKurnia.com</p>
            </div>
        </div>
    @endsection
