@extends('superadmin.layouts.app')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Data Kandidat'])

    <div class="min-h-screen bg-gray-100 p-6 mt-6 flex flex-col items-center">

        <!-- Card Profile -->
        <div class="relative bg-orange-500 text-white rounded-lg shadow-lg shadow-gray-400 w-full max-w-5xl px-16 py-16">
            <!-- Tombol X di pojok kanan atas -->
            <a href="{{ route('sa.cadat.index') }}"
                class="absolute top-4 right-4 text-white text-2xl font-bold hover:text-gray-200">×</a>

            <!-- Foto + Nama di satu baris -->
            <div class="flex items-center space-x-12 mb-12">
                <img src="{{ $cadat->img_profile ? asset('storage/' . $cadat->img_profile) : asset('img/non-profil.jpg') }}" alt="Foto"
                    class="w-36 h-36 rounded-full object-cover border-4 border-white shadow-lg">
                <h2 class="text-4xl font-bold">{{ $cadat->nama_pelamar }}</h2>
            </div>

            <!-- Info Detail di bawah -->
            <div class="grid grid-cols-3 gap-x-28 text-lg">
                <div>
                    <p class="font-semibold mb-2">Divisi</p>
                    <p>{{ $cadat->divisi }}</p>
                </div>
                <div>
                    <p class="font-semibold mb-2">Mulai Pelatihan</p>
                    <p>{{ date('d F Y', strtotime($cadat->mulai_pelatihan)) }}</p>
                </div>
                <div>
                    <p class="font-semibold mb-2">Selesai Pelatihan</p>
                    <p>{{ date('d F Y', strtotime($cadat->selesai_pelatihan)) }}</p>
                </div>
            </div>
        </div>

        <!-- Tombol Lulus & Gugur -->
        <div class="mt-10 space-y-4 w-full max-w-sm">
            <form action="{{ route('sa.cadat.updateStatus', $cadat->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="lulus">
                <button type="submit"
                    class="w-full bg-green-600 text-white text-center py-3 rounded-lg hover:bg-green-700 transition font-semibold shadow">
                    Lulus
                </button>
            </form>
            
            <form action="{{ route('sa.cadat.updateStatus', $cadat->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="gugur">
                <button type="submit"
                    class="w-full bg-red-600 text-white text-center py-3 rounded-lg hover:bg-red-700 transition font-semibold shadow">
                    Gugur
                </button>
            </form>
        </div>

    </div>
@endsection