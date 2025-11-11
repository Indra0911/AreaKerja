@extends('superadmin.layouts.app')
@section('content')
    @include('superadmin.layouts.header', ['title' => 'Buat post baru'])

    <div class="p-6 rounded-lg">
        <form action="{{ route('sa.tipskerja.store') }}" method="POST" enctype="multipart/form-data" id="postForm">
            @csrf
            <!-- Judul -->
            <div>
                <input type="text" id="title" name="title" placeholder="Masukkan judul artikel"
                    class="w-full bg-gray-200 px-4 py-3 mb-6 border rounded-lg text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-300"
                    required>
                @error('title')
                    <p class="text-sm mt-1 text-red-500">Anda Belum Mengisi Data Ini!</p>
                @enderror
            </div>

            <!-- Tambahkan Media -->
            <div class="mb-4">
                <label class="inline-flex items-center px-3 py-2 bg-gray-300 rounded-md shadow text-sm cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path
                            d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 3-10 4 8v2z" />
                    </svg>
                    Tambahkan Media
                    <input type="file" name="image" class="hidden" id="mediaInput">
                </label>
                @error('mediaInput')
                    <p class="text-sm mt-1 text-red-500">Anda Belum Mengisi Data Ini!</p>
                @enderror
                <div id="preview" class="mt-2"></div>
            </div>

            <!-- Editor -->
            <div>
                <div class="bg-gray-200">
                    <div id="editor" style="height: 400px;" class="mb-4" @required(true)></div>
                    <input type="hidden" name="Content" id="Content" required>
                </div>
            </div>

            <!-- Tombol -->
            <div class="flex justify-end space-x-4 mt-6">
                <button type="submit"
                    class="bg-green-500 text-white px-6 py-2 rounded-lg font-medium hover:bg-green-600 transition duration-300">
                    Simpan
                </button>
                <a href="{{ route('sa.tipskerja.index') }}"
                    class="bg-red-500 text-white px-6 py-2 rounded-lg font-medium hover:bg-red-600 transition duration-300">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <!-- Quill.js -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

    <script>
        // Inisialisasi Quill
        const quill = new Quill('#editor', {
            theme: 'snow',
            placeholder: 'Tulis artikelmu di sini...',
            modules: {
                toolbar: [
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

        // Ambil form
        const form = document.getElementById('postForm');
        form.addEventListener('submit', function() {
            document.getElementById('Content').value = quill.root.innerHTML;
        });

        // Preview file upload
        document.getElementById('mediaInput').addEventListener('change', function(e) {
            const preview = document.getElementById('preview');
            preview.innerHTML = "";
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    const img = document.createElement('img');
                    img.src = ev.target.result;
                    img.classList.add("max-h-40", "rounded-lg", "mt-2");
                    preview.appendChild(img);
                }
                reader.readAsDataURL(this.files[0]);
            }
        });
    </script>
@endsection
