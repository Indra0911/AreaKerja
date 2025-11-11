@extends('superadmin.layouts.app')

@section('title', 'Detail Event')
@section('page_title', 'Detail Event')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Event'])

    <div class="p-6 space-y-6 mt-6">
        <!-- Header & Status -->
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold">{{ $event->title }}</h1>
            <div class="flex items-center space-x-3">
                <span class="font-semibold whitespace-nowrap text-1xl">Status :</span>
                <!-- Status -->
                <span class="px-4 py-2 whitespace-nowrap rounded text-xs font-medium text-white {{ $event->status_color }}">
                    {{ $event->status }}
                </span>

                <!-- Tombol Hapus -->
                <button type="button" onclick="openDeleteModal({{ $event->id }})"
                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow">
                    Hapus
                </button>
            </div>
        </div>

        <!-- Tanggal & Tombol -->
        <div class="flex justify-between items-center">
            <span class="text-gray-500">
                @if ($event->tgl_mulai && $event->jam_mulai)
                    {{ \Carbon\Carbon::parse($event->tgl_mulai . ' ' . $event->jam_mulai)->translatedFormat('d F Y H:i') }}
                @endif
            </span>
            <div class="flex space-x-3">
                <a href="{{ route('sa.event.edit', $event->id) }}"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                    Edit Event
                </a>
                <button onclick="openModal()" class="bg-blue-500 hover:bg-teal-600 text-white px-4 py-2 rounded-lg">
                    Lihat Partisipan
                </button>
            </div>
        </div>

        <!-- Gambar -->
        @if ($event->image)
            <div class="rounded-lg overflow-hidden shadow">
                <img src="{{ asset('storage/' . $event->image) }}" alt="event" class="w-full h-64 object-cover">
            </div>
        @endif

        <!-- Deskripsi -->
        <div>
            <h2 class="text-lg font-bold mb-2">Deskripsi</h2>
            <div class="prose max-w-none text-gray-700 leading-relaxed">
                {!! $event->content !!}
            </div>
        </div>

        <!-- Detail Acara -->
        <div>
            <h2 class="text-lg font-bold text-red-500 mb-2">Detail Acara</h2>
            <ul class="space-y-2 text-gray-700">
                <li>
                    <i data-feather="clock" class="inline w-4 h-4 mr-2 text-gray-600"></i>
                    Waktu:
                    @if ($event->tgl_mulai && $event->jam_mulai)
                        {{ \Carbon\Carbon::parse($event->tgl_mulai . ' ' . $event->jam_mulai)->translatedFormat('d F Y H:i') }}
                    @endif
                    –
                    @if ($event->tgl_akhir && $event->jam_akhir)
                        {{ \Carbon\Carbon::parse($event->tgl_akhir . ' ' . $event->jam_akhir)->translatedFormat('d F Y H:i') }}
                    @endif
                    WIB
                </li>
                <li>
                    <i data-feather="map-pin" class="inline w-4 h-4 mr-2 text-gray-600"></i>
                    Lokasi: {{ $event->lokasi ?? '-' }}
                </li>
            </ul>
        </div>

        <!-- Daftar Kegiatan -->
        <div>
            <h2 class="text-lg font-bold mb-2">Daftar Kegiatan</h2>
            <div class="border-2 border-orange-500 rounded-xl overflow-hidden">
                <table class="w-full">
                    <thead class="text-center">
                        <tr>
                            <th class="px-4 py-2 border border-orange-500">Waktu</th>
                            <th class="px-4 py-2 border border-orange-500">Acara</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @forelse ($event->kegiatan as $kegiatan)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 border border-orange-500">{{ $kegiatan->waktu }}</td>
                                <td class="px-4 py-2 border border-orange-500">{{ $kegiatan->kegiatan }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="px-4 py-4 text-gray-500">Belum ada kegiatan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex items-center justify-center mt-4 font-semibold">
                <button class="bg-orange-500 text-white px-4 py-2 rounded-xl">
                    Mendaftar</button>
            </div>
        </div>
    </div>

    <!-- Modal Lihat Partisipan -->
    <div id="contactModal" class="fixed inset-0 bg-black bg-opacity-50 hidden">
        <div class="flex items-center justify-center min-h-screen">
            <div class="bg-orange-500 px-4 py-4 rounded-2xl shadow-lg w-96 relative">

                <!-- Header -->
                <div class="flex justify-between items-center px-4 py-3">
                    <div class="flex items-center space-x-2">
                        <img src="{{ asset('img/logo_aker_putih.png') }}" alt="Logo" class="h-6">
                        <span class="text-white font-semibold">areakerja.com</span>
                    </div>
                    <button onclick="closeModal()" class="text-white text-xl font-bold">&times;</button>
                </div>

                <!-- Isi Kontak -->
                <div class="bg-white rounded-2xl p-6">
                    <h2 class="text-center text-xl font-bold mb-6">Bagbone Leather</h2>

                    <!-- Telepon -->
                    <div class="flex items-center gap-3 mb-3">
                        <i data-feather="phone" class="w-6 h-6 text-black"></i>
                        <span class="bg-gray-500 text-white px-3 py-1.5 rounded-lg w-full">021-1456-123</span>
                    </div>

                    <!-- WhatsApp -->
                    <div class="flex items-center gap-3 mb-3">
                        <i data-feather="message-circle" class="w-6 h-6 text-black"></i>
                        <span class="bg-gray-500 text-white px-3 py-1.5 rounded-lg w-full">082135497584</span>
                    </div>

                    <!-- Email -->
                    <div class="flex items-center gap-3">
                        <i data-feather="mail" class="w-6 h-6 text-black"></i>
                        <span class="bg-gray-500 text-white px-3 py-1.5 rounded-lg w-full">rekasayawang1@gmail.com</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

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


    <script>
        function openModal() {
            document.getElementById('contactModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('contactModal').classList.add('hidden');
        }
    </script>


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

    <!-- Script Modal -->
    <script>
        function openDeleteModal(id) {
            const form = document.getElementById('deleteForm');
            form.action = `/admin/event/${id}`; // sesuaikan route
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

    <!-- Feather Icons -->
    <script>
        feather.replace()
    </script>
@endsection
