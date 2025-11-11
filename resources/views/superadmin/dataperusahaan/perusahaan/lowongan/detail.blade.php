@extends('superadmin.layouts.app')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Detail Lowongan'])

    <div class="px-6 mt-6 pb-6 bg-gray-100 min-h-screen flex flex-col items-center">

        <!-- Card Utama -->
        <div class="bg-white rounded-lg shadow-md w-full max-w-3xl overflow-hidden">
            <!-- Header dengan Logo Perusahaan -->
            <div class="bg-gray-600 text-white p-6 flex items-center">
                <img src="{{ $lowongan->perusahaan->img_profile == 'blank.png' ? asset('img/blank.png') : asset('storage/' . $lowongan->perusahaan->img_profile) }}"
                    alt="Logo Perusahaan" class="h-16 w-16 object-contain bg-white rounded-lg p-2 mr-4">
                <div>
                    <h1 class="text-xl font-bold px-3">{{ $lowongan->nama }}</h1>
                    <p class="text-gray-300 px-3">{{ $lowongan->perusahaan->namaPerusahaan }}</p>
                </div>
                <div class="ml-auto flex gap-2">
                    <a href="{{ route('sa.dtcompeny.lowongan.edit', $lowongan->id) }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white p-2 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path
                                d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                        </svg>
                    </a>
                    <button type="button" onclick="confirmDelete({{ $lowongan->id }})"
                        class="bg-red-600 hover:bg-red-700 text-white p-2 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Informasi Lowongan -->
            <div class="p-6 border-b">
                <div class="flex flex-wrap gap-4">
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-2" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <p class="text-sm text-gray-500">Gaji</p>
                            <p class="font-medium">
                                @if ($lowongan->gaji_awal && $lowongan->gaji_akhir)
                                    Rp. {{ number_format($lowongan->gaji_awal, 0, ',', '.') }} - Rp.
                                    {{ number_format($lowongan->gaji_akhir, 0, ',', '.') }} / {{ $lowongan->label_gaji }}
                                @else
                                    Negotiable
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-2" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <div>
                            <p class="text-sm text-gray-500">Jenis Lowongan</p>
                            <p class="font-medium">
                                @if ($lowongan->jenis == 'fulltime')
                                    Full Time
                                @elseif($lowongan->jenis == 'parttime')
                                    Part Time
                                @elseif($lowongan->jenis == 'freelance')
                                    Freelance
                                @elseif($lowongan->jenis == 'internship')
                                    Magang
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-2" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <div>
                            <p class="text-sm text-gray-500">Lokasi</p>
                            <p class="font-medium">{{ $lowongan->alamat ?: '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Konten Detail -->
            <div class="p-6">
                <!-- Deskripsi Pekerjaan -->
                <div class="mb-6">
                    <h2 class="text-lg font-semibold mb-2 pb-2 border-b">Deskripsi Pekerjaan</h2>
                    <div class="text-gray-700">
                        @if ($lowongan->deskripsi)
                            @foreach (explode("\n", $lowongan->deskripsi) as $item)
                                <p class="mb-2">{{ $item }}</p>
                            @endforeach
                        @else
                            <p>-</p>
                        @endif
                    </div>
                </div>

                <!-- Syarat Pekerjaan -->
                <div class="mb-6">
                    <h2 class="text-lg font-semibold mb-2 pb-2 border-b">Syarat Pekerjaan</h2>
                    <ul class="list-disc list-inside text-gray-700 space-y-1">
                        <li><strong>Pendidikan:</strong> {{ $lowongan->pendidikan ?: '-' }}</li>
                        <li><strong>Jurusan:</strong> {{ $lowongan->jurusan ?: '-' }}</li>
                        <li><strong>Gender:</strong> {{ $lowongan->gender ?: '-' }}</li>
                        <li><strong>Umur:</strong>
                            @if ($lowongan->umur_min && $lowongan->umur_max)
                                {{ $lowongan->umur_min }} - {{ $lowongan->umur_max }} tahun
                            @else
                                -
                            @endif
                        </li>
                    </ul>
                </div>

                <!-- Aktivitas Lowongan -->
                <div>
                    <h2 class="text-lg font-semibold mb-2 pb-2 border-b">Aktivitas Lowongan</h2>
                    <p class="text-gray-700">Lowongan dipasang {{ $lowongan->created_at->diffForHumans() }}</p>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="p-6 bg-gray-50 flex flex-col sm:flex-row gap-3">
                <form action="{{ route('sa.dtcompeny.lowongan.toggle-recommend', $lowongan->id) }}" method="POST">
                    @csrf
                    @if ($lowongan->rekomendasi)
                        <input type="hidden" name="action" value="remove">
                        <button type="submit"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md w-full sm:w-auto flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                            </svg>
                            Hapus dari Rekomendasi
                        </button>
                    @else
                        <input type="hidden" name="action" value="add">
                        <button type="submit"
                            class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-md w-full sm:w-auto flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                            </svg>
                            Jadikan Rekomendasi
                        </button>
                    @endif
                </form>
                <a href="{{ route('sa.dtcompeny.perusahaan.detail', $lowongan->perusahaan_id) }}"
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md w-full sm:w-auto text-center flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-lg p-6 text-center w-96">
            <div class="mb-4 flex justify-center">
                <img src="{{ asset('icon/trash.png') }}" alt="Trash Icon" class="w-20 h-20">
            </div>

            <p class="text-lg font-semibold mb-6">Yakin ingin menghapus lowongan ini?</p>
            <div class="flex justify-center gap-4">
                <button id="confirmDeleteBtn" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                    Hapus
                </button>
                <button onclick="closeDeleteModal()" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                    Batal
                </button>
            </div>
        </div>
    </div>

    <!-- Form untuk hapus -->
    <form id="delete-form-{{ $lowongan->id }}" action="{{ route('sa.dtcompeny.lowongan.destroy', $lowongan->id) }}"
        method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>

    <script>
        let deleteFormId = null;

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
        });
    </script>
@endsection
