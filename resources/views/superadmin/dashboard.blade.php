@extends('superadmin.layouts.app')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Dashboard'])

    <div class="p-2 mt-6">
        <!-- Dashboard Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-lg shadow-md border">
                <h3 class="text-sm text-gray-600">Pelamar</h3>
                <p class="text-2xl font-bold mt-2">{{ $pelamarCount }} 
                    <span class="{{ $pelamarGrowth >= 0 ? 'text-green-600' : 'text-red-600' }} text-sm font-medium">
                        {{ $pelamarGrowth >= 0 ? '+' : '' }}{{ $pelamarGrowth }}%
                    </span>
                </p>
                <a href="{{ route('sa.datapelamar.kandidat.index') }}" class="text-sm text-green-600 hover:underline mt-2 inline-block">Lihat Detail &gt;</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md border">
                <h3 class="text-sm text-gray-600">Perusahaan</h3>
                <p class="text-2xl font-bold mt-2">{{ $perusahaanCount }} 
                    <span class="{{ $perusahaanGrowth >= 0 ? 'text-green-600' : 'text-red-600' }} text-sm font-medium">
                        {{ $perusahaanGrowth >= 0 ? '+' : '' }}{{ $perusahaanGrowth }}%
                    </span>
                </p>
                <a href="{{ route('sa.dtcompeny.perusahaan.index') }}" class="text-sm text-green-600 hover:underline mt-2 inline-block">Lihat Detail &gt;</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md border">
                <h3 class="text-sm text-gray-600">Admin</h3>
                <p class="text-2xl font-bold mt-2">{{ $adminCount }} 
                    <span class="{{ $adminGrowth >= 0 ? 'text-green-600' : 'text-red-600' }} text-sm font-medium">
                        {{ $adminGrowth >= 0 ? '+' : '' }}{{ $adminGrowth }}%
                    </span>
                </p>
                <a href="{{ route('sa.user.index') }}" class="text-sm text-green-600 hover:underline mt-2 inline-block">Lihat Detail &gt;</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md border">
                <h3 class="text-sm text-gray-600">Super Admin</h3>
                <p class="text-2xl font-bold mt-2">{{ $superAdminCount }} 
                    <span class="{{ $superAdminGrowth >= 0 ? 'text-green-600' : 'text-red-600' }} text-sm font-medium">
                        {{ $superAdminGrowth >= 0 ? '+' : '' }}{{ $superAdminGrowth }}%
                    </span>
                </p>
                <a href="{{ route('sa.user.index') }}" class="text-sm text-green-600 hover:underline mt-2 inline-block">Lihat Detail &gt;</a>
            </div>
        </div>
        
        <!-- Statistik Tambahan -->
        <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Statistik Kategori Pelamar -->
            <div class="bg-white p-6 rounded-lg shadow-md border">
                <h3 class="text-lg font-semibold mb-4">Statistik Kategori Pelamar</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Pelamar</span>
                        <span class="font-medium">{{ $kategoriStats['pelamar'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Calon Kandidat</span>
                        <span class="font-medium">{{ $kategoriStats['calon kandidat'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Kandidat Aktif</span>
                        <span class="font-medium">{{ $kategoriStats['kandidat aktif'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Kandidat Nonaktif</span>
                        <span class="font-medium">{{ $kategoriStats['kandidat nonaktif'] ?? 0 }}</span>
                    </div>
                </div>
                <div class="mt-4 flex justify-between">
                    <a href="{{ route('sa.cadat.index') }}" class="text-sm text-green-600 hover:underline">Calon Kandidat &gt;</a>
                    <a href="{{ route('sa.datapelamar.kandidat.index') }}" class="text-sm text-green-600 hover:underline">Kandidat &gt;</a>
                    <a href="{{ route('sa.nonkandidat.index') }}" class="text-sm text-green-600 hover:underline">Non Kandidat &gt;</a>
                </div>
            </div>
            
            <!-- Statistik Status Pengguna -->
            <div class="bg-white p-6 rounded-lg shadow-md border">
                <h3 class="text-lg font-semibold mb-4">Statistik Status Pengguna</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Aktif</span>
                        <span class="font-medium text-green-600">{{ $userStats['aktif'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Nonaktif</span>
                        <span class="font-medium text-red-600">{{ $userStats['nonaktif'] ?? 0 }}</span>
                    </div>
                </div>
                <div class="mt-4 text-right">
                    <a href="{{ route('sa.user.index') }}" class="text-sm text-green-600 hover:underline">Lihat Semua &gt;</a>
                </div>
            </div>
        </div>
        
        <!-- Tabel Pelamar dan Perusahaan Baru -->
        <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-lg shadow-md border">
                <h3 class="text-lg font-semibold mb-4">Pelamar Baru</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Daftar</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($pelamarBaru as $pelamar)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $pelamar->nama_pelamar }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $pelamar->user->email ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        @if($pelamar->kategori == 'pelamar') bg-gray-100 text-gray-800
                                        @elseif($pelamar->kategori == 'calon kandidat') bg-blue-100 text-blue-800
                                        @elseif($pelamar->kategori == 'kandidat aktif') bg-green-100 text-green-800
                                        @else bg-red-100 text-red-800
                                        @endif">
                                        {{ ucfirst($pelamar->kategori) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $pelamar->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">Tidak ada data pelamar baru</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 flex justify-between">
                    <a href="{{ route('sa.cadat.index') }}" class="text-sm text-green-600 hover:underline">Calon Kandidat &gt;</a>
                    <a href="{{ route('sa.datapelamar.kandidat.index') }}" class="text-sm text-green-600 hover:underline">Kandidat &gt;</a>
                    <a href="{{ route('sa.nonkandidat.index') }}" class="text-sm text-green-600 hover:underline">Non Kandidat &gt;</a>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-md border">
                <h3 class="text-lg font-semibold mb-4">Perusahaan Baru</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($perusahaanBaru as $perusahaan)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $perusahaan->namaPerusahaan }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $perusahaan->user->email ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $perusahaan->jenisPerusahaan }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ optional($perusahaan->user)->isActive() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ optional($perusahaan->user)->isActive() ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">Tidak ada data perusahaan baru</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 text-right">
                    <a href="{{ route('sa.dtcompeny.perusahaan.index') }}" class="text-sm text-green-600 hover:underline">Lihat Semua &gt;</a>
                </div>
            </div>
        </div>
        
        <!-- Quick Access Menu -->
        <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <a href="{{ route('sa.paket-harga.index') }}" class="bg-white p-6 rounded-lg shadow-md border hover:shadow-lg transition-shadow">
                <h3 class="text-lg font-semibold mb-2">Paket Harga</h3>
                <p class="text-gray-600 text-sm">Kelola paket harga untuk pelanggan</p>
            </a>
            
            <a href="{{ route('sa.finance.riwayat.index') }}" class="bg-white p-6 rounded-lg shadow-md border hover:shadow-lg transition-shadow">
                <h3 class="text-lg font-semibold mb-2">Riwayat Transaksi</h3>
                <p class="text-gray-600 text-sm">Lihat riwayat pembayaran dan transaksi</p>
            </a>
            
            <a href="{{ route('sa.akunbeku.index') }}" class="bg-white p-6 rounded-lg shadow-md border hover:shadow-lg transition-shadow">
                <h3 class="text-lg font-semibold mb-2">Akun Beku</h3>
                <p class="text-gray-600 text-sm">Kelola akun yang dibekukan</p>
            </a>
            
            <a href="{{ route('sa.tipskerja.index') }}" class="bg-white p-6 rounded-lg shadow-md border hover:shadow-lg transition-shadow">
                <h3 class="text-lg font-semibold mb-2">Tips Kerja</h3>
                <p class="text-gray-600 text-sm">Kelola konten tips kerja</p>
            </a>
            
            <a href="{{ route('sa.event.index') }}" class="bg-white p-6 rounded-lg shadow-md border hover:shadow-lg transition-shadow">
                <h3 class="text-lg font-semibold mb-2">Event</h3>
                <p class="text-gray-600 text-sm">Kelola event dan kegiatan</p>
            </a>
            
            <a href="{{ route('sa.pengaturan.index') }}" class="bg-white p-6 rounded-lg shadow-md border hover:shadow-lg transition-shadow">
                <h3 class="text-lg font-semibold mb-2">Pengaturan</h3>
                <p class="text-gray-600 text-sm">Atur pengaturan sistem</p>
            </a>
        </div>
    </div>

    <!-- Tambahkan Alpine.js -->
    <script src="//unpkg.com/alpinejs" defer></script>
@endsection