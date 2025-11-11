@extends('superadmin.layouts.app')
@section('content')
    @include('superadmin.layouts.header', ['title' => 'Edit Tips Kerja'])

    <div class="p-6 rounded-lg bg-white shadow-md">
        <form action="{{ route('sa.tipskerja.update', $tips->id) }}" method="POST" enctype="multipart/form-data"
            id="postForm">
            @csrf
            @method('PUT')

            <!-- Judul -->
            <div class="mb-6">
                <label for="title" class="block text-gray-700 font-semibold mb-2">Judul Artikel</label>
                <input type="text" id="title" name="title" placeholder="Masukkan judul artikel"
                    class="w-full bg-gray-50 px-4 py-3 border rounded-lg text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-300"
                    value="{{ old('title', $tips->title) }}" required>
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Upload Media -->
            <div class="mb-8">
                <label class="block text-gray-700 font-semibold mb-3">Gambar Artikel</label>

                <label
                    class="inline-flex items-center px-4 py-2 bg-orange-500 text-white rounded-md shadow cursor-pointer hover:bg-orange-600 transition duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path
                            d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 3-10 4 8v2z" />
                    </svg>
                    Pilih Gambar
                    <input type="file" name="image" class="hidden" id="mediaInput" accept="image/*">
                </label>

                <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-8">
                    <!-- Foto Lama -->
                    <div>
                        <h2 class="text-gray-700 font-semibold mb-2">Foto Lama</h2>
                        @if ($tips->image)
                            <div class="border rounded-lg overflow-hidden shadow-sm">
                                <img src="{{ asset('storage/' . $tips->image) }}" class="w-full h-48 object-cover">
                            </div>
                        @else
                            <p class="text-gray-500 text-sm italic">Belum ada foto.</p>
                        @endif
                    </div>

                    <!-- Foto Baru -->
                    <div>
                        <h2 class="text-gray-700 font-semibold mb-2">Preview Foto Baru</h2>
                        <div id="preview"
                            class="border rounded-lg overflow-hidden shadow-inner flex justify-center items-center bg-gray-50 h-48 text-gray-400">
                            Belum ada foto baru
                        </div>
                    </div>
                </div>
            </div>

            <!-- Editor Konten -->
            <div class="mb-8">
                <label for="editor" class="block text-gray-700 font-semibold mb-2">Konten Artikel</label>
                <div id="editor" style="height: 400px;" class="bg-gray-50 border rounded-lg"></div>
                <input type="hidden" name="Content" id="Content" value="{{ old('Content', $tips->content) }}">
                @error('content')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol Aksi -->
            <div class="flex justify-end space-x-4 mt-6">
                <button type="submit"
                    class="bg-green-500 text-white px-6 py-2 rounded-lg font-medium hover:bg-green-600 transition duration-300">
                    Simpan Perubahan
                </button>
                <a href="{{ route('sa.tipskerja.show', $tips->id) }}"
                    class="bg-gray-500 text-white px-6 py-2 rounded-lg font-medium hover:bg-gray-600 transition duration-300">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <!-- Quill.js -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

    <script>
        // Inisialisasi Quill Editor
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

        // Set konten lama ke editor
        const oldContent = {!! json_encode($tips->content) !!};
        quill.root.innerHTML = oldContent;

        // Update input hidden saat form disubmit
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
                    img.classList.add("h-48", "object-cover", "rounded-lg", "w-full");
                    preview.appendChild(img);
                }
                reader.readAsDataURL(this.files[0]);
            } else {
                preview.innerHTML = "Belum ada foto baru";
            }
        });
    </script>
@endsection
