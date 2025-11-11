@extends('superadmin.layouts.app')

@section('title', 'Event')
@section('page_title', 'Daftar Event')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Daftar Event'])

    <div class="p-6 space-y-6 mt-6">
        <!-- Header Action -->
        <div class="flex justify-between items-center">
            <a href="{{ route('sa.event.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                + Buat Event
            </a>

            <form action="{{ route('sa.event.index') }}" method="GET" class="flex items-center space-x-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari Event"
                    class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:outline-none">
                <button type="submit" class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition">
                    Cari
                </button>
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white shadow rounded-xl overflow-hidden">
            <table class="w-full text-sm text-left border-collapse">
                <thead class="bg-white text-gray-700 uppercase text-xs font-semibold">
                    <tr>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Judul</th>
                        <th class="px-4 py-3">Kuota</th>
                        <th class="px-4 py-3">Mulai</th>
                        <th class="px-4 py-3">Selesai</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($events as $event)
                        <tr class="hover:bg-gray-50">
                            <!-- Status -->
                            <td class="px-4 py-3">
                                <span
                                    class="px-2 py-1 rounded whitespace-nowrap text-xs font-medium text-white {{ $event->status_color }}">
                                    {{ $event->status }}
                                </span>
                            </td>

                            <!-- Judul -->
                            <td class="px-4 py-3">
                                <a href="{{ route('sa.event.show', $event->id) }}" class="text-blue-600 font-medium">
                                    {{ $event->title ?? '-' }}
                                </a>
                            </td>

                            <!-- Kuota -->
                            <td class="px-4 py-3">{{ $event->kuota ?? '-' }}</td>

                            <!-- Mulai -->
                            <td class="px-4 py-3">
                                @if ($event->tgl_mulai && $event->jam_mulai)
                                    {{ \Carbon\Carbon::parse($event->tgl_mulai . ' ' . $event->jam_mulai)->format('d M Y H:i') }}
                                @else
                                    -
                                @endif
                            </td>

                            <!-- Selesai -->
                            <td class="px-4 py-3">
                                @if ($event->tgl_akhir && $event->jam_akhir)
                                    {{ \Carbon\Carbon::parse($event->tgl_akhir . ' ' . $event->jam_akhir)->format('d M Y H:i') }}
                                @else
                                    -
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center space-x-3">
                                    <button type="button" onclick="openDeleteModal({{ $event->id }})"
                                        class="text-red-600 hover:text-red-700 transition" title="Hapus">
                                        🗑️
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                Tidak ada event ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-lg w-80 p-6 text-center">
            <div class="flex justify-center mb-4">
                <img src="{{ asset('icon/trash.png') }}" alt="Hapus" class="w-16 h-16">
            </div>
            <h2 class="text-base font-semibold text-gray-700 mb-4">
                Yakin akan menghapus event ini?
            </h2>

            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex justify-center space-x-4">
                    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                        Hapus
                    </button>
                    <button type="button" onclick="closeDeleteModal()"
                        class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openDeleteModal(id) {
            const form = document.getElementById('deleteForm');
            let url = "{{ route('sa.event.destroy', ':id') }}";
            form.action = url.replace(':id', id);

            const modal = document.getElementById('deleteModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }
    </script>

    @if (session('success'))
        <!-- Modal Success -->
        <div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-lg w-80 p-4 flex items-center space-x-3 animate-fade-in">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-gray-800">{{ session('success') }}</h3>
                </div>
            </div>
        </div>

        <script>
            // Tutup otomatis setelah 2 detik
            setTimeout(() => {
                document.getElementById('successModal').classList.add('hidden');
            }, 2000);
        </script>
    @endif

@endsection
