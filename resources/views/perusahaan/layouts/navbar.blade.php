<nav class="bg-white border-b border-gray-600">
    <div class="container mx-auto px-6 py-3 flex justify-between items-center">

        <!-- Logo -->
        <div class="flex items-center space-x-2">
            <img src="{{ asset('img/logo_aker.png') }}" alt="Logo" class="h-8">
            <span class="font-bold text-orange-500 text-lg">areakerja.com</span>
        </div>

        <!-- Menu Utama -->
        <ul class="hidden md:flex space-x-6 font-medium text-gray-700">
            <li><a href="{{ route('perusahaan.berlangganan.index') }}" class="{{ Route::is('perusahaan.berlangganan.*') ? 'text-orange-500 font-bold border-b-2 border-orange-500 pb-1' : 'hover:text-orange-500' }}">Berlangganan</a></li>
            <li><a href="{{ route('perusahaan.talent_hunter.index') }}" class="{{ Route::is('perusahaan.talent_hunter.*') ? 'text-orange-500 font-bold border-b-2 border-orange-500 pb-1' : 'hover:text-orange-500' }}">Talent Hunter</a></li>
            <li><a href="{{ route('perusahaan.kandidat.index') }}" class="{{ Route::is('perusahaan.kandidat.*') ? 'text-orange-500 font-bold border-b-2 border-orange-500 pb-1' : 'hover:text-orange-500' }}">Kandidat</a></li>
            <li><a href="{{ route('perusahaan.pasang_lowongan.index') }}" class="{{ Route::is('perusahaan.pasang_lowongan.*') ? 'text-orange-500 font-bold border-b-2 border-orange-500 pb-1' : 'hover:text-orange-500' }}">Pasang Lowongan</a></li>
            <li><a href="{{ route('perusahaan.event.index') }}" class="{{ Route::is('perusahaan.event.*') ? 'text-orange-500 font-bold border-b-2 border-orange-500 pb-1' : 'hover:text-orange-500' }}">Event</a></li>
        </ul>

        <!-- Bagian Kanan -->
        <div class="flex items-center space-x-6">

            <!-- 🔔 Notifikasi -->
            <div class="relative">
                <button id="notifBellBtn" class="relative focus:outline-none ring-hover">
                    <i data-feather="bell" class="text-orange-700 text-2xl"></i>
                    <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs font-bold px-1.5 py-0.5 rounded-full">3</span>
                </button>

                <!-- Popup Notifikasi -->
                <div id="notifPopup" class="hidden absolute right-0 mt-3 w-72 bg-white rounded-xl shadow-lg z-50 overflow-hidden">
                    <div class="flex justify-between items-center px-4 py-3 border-b">
                        <h3 class="font-bold text-gray-900">Notifikasi</h3>
                        <a href="#" class="text-sm font-medium text-orange-500 hover:underline">Lihat semua</a>
                    </div>

                    <div class="divide-y">
                        <a href="#" class="flex items-start space-x-3 px-4 py-3 border-l-4 border-orange-500 hover:bg-gray-50">
                            <img src="{{ asset('img/logo_aker.png') }}" class="w-6 h-6 mt-1" alt="icon">
                            <div class="flex-1 text-sm text-gray-700">
                                Kandidat anda telah siap
                                <div class="text-xs text-gray-400 mt-0.5">2 Jam lalu</div>
                            </div>
                        </a>
                        <a href="#" class="flex items-start space-x-3 px-4 py-3 border-l-4 border-orange-500 hover:bg-gray-50">
                            <span class="w-6 h-6 flex items-center justify-center">
                                <img src="https://img.icons8.com/fluency/48/money.png" class="w-6 h-6" alt="money">
                            </span>
                            <div class="flex-1 text-sm text-gray-700">
                                Anda telah melakukan Top Up Koin AK sebesar 1000
                                <div class="text-xs text-gray-400 mt-0.5">3 Jam lalu</div>
                            </div>
                        </a>
                        <a href="{{ route('perusahaan.transaksi.index') }}" class="flex items-start space-x-3 px-4 py-3 border-l-4 border-orange-500 hover:bg-gray-50">
                            <span class="w-6 h-6 flex items-center justify-center">
                                <img src="https://img.icons8.com/fluency/48/clock.png" class="w-6 h-6" alt="timer">
                            </span>
                            <div class="flex-1 text-sm text-gray-700">
                                Selesaikan transaksi sebelum estimasi habis sebesar
                                <span class="font-semibold text-gray-900">Rp 502.000,-</span>
                                <div class="text-xs text-gray-400 mt-0.5">3 Jam lalu</div>
                            </div>
                        </a>
                    </div>

                    <div class="px-4 py-3 text-center border-t">
                        <button class="text-sm font-medium text-gray-600 hover:text-orange-500">✓ Tandai Baca</button>
                    </div>
                </div>
            </div>

            <!-- 👤 Profil Perusahaan -->
            <div class="relative inline-block text-left">
                <button id="openProfileBtn" class="bg-orange-500 text-white px-4 py-2 rounded-lg font-semibold">
                 Pengaturan
                </button>


                <!-- Popup Profil -->
                <div id="profilePopup" class="hidden absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-lg z-50">
                    <div class="p-4 border-b text-center">
                        <img 
                            src="{{ isset($perusahaan) && $perusahaan->img_profile 
                                ? asset('storage/'.$perusahaan->img_profile) 
                                : asset('img/blank.png') }}" 
                            alt="Foto Profil"
                            class="mx-auto rounded-full w-20 h-20 object-cover"
                            />

                        <h3 class="font-semibold text-gray-800 mt-2">
                            {{ $perusahaan->namaPerusahaan ?? 'Nama Perusahaan' }}
                        </h3>
                        <p class="text-sm text-gray-500">
                            {{ $perusahaan->user->email ?? '-' }}
                        </p>

                    </div>

                    <div class="p-3 space-y-2 text-sm">
                        <a href="{{ route('perusahaan.profil.index') }}" class="menu-item flex items-center space-x-2 rounded-lg px-3 py-2 {{ Route::is('perusahaan.profil.*') ? 'bg-orange-50 text-orange-500 font-semibold' : 'hover:bg-orange-50 hover:text-orange-500' }}">
                            <i class="fa-solid fa-user-tie"></i><span>Profil Perusahaan</span>
                        </a>
                        <a href="{{ route('perusahaan.Koin.index') }}" class="menu-item flex items-center space-x-2 rounded-lg px-3 py-2 hover:bg-orange-50 hover:text-orange-500">
                            <i class="fa-solid fa-coins"></i><span>Koin Area Kerja</span>
                        </a>
                        <a href="{{ route('perusahaan.Pelamar.index') }}" class="menu-item flex items-center space-x-2 rounded-lg px-3 py-2 hover:bg-orange-50 hover:text-orange-500">
                            <i class="fa-solid fa-users"></i><span>Pelamar</span>
                        </a>
                        <a href="{{ route('perusahaan.pengaturan.index1') }}" class="menu-item flex items-center space-x-2 rounded-lg px-3 py-2 hover:bg-orange-50 hover:text-orange-500">
                            <i class="fa-solid fa-screwdriver-wrench"></i><span>Pengaturan</span>
                        </a>
                    </div>

                    <div class="p-3">
                        <form action="#" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-orange-500 text-white py-2 rounded-lg hover:bg-orange-600 transition">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Script Icon & Popup -->
<script src="https://unpkg.com/feather-icons"></script>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        feather.replace();

        const notifBtn = document.getElementById('notifBellBtn');
        const notifPopup = document.getElementById('notifPopup');
        const openBtn = document.getElementById('openProfileBtn');
        const popup = document.getElementById('profilePopup');

        notifBtn.addEventListener('click', e => {
            e.stopPropagation();
            notifPopup.classList.toggle('hidden');
        });

        openBtn.addEventListener('click', e => {
            e.stopPropagation();
            popup.classList.toggle('hidden');
        });

        window.addEventListener('click', e => {
            if (!notifPopup.contains(e.target) && !notifBtn.contains(e.target)) notifPopup.classList.add('hidden');
            if (!popup.contains(e.target) && !openBtn.contains(e.target)) popup.classList.add('hidden');
        });
    });
</script>
