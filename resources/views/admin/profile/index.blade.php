@extends('admin.layouts.app')
@section('content')
@include('admin.layouts.header', ['title' => 'Profile'])

    <div class="p-6">

        <!-- Card -->
        <div class="bg-white border border-gray-400 rounded-xl p-6 shadow-sm">

            <!-- Profile Info -->
            <div class="flex items-center gap-4 mb-6">
                <img src="{{ $admin && $admin->img_profile && $admin->img_profile !== 'non-profil.jpg'
                    ? asset('storage/' . $admin->img_profile)
                    : asset('img/non-profil.jpg') }}"
                    alt="Profile" class="w-16 h-16 rounded-full object-cover">
                <div>
                    <p class="font-medium">{{ optional($admin->user)->username ?? 'Admin' }}</p>
                    <p class="text-sm text-gray-500">{{ optional($admin->user)->email ?? '' }}</p>
                </div>
            </div>


            <!-- Form -->
            <form class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium mb-1">Email</label>
                        <input type="email" value="{{ $admin->user->email ?? '' }}"
                            class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:ring focus:ring-gray-300 focus:outline-none"
                            disabled>
                    </div>

                    <!-- Username -->
                    <div>
                        <label class="block text-sm font-medium mb-1">Username</label>
                        <input type="text" value="{{ $admin->user->username ?? 'Admin' }}"
                            class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:ring focus:ring-gray-300 focus:outline-none"
                            disabled>
                    </div>
                </div>

                <!-- Nama Lengkap -->
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
                    <input type="text"
                        class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:ring focus:ring-gray-300 focus:outline-none"
                        value="{{ $admin->nama_lengkap ?? '-' }}" disabled>
                </div>

                <!-- Provinsi, Kota, dan Kecamatan -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Provinsi</label>
                        <input type="text" value="{{ $admin->provinsi ?? '-' }}"
                            class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:ring focus:ring-gray-300 focus:outline-none"
                            disabled>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Kota/Kabupaten</label>
                        <input type="text" value="{{ $admin->kota ?? '-' }}"
                            class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:ring focus:ring-gray-300 focus:outline-none"
                            disabled>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Kecamatan</label>
                        <input type="text" value="{{ $admin->kecamatan ?? '-' }}"
                            class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:ring focus:ring-gray-300 focus:outline-none"
                            disabled>
                    </div>
                </div>

                <!-- Desa dan Kode Pos -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Desa</label>
                        <input type="text" value="{{ $admin->desa ?? '-' }}"
                            class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:ring focus:ring-gray-300 focus:outline-none"
                            disabled>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Kode Pos</label>
                        <input type="text" value="{{ $admin->kode_pos ?? '-' }}"
                            class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:ring focus:ring-gray-300 focus:outline-none"
                            disabled>
                    </div>
                </div>

                <!-- Detail Lainnya -->
                <div>
                    <label class="block text-sm font-medium mb-1">Detail Lainnya</label>
                    <input type="text" value="{{ $admin->detail_alamat ?? '-' }}"
                        class="w-full border border-gray-400 rounded-lg px-3 py-2 focus:ring focus:ring-gray-300 focus:outline-none"
                        disabled>
                </div>

                <!-- Button -->
                <div class="flex justify-center pt-4">
                    <a href="{{ route('admin.profile.edit', $admin->id) }}"
                        class="w-32 bg-gray-700 text-white text-center font-medium px-4 py-2 rounded-lg hover:bg-gray-800 transition">
                        Edit
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
