@extends('admin.layouts.app')
@section('page_title', 'Buat Event Baru')

@section('content')
    <!-- Header -->
    @include('admin.layouts.header', ['title' => 'Buat Event Baru'])

    <div class="p-6">
        <div class="rounded-xl p-6">
            <form id="formAdmin" action="{{ route('admin.event.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Judul Event -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Judul Event</label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="Masukkan judul event"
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
                        <input type="date" name="tgl_mulai" value="{{ old('tgl_mulai') }}"
                            class="w-full bg-gray-300 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-500 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Jam Mulai</label>
                        <input type="time" name="jam_mulai" value="{{ old('jam_mulai') }}"
                            class="w-full bg-gray-300 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-500 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Jam Selesai</label>
                        <input type="time" name="jam_akhir" value="{{ old('jam_akhir') }}"
                            class="w-full bg-gray-300 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-500 px-3 py-2">
                    </div>
                </div>

                <!-- Penutupan Pendaftaran -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Selesai</label>
                    <input type="date" name="tgl_akhir" value="{{ old('tgl_akhir') }}"
                        class="w-full bg-gray-300 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-500 px-3 py-2">
                </div>

                <!-- Kuota -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kuota Partisipasi</label>
                    <input type="number" name="kuota" value="{{ old('kuota') }}" placeholder="0"
                        class="w-full bg-gray-300 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-500 px-3 py-2">
                </div>

                <!-- Lokasi -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Lokasi</label>
                    <textarea name="lokasi" rows="3"
                        class="w-full bg-gray-300 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-500 px-3 py-2"
                        placeholder="Isi detail alamat acara">{{ old('lokasi') }}</textarea>
                </div>

                <!-- Daftar Kegiatan -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Daftar Kegiatan</label>
                    <div id="daftar-kegiatan" class="space-y-3">
                        @if(old('kegiatan_waktu'))
                            @foreach(old('kegiatan_waktu') as $i => $waktu)
                                <div class="flex gap-3">
                                    <input type="time" name="kegiatan_waktu[]" value="{{ $waktu }}"
                                        class="w-32 bg-gray-300 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-500 px-3 py-2">
                                    <input type="text" name="kegiatan_nama[]" value="{{ old('kegiatan_nama.'.$i) }}"
                                        placeholder="Isi Kegiatan"
                                        class="flex-1 bg-gray-300 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-500 px-3 py-2">
                                </div>
                            @endforeach
                        @else
                            <div class="flex gap-3">
                                <input type="time" name="kegiatan_waktu[]"
                                    class="w-32 bg-gray-300 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-500 px-3 py-2">
                                <input type="text" name="kegiatan_nama[]" placeholder="Isi Kegiatan"
                                    class="flex-1 bg-gray-300 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-green-500 px-3 py-2">
                            </div>
                        @endif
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
        var quill = new Quill('#editor', {
            theme: 'snow',
            placeholder: 'Isi deskripsi event...',
            modules: {
                toolbar: [
                    [{'header': [1, 2, false]}],
                    ['bold', 'italic', 'underline'],
                    [{'list': 'ordered'}, {'list': 'bullet'}],
                    ['link', 'image'],
                    ['clean']
                ]
            }
        });
        document.querySelector('#formAdmin').onsubmit = function() {
            document.querySelector('#deskripsi').value = quill.root.innerHTML;
        };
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
@endsection
