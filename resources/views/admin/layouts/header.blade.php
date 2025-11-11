<!-- Header -->
<div class="flex justify-between items-center p-4 border-b bg-transparent">
    <h1 class="text-2xl font-bold">{{ $title ?? 'Dashboard' }}</h1>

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
            <button id="dropdownButton" class="flex items-center">
                <i id="notifBell" data-feather="bell" class="text-gray-700 text-xl ring-hover cursor-pointer"></i>
                <span
                    class="absolute -top-2 -right-2 bg-red-600 text-white text-xs font-bold px-1.5 py-0.5 rounded-full">7</span>
            </button>

            <div id="dropdownNotif"
                class="hidden absolute right-0 mt-2 w-80 bg-white border border-gray-200 rounded-md shadow-lg z-50">
                <div class="border border-b">
                    <div class="flex justify-between items-center p-4">
                        <h3 class="font-bold text-xl">Notifikasi</h3>

                        <button id="lihatSemua" class="text-black font-semibold text-md">Lihat semua</button>
                    </div>
                </div>
                <!-- List Notifikasi -->
                <div id="notifList" class="max-h-80 overflow-y-auto">
                    <div class="flex items-start space-x-3 p-2 border-l-2 border-black hover:bg-gray-50">
                        <img src="{{ asset('img/logo_seveninc.webp') }}" class="w-8 h-8 rounded-full">
                        <div class="flex-1">
                            <p class="text-sm">Dana anda akan dikembalikan setelah selesai pelatihan.</p>
                            <span class="text-xs text-gray-500">2 Jam lalu</span>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3 p-2 border-l-2 border-black hover:bg-gray-50">
                        <img src="{{ asset('img/logo_seveninc.webp') }}" class="w-8 h-8 rounded-full">
                        <div class="flex-1">
                            <p class="text-sm">Selamat! Anda terdaftar sebagai kandidat. Cek email anda.</p>
                            <span class="text-xs text-gray-500">3 Jam lalu</span>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3 p-2 border-l-2 border-black hover:bg-gray-50">
                        <img src="{{ asset('img/logo_seveninc.webp') }}" class="w-8 h-8 rounded-full">
                        <div class="flex-1">
                            <p class="text-sm">Selamat! Anda terdaftar sebagai kandidat. Cek email anda.</p>
                            <span class="text-xs text-gray-500">3 Jam lalu</span>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3 p-2 border-l-2 border-black hover:bg-gray-50">
                        <img src="{{ asset('img/logo_seveninc.webp') }}" class="w-8 h-8 rounded-full">
                        <div class="flex-1">
                            <p class="text-sm">Selamat! Anda terdaftar sebagai kandidat. Cek email anda.</p>
                            <span class="text-xs text-gray-500">3 Jam lalu</span>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3 p-2 border-l-2 border-black hover:bg-gray-50">
                        <img src="{{ asset('img/logo_seveninc.webp') }}" class="w-8 h-8 rounded-full">
                        <div class="flex-1">
                            <p class="text-sm">Selamat! Anda terdaftar sebagai kandidat. Cek email anda.</p>
                            <span class="text-xs text-gray-500">3 Jam lalu</span>
                        </div>
                    </div>

                    <!-- Tambah item lain sesuai kebutuhan -->
                </div>

                <!-- Footer -->
                <div class="flex justify-end font-semibold items-center p-3 border-t">
                    <button class="text-sm flex items-center space-x-1">
                        <i class="fa-solid fa-check-double text-blue-600"></i>
                        <span class="text-black">Tandai Baca</span>
                    </button>
                </div>
            </div>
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

        <!-- Profil Mini -->
        <div class="flex items-center gap-2 border border-gray-400 px-3 py-2 rounded-lg shadow-sm">
            <img src="{{ $admin && $admin->img_profile && $admin->img_profile !== 'non-profil.jpg'
                ? asset('storage/' . $admin->img_profile)
                : asset('img/non-profil.jpg') }}"
                alt="Profile" class="w-10 h-10 rounded-full">
            <div>
                <p class="font-semibold text-sm">{{ Auth::user()->username ?? 'Admin' }}</p>
                <p class="text-xs text-gray-500">{{ Auth::user()->email ?? '' }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Script Dropdown Notif -->
<script>
    const dropdownButton = document.getElementById("dropdownButton");
    const dropdownNotif = document.getElementById("dropdownNotif");
    const lihatSemuaBtn = document.getElementById("lihatSemua");
    const notifList = document.getElementById("notifList").children;

    let expanded = false;

    // Toggle dropdown
    dropdownButton.addEventListener("click", () => {
        dropdownNotif.classList.toggle("hidden");
    });

    // Klik di luar menutup dropdown
    window.addEventListener("click", function(e) {
        if (!dropdownButton.contains(e.target) && !dropdownNotif.contains(e.target)) {
            dropdownNotif.classList.add("hidden");
        }
    });

    // Default hanya 2 notif
    function setDefaultNotif() {
        for (let i = 0; i < notifList.length; i++) {
            notifList[i].classList.toggle("hidden", i >= 2);
        }
        lihatSemuaBtn.textContent = "Lihat Semua";
        expanded = false;
    }
    setDefaultNotif();

    // Tombol lihat semua / tampilkan semua
    lihatSemuaBtn.addEventListener("click", () => {
        if (!expanded) {
            for (let i = 0; i < notifList.length; i++) {
                notifList[i].classList.remove("hidden");
            }
            lihatSemuaBtn.textContent = "Sembunyikan";
            expanded = true;
        } else {
            setDefaultNotif();
        }
    });
</script>