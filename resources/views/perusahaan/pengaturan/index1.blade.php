@extends('perusahaan.layouts.app')
@section('content')

<!-- Content Pengaturan -->
<section class="text-center py-16">
    <h1 class="text-2xl font-bold mb-12">Pengaturan</h1>
    
    <div class="flex justify-center gap-12">
        <!-- Ganti Email -->
        <div class="bg-orange-500 text-white w-48 h-40 flex flex-col items-center justify-center rounded-lg shadow-lg cursor-pointer hover:bg-orange-600 transition">
            <img src="https://cdn-icons-png.flaticon.com/512/561/561127.png" alt="Email" class="w-10 mb-3">
            <a href="{{ route('perusahaan.pengaturan.email') }}" class="font-semibold">Ganti Email</a>
        </div>

        <!-- Ganti Password -->
        <div class="bg-orange-500 text-white w-48 h-40 flex flex-col items-center justify-center rounded-lg shadow-lg cursor-pointer hover:bg-orange-600 transition">
            <img src="https://cdn-icons-png.flaticon.com/512/3064/3064197.png" alt="Password" class="w-10 mb-3">
            <a href="{{ route('perusahaan.pengaturan.index') }}" class="font-semibold">Ganti Password</a>
        </div>
    </div>
</section>


@endsection