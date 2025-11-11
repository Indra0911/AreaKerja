<footer class="bg-orange-500 text-white mt-auto w-full">
    <div class="px-6 py-10 grid grid-cols-1 md:grid-cols-3 gap-8 container mx-auto">

        <!-- Kolom 1: Logo + Deskripsi -->
        <div>
            <div class="flex items-center space-x-2 mb-4">
                <img src="{{ asset('img/logo_aker_putih.png') }}" alt="Logo" class="h-12">
                <span class="font-bold text-xl">areakerja.com</span>
            </div>
            <p class="text-sm">
                Lamar Pekerjaan Kamu – Dengan waktu dan langkah yang cepat
            </p>
        </div>

        <!-- Kolom 2: Kategori -->
        <div>
            <h3 class="font-semibold text-lg mb-4">Kategori</h3>
            <ul class="space-y-2 text-sm">
                <li><a href="{{ route('publik.home') }}" class="hover:underline">Beranda</a></li>
                <li><a href="{{route('publik.tips.tipsKerja')}}" class="hover:underline">Tips Kerja</a></li>
                <ul>
                    <li>
                      <a href="#" id="provinsiLink" class="hover:underline">Provinsi Lainnya</a>
                    </li>
                  </ul>
                <li><a href="{{route('publik.pasang-lamaran.index')}}" class="hover:underline">Pasang Lowongan</a></li>
            </ul>
        </div>

        <!-- Kolom 3: Kontak Kami -->
        <div>
            <h3 class="font-semibold text-lg mb-4">Kontak Kami</h3>
            <form action="#" method="POST" class="flex">
                <input type="email" name="email" placeholder="Email address"
                    class="px-3 py-2 rounded-l-md text-gray-800 w-full focus:outline-none">
                <button type="submit" class="bg-black text-white px-4 rounded-r-md">
                    Submit
                </button>
            </form>
        </div> 
    </div>

    <!-- Garis pembatas -->
    <div class="border-t border-white/30 mt-6"></div>

    <!-- Bagian bawah -->
    <div class="px-6 py-6 flex flex-col md:flex-row items-center justify-between container mx-auto">
        <p class="text-sm">Get ease in applying for your dream job</p>

        <!-- Sosial Media -->
        <div class="flex space-x-4 mt-4 md:mt-0">
            @foreach($socialLinks as $link)
                @if($link->link)
                    @php
                        $url = $link->link;

                        // Tambahkan domain otomatis kalau user cuma isi username
                        switch (strtolower($link->nama)) {
                            case 'facebook':
                                if (!str_starts_with($url, 'http')) $url = 'https://facebook.com/' . ltrim($url, '/');
                                break;
                            case 'instagram':
                                if (!str_starts_with($url, 'http')) $url = 'https://instagram.com/' . ltrim($url, '/');
                                break;
                            case 'twitter':
                                if (!str_starts_with($url, 'http')) $url = 'https://twitter.com/' . ltrim($url, '/');
                                break;
                            case 'linkedin':
                                if (!str_starts_with($url, 'http')) $url = 'https://linkedin.com/in/' . ltrim($url, '/');
                                break;
                        }
                    @endphp

                    <a href="{{ $url }}" target="_blank"
                    class="p-2 border border-white/50 rounded hover:bg-white hover:text-orange-500">
                        @switch(strtolower($link->nama))
                            @case('facebook') <i class="fab fa-facebook-f"></i> @break
                            @case('instagram') <i class="fab fa-instagram"></i> @break
                            @case('twitter') <i class="fab fa-twitter"></i> @break
                            @case('linkedin') <i class="fab fa-linkedin-in"></i> @break
                        @endswitch
                    </a>
                @endif
            @endforeach
        </div>



        <p class="text-sm mt-4 md:mt-0">Copyright © {{ date('Y') }} areakerja.com</p>
    </div>
</footer>


<!-- Feather Icons -->
<script src="https://unpkg.com/feather-icons"></script>
<script>
    feather.replace();
</script>
