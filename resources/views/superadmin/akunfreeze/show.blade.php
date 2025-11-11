@extends('superadmin.layouts.app')

@section('title', 'Detail Akun')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Akun Freeze'])

<div class="p-6">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-xl font-bold">Detail Akun</h1>
        <a href="{{ route('sa.akunbeku.index') }}" class="text-blue-600 hover:text-blue-800">
            <i data-feather="arrow-left"></i> Kembali
        </a>
    </div>

    <!-- User Profile Card -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="flex flex-col items-center">
            <!-- Avatar -->
            <div class="w-24 h-24 rounded-full bg-gray-200 mb-4 overflow-hidden">
                @if($user->detail_info && $user->detail_info->img_profile)
                    <img src="{{ asset('storage/' . $user->detail_info->img_profile) }}" 
                         alt="{{ $user->username }}" class="w-full h-full object-cover">
                @else
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->username) }}&background=4f46e5&color=fff&size=96" 
                         alt="{{ $user->username }}" class="w-full h-full object-cover">
                @endif
            </div>
            
            <!-- Action Buttons -->
            <div class="flex space-x-3 mb-6">
                @if($user->status == 'nonaktif')
                    <form action="{{ route('sa.akunbeku.unfreeze', $user->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                            Unbanned
                        </button>
                    </form>
                @else
                    <button onclick="openFreezeModal({{ $user->id }}, '{{ $user->username }}')" 
                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                        Banned
                    </button>
                @endif
                <button onclick="openDeleteModal({{ $user->id }}, '{{ $user->username }}')" 
                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                    Hapus Akun
                </button>
            </div>
            
            <!-- Status Message -->
            <div class="w-full bg-gray-100 rounded-lg p-4 mb-4">
                <p class="text-gray-700">
                    @if($user->status == 'nonaktif')
                        Akun telah di nonaktifkan karena: {{ $user->alasan_freeze_akun }}
                    @else
                        Akun aktif
                    @endif
                </p>
            </div>
            
            <!-- User Information -->
            <div class="w-full space-y-3">
                <div class="flex justify-between border-b pb-2">
                    <span class="text-gray-500">Username:</span>
                    <span class="font-medium">{{ $user->username }}</span>
                </div>
                <div class="flex justify-between border-b pb-2">
                    <span class="text-gray-500">Email:</span>
                    <span class="font-medium">{{ $user->email }}</span>
                </div>
                
                <!-- Role-specific information -->
                @if($user->role == 'pelamar' && $user->detail_info)
                    <div class="flex justify-between border-b pb-2">
                        <span class="text-gray-500">Nama Lengkap:</span>
                        <span class="font-medium">{{ $user->detail_info->nama_pelamar }}</span>
                    </div>
                    <div class="flex justify-between border-b pb-2">
                        <span class="text-gray-500">Telepon:</span>
                        <span class="font-medium">{{ $user->detail_info->teleponPelamar ?: '-' }}</span>
                    </div>
                @elseif($user->role == 'perusahaan' && $user->detail_info)
                    <div class="flex justify-between border-b pb-2">
                        <span class="text-gray-500">Nama Perusahaan:</span>
                        <span class="font-medium">{{ $user->detail_info->namaPerusahaan }}</span>
                    </div>
                    <div class="flex justify-between border-b pb-2">
                        <span class="text-gray-500">Telepon:</span>
                        <span class="font-medium">{{ $user->detail_info->teleponPerusahaan ?: '-' }}</span>
                    </div>
                @elseif($user->role == 'finance' && $user->detail_info)
                    <div class="flex justify-between border-b pb-2">
                        <span class="text-gray-500">Nama Lengkap:</span>
                        <span class="font-medium">{{ $user->detail_info->nama_lengkap }}</span>
                    </div>
                @elseif($user->role == 'superadmin' && $user->detail_info)
                    <div class="flex justify-between border-b pb-2">
                        <span class="text-gray-500">Nama Lengkap:</span>
                        <span class="font-medium">{{ $user->detail_info->nama_lengkap }}</span>
                    </div>
                @endif
                
                <div class="flex justify-between border-b pb-2">
                    <span class="text-gray-500">Alamat:</span>
                    <span class="font-medium">{{ $user->alamat }}</span>
                </div>
            </div>
            
            <!-- Large Empty Box -->
            <div class="w-full h-48 bg-gray-100 rounded-lg mt-6"></div>
        </div>
    </div>

</div>

<!-- Freeze Modal -->
<div id="freezeModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center">
    <div class="bg-white rounded-lg shadow-lg p-6 w-96">
        <h3 class="text-lg font-semibold mb-4">Bekukan Akun</h3>
        <form id="freezeForm" action="" method="POST">
            @csrf
            <input type="hidden" id="userId" name="user_id">
            <div class="mb-4">
                <p class="mb-2">Anda akan membekukan akun: <strong id="usernameDisplay"></strong></p>
                <label for="alasan_freeze_akun" class="block text-sm font-medium text-gray-700 mb-1">Alasan Pembekuan</label>
                <textarea id="alasan_freeze_akun" name="alasan_freeze_akun" rows="3" 
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:outline-none" required></textarea>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeFreezeModal()" 
                    class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition">Batal</button>
                <button type="submit" 
                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">Bekukan</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center">
    <div class="bg-white rounded-lg shadow-lg p-6 w-96">
        <div class="flex justify-center mb-4">
            <img src="{{ asset('icon/danger.png') }}" alt="Danger Icon" class="w-16 h-16">
        </div>
        <h3 class="text-lg font-semibold text-center mb-2">Konfirmasi Hapus</h3>
        <p class="text-center mb-6">Yakin akan menghapus akun <strong id="deleteUsername"></strong>?</p>
        <div class="flex justify-center space-x-4">
            <button onclick="closeDeleteModal()" 
                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">Tidak</button>
            <form id="deleteForm" method="POST">
                @csrf
                <input type="hidden" name="_method" value="DELETE">
                <button type="submit" 
                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">Ya</button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        feather.replace();
    });

    function openFreezeModal(userId, username) {
        document.getElementById('userId').value = userId;
        document.getElementById('usernameDisplay').textContent = username;
        document.getElementById('freezeForm').action = `/superadmin/akunbeku/${userId}/freeze`;
        document.getElementById('freezeModal').classList.remove('hidden');
        document.getElementById('freezeModal').classList.add('flex');
    }

    function closeFreezeModal() {
        document.getElementById('freezeModal').classList.add('hidden');
        document.getElementById('freezeModal').classList.remove('flex');
        document.getElementById('alasan_freeze_akun').value = '';
    }

    function openDeleteModal(userId, username) {
        document.getElementById('deleteUsername').textContent = username;
        document.getElementById('deleteForm').action = `/superadmin/akunbeku/${userId}`;
        document.getElementById('deleteModal').classList.remove('hidden');
        document.getElementById('deleteModal').classList.add('flex');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
        document.getElementById('deleteModal').classList.remove('flex');
    }
</script>
@endpush
@endsection