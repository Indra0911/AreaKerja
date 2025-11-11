@extends('superadmin.layouts.app')

@section('title', 'Buat Event')
@section('page_title', 'Buat Event Baru')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Post Event'])

    <div class="p-6 mt-6">
        <div class="rounded-xl p-6">
            <form action="{{ route('sa.event.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Judul Event -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Judul Event</label>
                    <input type="text" name="title" placeholder="Masukkan judul event"
                        class="w-full bg-gray-300 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-500 px-3 py-2">
                </div>

                <!-- Deskripsi Event -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi Event</label>
                    <div class="bg-gray-300">
                        <div id="editor" class="w-full rounded-lg border-gray-300 shadow-sm px-3 py-2">{!! old('content') !!}</div>
                        <input type="hidden" name="content" id="deskripsi">
                    </div>
                </div>


                <!-- Waktu Acara -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Mulai</label>
                        <input type="date" name="tgl_mulai"
                            class="w-full bg-gray-300 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-500 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Jam Mulai</label>
                        <input type="time" name="jam_mulai"
                            class="w-full bg-gray-300 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-500 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Jam Selesai</label>
                        <input type="time" name="jam_akhir"
                            class="w-full bg-gray-300 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-500 px-3 py-2">
                    </div>
                </div>

                <!-- Penutupan Pendaftaran -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Selesai</label>
                    <input type="date" name="tgl_akhir"
                        class="w-full bg-gray-300 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-500 px-3 py-2">
                </div>

                <!-- Kuota -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kuota Partisipasi</label>
                    <input type="number" name="kuota" placeholder="0"
                        class="w-full bg-gray-300 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-500 px-3 py-2">
                </div>

                <!-- Lokasi -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Lokasi</label>
                    <textarea name="lokasi" rows="3"
                        class="w-full bg-gray-300 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-500 px-3 py-2"
                        placeholder="Isi detail alamat acara"></textarea>
                </div>

                <!-- Daftar Kegiatan -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Daftar Kegiatan</label>
                    <div id="daftar-kegiatan" class="space-y-3">
                        <div class="flex gap-3">
                            <input type="time" name="kegiatan_waktu[]"
                                class="w-32 bg-gray-300 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-500 px-3 py-2">
                            <input type="text" name="kegiatan_nama[]" placeholder="Isi Kegiatan"
                                class="flex-1 bg-gray-300 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-500 px-3 py-2">
                        </div>
                    </div>
                    <button type="button" onclick="tambahKegiatan()"
                        class="mt-3 bg-green-500 text-white px-4 py-2 rounded-lg shadow hover:bg-green-600 transition">
                        + Tambah Acara
                    </button>
                </div>

                <!-- Upload Gambar -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Upload Gambar (opsional)</label>
                    <input type="file" name="image"
                        class="w-full bg-gray-300 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-500 px-3 py-2">
                </div>

                <!-- Tombol Simpan -->
                <div class="flex justify-end">
                    <button type="submit"
                        class="bg-green-600 text-white px-6 py-2 rounded-lg shadow hover:bg-green-700 transition">
                        Simpan Event
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Quill JS -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

    <script>
        // Init Quill
        var quill = new Quill('#editor', {
            theme: 'snow',
            placeholder: 'Isi deskripsi event...',
            modules: {
                toolbar: [
                    [{
                        'header': [1, 2, false]
                    }],
                    ['bold', 'italic', 'underline'],
                    [{
                        'list': 'ordered'
                    }, {
                        'list': 'bullet'
                    }],
                    ['link', 'image'],
                    ['clean']
                ]
            }
        });

        // Copy isi Quill ke hidden input sebelum submit
        document.querySelector('form').onsubmit = function() {
            document.querySelector('#deskripsi').value = quill.root.innerHTML;
        };

        // Tambah kegiatan
        function tambahKegiatan() {
            const container = document.getElementById('daftar-kegiatan');
            const div = document.createElement('div');
            div.classList.add('flex', 'gap-3', 'mt-2');

            div.innerHTML = `
                <input type="time" name="kegiatan_waktu[]" class="w-32 bg-gray-300 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-500 px-3 py-2">
                <input type="text" name="kegiatan_nama[]" placeholder="Isi Kegiatan"
                    class="flex-1 bg-gray-300 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-500 px-3 py-2">
            `;
            container.appendChild(div);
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
