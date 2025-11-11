@extends('superadmin.layouts.app')

@section('title', 'Tips Kerja')
@section('page_title', 'Tips Kerja')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Tips Kerja'])

    <!-- Filter & Buat Post -->
    <div class="p-4 rounded-lg  flex justify-between items-center flex-wrap gap-4 mb-3 mt-6
    ">
        <div class="flex space-x-2">
            <!-- Semua -->
            <a href="{{ route('sa.tipskerja.index') }}"
                class="px-4 py-2 rounded-lg font-medium shadow-md 
            {{ request('status') == null ? 'bg-orange-500 text-white' : 'border border-orange-400 text-orange-500 hover:bg-orange-300' }}">
                Semua ({{ $total }})
            </a>

            <!-- Telah Terbit -->
            <a href="{{ route('sa.tipskerja.index', ['status' => 'terbit']) }}"
                class="px-4 py-2 rounded-lg font-medium shadow-md 
            {{ request('status') == 'terbit' ? 'bg-orange-500 text-white' : 'border border-orange-400 text-orange-500 hover:bg-orange-300' }}">
                Telah Terbit ({{ $published }})
            </a>

            <!-- Draf -->
            <a href="{{ route('sa.tipskerja.index', ['status' => 'belum terbit']) }}"
                class="px-4 py-2 rounded-lg font-medium shadow-md 
            {{ request('status') == 'belum terbit' ? 'bg-orange-500 text-white' : 'border border-orange-400 text-orange-500 hover:bg-orange-300' }}">
                Draf ({{ $draft }})
            </a>
        </div>

        <!-- Tombol Buat Post -->
        <a href="{{ route('sa.tipskerja.create') }}"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700">
            Buat Post
        </a>
    </div>

     <!-- Tabel -->
    <div class="p-4 overflow-x-auto">
        <div class="flex justify-between items-center mb-4">
            <div class="flex items-center gap-2">
                <!-- Tanggal -->
                <div class="relative inline-block">
                    <button onclick="toggleSortMenu()"
                        class="flex items-center border border-gray-400 text-gray-700 px-4 py-1.5 rounded-lg text-sm hover:bg-gray-100">
                        Tanggal
                        <i data-feather="chevron-down" class="w-4 h-4 ml-1"></i>
                    </button>
                    <div id="sortMenu"
                        class="hidden absolute mt-2 w-32 bg-white border border-gray-300 rounded-lg shadow-lg">
                        <a href="{{ route('sa.tipskerja.index', array_merge(request()->all(), ['sort' => 'latest'])) }}"
                            class="block px-4 py-2 text-sm hover:bg-gray-100">Terbaru</a>
                        <a href="{{ route('sa.tipskerja.index', array_merge(request()->all(), ['sort' => 'oldest'])) }}"
                            class="block px-4 py-2 text-sm hover:bg-gray-100">Terlama</a>
                    </div>
                </div>

                <!-- Hapus -->
                <button onclick="Delete()" class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600">
                    Hapus
                </button>

                <!-- Terapkan -->
                <form action="{{ route('sa.tipskerja.bulkUpdateStatus') }}" method="POST" id="bulkUpdateForm">
                    @csrf
                    <input type="hidden" name="ids" id="updateIds">
                    <input type="hidden" name="status" value="terbit">
                    <button type="button" onclick="applyStatus()"
                        class="bg-gray-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-700">
                        Terapkan
                    </button>
                </form>
            </div>

            <!-- Pencarian kanan -->
            <div>
                <form method="GET" action="{{ route('sa.tipskerja.index') }}" class="flex gap-2 ml-auto">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari judul/penulis..."
                        class="w-full sm:w-64 pl-3 pr-10 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="submit"
                        class="bg-orange-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-orange-700">
                        Cari
                    </button>
                </form>
            </div>
        </div>

        <div class="border border-gray-400">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-orange-500 text-white text-sm">
                        <th class="py-3 px-4 text-left">
                            <input type="checkbox" id="checkAll" class="cursor-pointer">
                        </th>
                        <th class="py-3 px-4 text-left">Judul</th>
                        <th class="py-3 px-4 text-left">Penulis</th>
                        <th class="py-3 px-4 text-left">Tanggal</th>
                        <th class="py-3 px-4 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 text-sm">
                    @forelse ($tips as $tip)
                        <tr onclick="window.location='{{ route('sa.tipskerja.show', $tip->id) }}'" 
                        class="border-b border-gray-300 hover:bg-gray-100 bg-white transition cursor-pointer"
                            data-href="{{ route('sa.tipskerja.show', $tip->id) }}">
                            <td class="py-3 px-4">
                                <input type="checkbox" name="ids[]" value="{{ $tip->id }}"
                                 onclick="event.stopPropagation();"   
                                class="row-check cursor-pointer">
                            </td>
                            <td class="py-3 px-4">
                                <span class="text-blue-600 whitespace-nowrap">{{ $tip->title }}</span>
                            </td>
                            <td class="py-3 px-4">{{ $tip->penulis }}</td>
                            <td class="py-3 px-4">{{ $tip->created_at->format('d/m/Y') }}</td>
                            <td class="py-3 px-4">
                                <span
                                    class="px-2 py-1 rounded text-xs {{ $tip->status === 'terbit' ? 'bg-green-200 text-green-800' : 'bg-yellow-200 text-yellow-800' }}">
                                    {{ ucfirst($tip->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-gray-500">Belum ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

   <!-- Script Tombol dropdown Tanggal -->
    <script>
        function toggleSortMenu() {
            document.getElementById('sortMenu').classList.toggle('hidden');
        }
    </script>

    <!-- JS Logic -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const checkAll = document.getElementById("checkAll");
            const rowChecks = document.querySelectorAll(".row-check");

            checkAll.addEventListener("change", () => {
                rowChecks.forEach(cb => cb.checked = checkAll.checked);
            });

            rowChecks.forEach(cb => {
                cb.addEventListener("change", () => {
                    checkAll.checked = [...rowChecks].every(c => c.checked);
                });
            });
        });

        function applyStatus() {
            const selected = [...document.querySelectorAll('.row-check:checked')].map(cb => cb.value);
            if (selected.length === 0) {
                // bisa pakai modal warning juga kalau mau
                alert('Pilih minimal 1 data!');
                return;
            }
            document.getElementById("updateIds").value = selected.join(",");
            document.getElementById("bulkUpdateForm").submit();
        }
    </script>

    <!-- Modal Hapus -->
    <div id="delete"
        class="fixed inset-0 z-50 hidden bg-black/50 justify-center items-center transition-opacity duration-300 opacity-0">
        <div id="modalContent"
            class="bg-white rounded-2xl shadow-lg w-full max-w-md p-6 transform transition-all duration-300 scale-95 translate-y-4">
            <div class="p-3">
                <!-- Header -->
                <div class="flex justify-center items-center pb-3">
                    <img src="{{ asset('icon/trash.png') }}" alt="Trash" class="w-20 h-20">
                </div>

                <!-- Body -->
                <div class="py-4 font-semibold flex justify-center text-1xl">
                    <p class="text-gray-600">Yakin ingin menghapus tips kerja ini?</p>
                </div>

                <!-- Footer -->
                <div class="flex justify-center gap-6 pt-3">
                    <form action="{{ route('sa.tipskerja.destroyMultiple') }}" method="POST" id="bulkDeleteForm">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="ids" id="deleteIds">
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-xl">
                            Hapus
                        </button>
                    </form>
                    <button onclick="closeModal()" class="px-4 py-2 bg-red-600 rounded-xl text-white">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Peringatan -->
    <div id="alert"
        class="fixed inset-0 z-50 hidden bg-black/50 justify-center items-center transition-opacity duration-300 opacity-0">
        <div id="alertContent"
            class="bg-white rounded-2xl shadow-lg w-full max-w-sm p-6 transform transition-all duration-300 scale-95 translate-y-4">
            <!-- Header -->
            <div class="flex justify-end items-center ">
                <button onclick="closeAlert()" class="text-gray-400 hover:text-gray-600 text-xl">
                    ✕
                </button>
            </div>
            <div class="p-3 text-center items-center">
                <img src="{{ asset('icon/danger.png') }}" alt="Warning" class="w-20 h-20 mx-auto mb-5">
                <p class="text-gray-700 font-semibold">Pilih minimal 1 data untuk dihapus!</p>
            </div>
        </div>
    </div>

    <!-- Script Modal Hapus -->
    <script>
        function Delete() {
            const selected = [...document.querySelectorAll('.row-check:checked')].map(cb => cb.value);

            if (selected.length === 0) {
                // Show alert modal
                const modal = document.getElementById("alert");
                const modalContent = document.getElementById("alertContent");

                modal.classList.remove("hidden");
                modal.classList.add("flex");

                setTimeout(() => {
                    modal.classList.remove("opacity-0");
                    modalContent.classList.remove("scale-95", "translate-y-4");
                }, 10);
                return;
            }

            document.getElementById("deleteIds").value = selected.join(",");

            const modal = document.getElementById("delete");
            const modalContent = document.getElementById("modalContent");

            modal.classList.remove("hidden");
            modal.classList.add("flex");

            setTimeout(() => {
                modal.classList.remove("opacity-0");
                modalContent.classList.remove("scale-95", "translate-y-4");
            }, 10);
        }

        function closeModal() {
            const modal = document.getElementById("delete");
            const modalContent = document.getElementById("modalContent");

            modal.classList.add("opacity-0");
            modalContent.classList.add("scale-95", "translate-y-4");

            setTimeout(() => {
                modal.classList.remove("flex");
                modal.classList.add("hidden");
            }, 300);
        }

        function closeAlert() {
            const modal = document.getElementById("alert");
            const modalContent = document.getElementById("alertContent");

            modal.classList.add("opacity-0");
            modalContent.classList.add("scale-95", "translate-y-4");

            setTimeout(() => {
                modal.classList.remove("flex");
                modal.classList.add("hidden");
            }, 300);
        }
    </script>
@endsection
