<!-- Sidebar -->
<aside class="w-64 h-screen bg-orange-500 text-white flex flex-col">
    <!-- Logo -->
<div class="p-4 flex items-center border-b border-orange-400 mb-9">
    <img src="{{ asset('img/logo_aker_putih.png') }}" alt="Logo" class="h-10 mr-2">
    <span class="font-bold text-2xl flex-1 text-center">areakerja.com</span>
</div>


    <!-- Menu -->
    <nav class="flex-1 p-4 space-y-6 overflow-y-auto scrollbar-thin">



        <!-- Umum -->
        <div>
            <p class="uppercase text-xs text-orange-200 mb-2">Umum</p>
            <a href="{{ route('sa.dashboard') }}"
                class="flex items-center gap-3 px-3 py-2 rounded-lg font-semibold transition transform
               hover:bg-orange-600 hover:translate-x-1 hover:shadow-lg
               {{ request()->routeIs('sa.dashboard') ? 'bg-orange-600 shadow-lg' : '' }}">
                <i data-feather="pie-chart"></i>
                Dashboard
            </a>
        </div>

        <!-- Super Admin -->
        <div>
            <p class="uppercase text-xs text-orange-200 mb-2">Super Admin</p>
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('sa.datapelamar.kandidat.index') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg transition transform
                       hover:bg-orange-600 hover:translate-x-1 hover:shadow-lg
                       {{ request()->routeIs(
                       'sa.datapelamar.kandidat.index', 'sa.datapelamar.kandidat.create', 'sa.datapelamar.kandidat.show', 'sa.datapelamar.kandidat.edit',
                       'sa.cadat.index', 'sa.cadat.create', 'sa.cadat.penentu',
                       'sa.nonkandidat.index', 'sa.nonkandidat.detail', 'sa.nonkandidat.edit', 'sa.nonkandidat.create', 'sa.nonkandidat.show',
                       ) ? 'bg-orange-600 shadow-lg' : '' }}">
                        <i data-feather="users"></i>
                        Data Pelamar
                    </a>
                </li> 
                <li>
                    <a href="{{ route('sa.dtcompeny.perusahaan.index') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg transition transform
                       hover:bg-orange-600 hover:translate-x-1 hover:shadow-lg
                       {{ request()->routeIs
                       ('sa.dtcompeny.perusahaan.index', 'sa.dtcompeny.perusahaan.detail', 'sa.dtcompeny.perusahaan.create', 'sa.dtcompeny.perusahaan.edit',
                        'sa.dtcompeny.lowongan.create', 'sa.dtcompeny.lowongan.edit', 'sa.dtcompeny.lowongan.show'
                       ) ? 'bg-orange-600 shadow-lg' : '' }}">
                        <i data-feather="briefcase"></i>
                        Data Perusahaan
                    </a>
                </li>
                <li>
                    <a href="{{ route('sa.paket-harga.index') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg transition transform
                       hover:bg-orange-600 hover:translate-x-1 hover:shadow-lg
                       {{ request()->routeIs('sa.paket-harga.index', 'sa.paket-harga.edit', 'sa.finance.riwayat.index'
                       ,'sa.finance.riwayat.showtunai', 'sa.finance.riwayat.showkoin', 'sa.finance.riwayat.showkoin', 'sa.finance.riwayat.showCash'
                       
                       ) ? 'bg-orange-600 shadow-lg' : '' }}">
                        <i data-feather="dollar-sign"></i>
                        Finance
                    </a>
                </li>
                <li>
                    <a href="{{ route('sa.akunbeku.index') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg transition transform
                       hover:bg-orange-600 hover:translate-x-1 hover:shadow-lg
                       {{ request()->routeIs('sa.akunbeku.index', 'sa.akunbeku.show') ? 'bg-orange-600 shadow-lg' : '' }}">
                        <i data-feather="lock"></i>
                        Akun Freeze
                    </a>
                </li>
                <li>
                    <a href="{{ route('sa.tipskerja.index') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg transition transform
                       hover:bg-orange-600 hover:translate-x-1 hover:shadow-lg
                       {{ request()->routeIs('sa.tipskerja.index', 'sa.tipskerja.show', 'sa.tipskerja.edit', 'sa.tipskerja.create') ? 'bg-orange-600 shadow-lg' : '' }}">
                        <i data-feather="book-open"></i>
                        Tips Kerja
                    </a>
                </li>
                <li>
                    <a href="{{ route('sa.event.index') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg transition transform
                       hover:bg-orange-600 hover:translate-x-1 hover:shadow-lg
                       {{ request()->routeIs('sa.event.index', 'sa.event.create', 'sa.event.edit', 'sa.event.show') ? 'bg-orange-600 shadow-lg' : '' }}">
                        <i data-feather="calendar"></i>
                        Event
                    </a>
                </li>
            </ul>
        </div>

        <!-- Manajemen Akun -->
        <div>
            <p class="uppercase text-xs text-orange-200 mb-2">Manajemen Akun</p>
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('sa.user.index') }}" 
                        class="flex items-center gap-3 px-3 py-2 rounded-lg transition transform
                       hover:bg-orange-600 hover:translate-x-1 hover:shadow-lg
                       {{ request()->routeIs('sa.user.index', 'sa.user.create', 'sa.user.view', 'sa.user.edit') ? 'bg-orange-600 shadow-lg' : '' }}">
                        <i data-feather="settings"></i>
                        Akun
                    </a>
                </li>
                <li>
                    <a href="{{ route('sa.sosial.index') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg transition transform
                       hover:bg-orange-600 hover:translate-x-1 hover:shadow-lg
                       {{ request()->routeIs('sa.sosial.index') ? 'bg-orange-600 shadow-lg' : '' }}">
                        <i data-feather="link"></i>
                        Link & Header
                    </a>
                </li>
                <li>
                    <a href="{{ route('sa.pengaturan.index') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg transition transform
                       hover:bg-orange-600 hover:translate-x-1 hover:shadow-lg
                       {{ request()->routeIs('sa.pengaturan.index') ? 'bg-orange-600 shadow-lg' : '' }}">
                        <i data-feather="sliders"></i>
                        Pengaturan
                    </a>
                </li>
            </ul>
        </div>

    </nav>
</aside>
