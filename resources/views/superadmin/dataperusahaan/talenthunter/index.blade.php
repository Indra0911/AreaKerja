@extends('superadmin.layouts.app')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Talent Hunter'])

    <div class="p-6 mt-6 bg-gray-100 min-h-screen">

        <!-- Notifikasi -->
        @if(session('success'))
            <div id="notification-success" class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-md flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="ml-auto text-green-500 hover:text-green-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div id="notification-error" class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative shadow-md flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                </svg>
                <span>{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="ml-auto text-red-500 hover:text-red-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
        @endif

        <!-- Action Bar + Search -->
        <div class="flex justify-between items-center mb-4">
            <!-- Kiri: Tombol Aksi -->
            <div class="flex space-x-2">
                <!-- Tombol Tambah -->
                <a href="{{ route('sa.dtcompeny.talenthunter.create') }}"
                    class="bg-orange-500 text-white w-10 h-10 flex items-center justify-center rounded hover:bg-orange-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </a>

                <!-- Tombol Filter -->
                <a href="{{ route('sa.dtcompeny.talenthunter.index', ['filter' => true]) }}"
                    class="border-2 border-orange-500 text-orange-500 bg-white w-10 h-10 flex items-center justify-center rounded hover:bg-orange-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L14 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 018 21v-7.586L3.293 6.707A1 1 0 013 6V4z" />
                    </svg>
                </a>

                <!-- Dropdown Kandidat -->
                <div class="relative">
                    <button onclick="toggleDropdown()"
                        class="bg-orange-500 text-white px-5 h-10 rounded flex items-center space-x-2 hover:bg-orange-600">
                        <span>Talent Hunter</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Isi Dropdown -->
                    <div id="dropdownMenu" class="hidden absolute mt-2 w-40 bg-white shadow rounded z-10">
                        <a href="{{ route('sa.dtcompeny.perusahaan.index') }}"
                            class="block px-4 py-2 hover:bg-gray-100">Perusahaan</a>
                        <a href="{{ route('sa.dtcompeny.recruit.index') }}"
                            class="block px-4 py-2 hover:bg-gray-100">Recruitment</a>
                        <a href="{{ route('sa.dtcompeny.talenthunter.index') }}"
                            class="block px-4 py-2 hover:bg-gray-100">Talent Hunter</a>
                        <a href="{{ route('sa.dtcompeny.perusahaan.panggilan.index') }}"
                            class="block px-4 py-2 hover:bg-gray-100">Panggilan</a>
                    </div>
                </div>
            </div>

            <!-- Kanan: Search -->
            <form action="{{ route('sa.dtcompeny.talenthunter.index') }}" method="GET" class="flex gap-2">
                <div class="relative">
                    <input type="text" name="search" placeholder="nama perusahaan ..."
                        value="{{ request('search') }}"
                        class="border rounded-lg pl-10 pr-3 py-2 text-sm w-64 focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-4 h-4 absolute left-3 top-3 text-gray-400 pointer-events-none" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z" />
                    </svg>
                </div>
                <button type="submit" class="bg-orange-500 hover:bg-orange-600 transition text-white px-4 py-2 rounded-lg shadow">
                    Cari
                </button>
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white border border-orange-500 overflow-x-auto shadow rounded-lg px-6 py-6">
            <table class="w-full text-sm text-center border-collapse">
                <thead class="bg-white text-black">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Nama Perusahaan</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Telephon</th>
                        <th class="px-4 py-3">Alamat</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($talentHunters as $talentHunter)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-4 py-3">{{ str_pad($talentHunter->id, 6, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-4 py-3">{{ optional($talentHunter->perusahaan)->namaPerusahaan ?? '-' }}</td>
                            <td class="px-4 py-3">{{ optional(optional($talentHunter->perusahaan)->user)->email ?? '-' }}</td>
                            <td class="px-4 py-3">{{ optional($talentHunter->perusahaan)->teleponPerusahaan ?? '-' }}</td>
                            <td class="px-4 py-3">
                                @if($talentHunter->perusahaan && $talentHunter->perusahaan->alamats && $talentHunter->perusahaan->alamats->count() > 0)
                                    {{ $talentHunter->perusahaan->alamats->first()->detail }}, {{ $talentHunter->perusahaan->alamats->first()->kota }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex space-x-2">
                                    <a href="{{ route('sa.dtcompeny.talenthunter.detail', $talentHunter->id) }}"
                                        class="bg-orange-500 hover:bg-orange-600 transition text-white px-4 py-1.5 rounded-xl shadow">
                                        View
                                    </a>
                                    <a href="{{ route('sa.dtcompeny.talenthunter.edit', $talentHunter->id) }}"
                                        class="bg-blue-500 hover:bg-blue-600 transition text-white px-4 py-1.5 rounded-xl shadow">
                                        Edit
                                    </a>
                                    <button onclick="confirmDelete({{ $talentHunter->id }})"
                                        class="bg-red-500 hover:bg-red-600 transition text-white px-4 py-1.5 rounded-xl shadow">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                Tidak ada data talent hunter
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($talentHunters->count() > 0)
            <div class="mt-4 flex justify-center">
                {{ $talentHunters->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-lg p-6 text-center w-96">
            <!-- Icon -->
            <div class="mb-4 flex justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>

            <h3 class="text-lg font-semibold mb-2">Konfirmasi Hapus</h3>
            <p class="text-gray-600 mb-6">Apakah Anda yakin ingin menghapus data talent hunter ini?</p>
            
            <div class="flex justify-center gap-4">
                <button id="confirmDeleteBtn" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                    Hapus
                </button>
                <button onclick="closeDeleteModal()"
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">
                    Batal
                </button>
            </div>
        </div>
    </div>

    <!-- Form untuk hapus (tersembunyi) -->
    @foreach ($talentHunters as $talentHunter)
        <form id="delete-form-{{ $talentHunter->id }}"
            action="{{ route('sa.dtcompeny.talenthunter.destroy', $talentHunter->id) }}" method="POST"
            style="display:none;">
            @csrf
            @method('DELETE')
        </form>
    @endforeach

    <script>
        let deleteFormId = null;

        function toggleDropdown() {
            document.getElementById('dropdownMenu').classList.toggle('hidden');
        }

        function confirmDelete(id) {
            deleteFormId = "delete-form-" + id;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteModal').classList.add('flex');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.remove('flex');
            deleteFormId = null;
        }

        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
                if (deleteFormId) {
                    document.getElementById(deleteFormId).submit();
                }
            });

            // Auto hide notifications after 5 seconds
            setTimeout(function() {
                const notifications = document.querySelectorAll('#notification-success, #notification-error');
                notifications.forEach(notification => {
                    notification.style.transition = 'opacity 0.5s';
                    notification.style.opacity = '0';
                    setTimeout(() => notification.remove(), 500);
                });
            }, 5000);
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('dropdownMenu');
            const button = event.target.closest('button');
            
            if (!button || !button.onclick || button.onclick.toString().indexOf('toggleDropdown') === -1) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
@endsection