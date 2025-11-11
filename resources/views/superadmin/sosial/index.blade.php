@extends('superadmin.layouts.app')

@section('title', 'Pengaturan Tampilan')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Sosial Media Dan Header'])

    <div class="min-h-screen bg-gray-100 py-10 px-4">
        <div class="max-w-6xl mx-auto">
            <!-- BOX SOCIAL MEDIA -->
            <div class="bg-orange-500 rounded-lg p-6 shadow-lg mb-8">
                <h2 class="text-white text-xl font-semibold mb-6">Social Media</h2>
                
                <form action="{{ route('sa.sosial.store') }}" method="POST" class="mb-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach(['Facebook', 'Twitter', 'Instagram', 'LinkedIn'] as $platform)
                            @php
                                $social = $socialLinks->get($platform);
                            @endphp
                            <div>
                                <label class="text-white block mb-2 font-medium">{{ $platform }}</label>
                                <input type="hidden" name="nama[]" value="{{ $platform }}">
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="{{ $social ? $social->icon : 'fab fa-' . strtolower($platform) }} text-gray-400"></i>
                                    </div>
                                    <input type="text" name="link[]" placeholder="Username {{ $platform }}"
                                        value="{{ $social ? $social->link : old('link.' . $loop->index) }}"
                                        class="w-full pl-10 p-3 rounded-md border border-gray-300 focus:ring-2 focus:ring-orange-300 outline-none">
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-6">
                        <button type="submit" class="bg-white text-orange-500 px-6 py-2 rounded-md hover:bg-gray-100 font-medium transition duration-200">
                            <i class="fas fa-save mr-2"></i>Perbarui Social Media
                        </button>
                    </div>
                </form>
                
                <!-- Daftar Social Media yang Ada -->
                <div class="bg-white bg-opacity-20 rounded-lg p-4">
                    <h3 class="text-white font-medium mb-3">Data Social Media</h3>
                    @if($socialLinks->count() > 0)
                        <div class="space-y-2">
                            @foreach($socialLinks->filter(fn($link) => !in_array(strtolower($link->nama), ['youtube', 'tiktok'])) as $link)
                            <div class="flex justify-between items-center bg-white bg-opacity-20 p-3 rounded">
                                    <div class="flex items-center">
                                        <i class="{{ $link->icon }} text-white mr-3 text-lg"></i>
                                        <div>
                                            <span class="text-white font-medium">{{ $link->nama }}:</span>
                                            <span class="text-white text-opacity-90 ml-2">{{ $link->link }}</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ $link->url }}" target="_blank" class="text-white hover:text-blue-300 transition duration-200">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                        <form action="{{ route('sa.sosial.destroyHeader', $link->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-300 hover:text-red-500 transition duration-200">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-white text-opacity-80">Belum ada data social media</p>
                    @endif
                </div>
            </div>

            <!-- BOX IMAGE HEADER -->
            <div class="bg-orange-500 rounded-lg p-6 shadow-lg">
                <h2 class="text-white text-xl font-semibold mb-6">Image Header</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach(['Beranda', 'Tips Kerja', 'Pasang Lowongan', 'Daftar Kandidat', 'Talent Hunter', 'Profil Pelamar', 'Lowongan Tersimpan', 'FAQ', 'Rekrut Pelamar', 'Pelamar Perusahaan', 'Kandidat AK', 'Berlangganan', 'Request Data'] as $halaman)
                        @php
                            $existingHeader = $headers->get($halaman);
                        @endphp
                        <div class="bg-white bg-opacity-10 p-4 rounded-lg">
                            <h3 class="text-white font-medium mb-3">{{ $halaman }}</h3>
                            
                            @if($existingHeader && $existingHeader->image)
                                <div class="mb-4">
                                    <div class="relative">
                                        <img src="{{ asset('storage/' . $existingHeader->image) }}" alt="{{ $halaman }}" class="w-full h-40 object-cover rounded-lg border-2 border-white border-opacity-30">
                                        <div class="absolute top-2 right-2 flex space-x-2">
                                            <span class="px-2 py-1 rounded text-xs font-medium {{ $existingHeader->is_active ? 'bg-green-500' : 'bg-red-500' }} text-white">
                                                {{ $existingHeader->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                            </span>
                                            <!-- Tombol preview gambar -->
                                            <button type="button" class="bg-blue-500 hover:bg-blue-600 text-white rounded-full w-8 h-8 flex items-center justify-center transition duration-200" 
                                                    onclick="showImagePreview('{{ asset('storage/' . $existingHeader->image) }}', '{{ $halaman }}')">
                                                <i class="fas fa-eye text-xs"></i>
                                            </button>
                                            <form action="{{ route('sa.sosial.destroyHeader', $existingHeader->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white rounded-full w-8 h-8 flex items-center justify-center transition duration-200">
                                                    <i class="fas fa-trash-alt text-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            
                            <form action="{{ route('sa.sosial.storeHeader') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="halaman" value="{{ $halaman }}">
                                
                                <div class="mb-4">
                                    <label class="text-white block mb-2 text-sm">Upload Gambar</label>
                                    <input type="file" name="image" id="mediaInput-{{ $loop->index }}"
                                        class="w-full p-3 bg-white rounded-md border border-gray-300 focus:ring-2 focus:ring-orange-300 outline-none text-sm">
                                    <div id="preview-{{ $loop->index }}" class="mt-2"></div>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="is_active" value="1" {{ $existingHeader && $existingHeader->is_active ? 'checked' : '' }} class="form-checkbox h-5 w-5 text-orange-500">
                                        <span class="ml-2 text-white">Tampilkan di Halaman</span>
                                    </label>
                                    <button type="submit" class="bg-white text-orange-500 px-4 py-2 rounded-md hover:bg-gray-100 font-medium transition duration-200">
                                        <i class="fas fa-save mr-2"></i>{{ $existingHeader ? 'Perbarui' : 'Upload' }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk preview gambar -->
    <div id="imagePreviewModal" class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 hidden">
        <div class="relative max-w-4xl max-h-screen p-4">
            <button type="button" class="absolute top-2 right-2 text-white text-2xl z-10" onclick="closeImagePreview()">
                <i class="fas fa-times"></i>
            </button>
            <img id="previewImage" src="" alt="" class="max-w-full max-h-screen">
            <div class="text-center mt-2">
                <h3 id="previewTitle" class="text-white text-lg font-semibold"></h3>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', function() {
                const idx = this.id.split('-')[1];
                const preview = document.getElementById('preview-' + idx);
                preview.innerHTML = "";

                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(ev) {
                        const img = document.createElement('img');
                        img.src = ev.target.result;
                        img.classList.add("max-h-40", "rounded-lg", "mt-2", "border", "w-full", "object-cover");
                        preview.appendChild(img);
                    }
                    reader.readAsDataURL(this.files[0]);
                }
            });
        });

        // Fungsi untuk menampilkan preview gambar
        function showImagePreview(imageSrc, title) {
            const modal = document.getElementById('imagePreviewModal');
            const previewImage = document.getElementById('previewImage');
            const previewTitle = document.getElementById('previewTitle');
            
            previewImage.src = imageSrc;
            previewImage.alt = title;
            previewTitle.textContent = title;
            
            modal.classList.remove('hidden');
        }

        // Fungsi untuk menutup preview gambar
        function closeImagePreview() {
            const modal = document.getElementById('imagePreviewModal');
            modal.classList.add('hidden');
        }

        // Menutup modal saat klik di luar gambar
        document.getElementById('imagePreviewModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeImagePreview();
            }
        });

        // Menutup modal dengan tombol ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeImagePreview();
            }
        });
    </script>
@endsection