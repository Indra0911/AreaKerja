@extends('admin.layouts.app')
@section('content')
    @include('admin.layouts.header', ['title' => 'Dashboard'])
    

    <!-- Cards -->
    <div class="grid mt-8 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        <!-- Perusahaan -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <p class="text-gray-500">Perusahaan</p>
            <h2 class="text-2xl font-bold text-gray-800">27
                <span class="text-green-600 text-sm font-medium">+1.3%</span>
            </h2>
            <a href="#" class="text-sm text-gray-500 hover:text-blue-600 mt-2 inline-block">Lihat Detail &gt;</a>
        </div>

        <!-- Kandidat -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <p class="text-gray-500">Kandidat</p>
            <h2 class="text-2xl font-bold text-gray-800">15
                <span class="text-green-600 text-sm font-medium">+2.3%</span>
            </h2>
            <a href="#" class="text-sm text-gray-500 hover:text-blue-600 mt-2 inline-block">Lihat Detail &gt;</a>
        </div>

        <!-- Non Kandidat -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <p class="text-gray-500">Non Kandidat</p>
            <h2 class="text-2xl font-bold text-gray-800">14
                <span class="text-green-600 text-sm font-medium">+0.7%</span>
            </h2>
            <a href="#" class="text-sm text-gray-500 hover:text-blue-600 mt-2 inline-block">Lihat Detail &gt;</a>
        </div>

        <!-- Lowongan -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <p class="text-gray-500">Lowongan</p>
            <h2 class="text-2xl font-bold text-gray-800">37
                <span class="text-green-600 text-sm font-medium">+5.3%</span>
            </h2>
            <a href="#" class="text-sm text-gray-500 hover:text-blue-600 mt-2 inline-block">Lihat Detail &gt;</a>
        </div>
    </div>
@endsection
