@extends('perusahaan.layouts.app')

@section('title', 'Kandidat Saya')

@section('content')
<div class="max-w-6xl mx-auto mt-10 bg-white p-8 rounded-2xl shadow border border-gray-200">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-lg font-semibold">Kandidat Saya</h2>

        <div class="flex items-center space-x-2">
            <input type="text" placeholder="nama kandidat, keahlian, dll..."
                class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-orange-400 focus:outline-none w-72">
            <select class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-orange-400 focus:outline-none">
                <option>Filter</option>
                <option>Videografis</option>
                <option>Programmer</option>
                <option>Programmer</option>
                <option>Programmer</option>
            </select>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-sm">
            <thead>
                <tr class="bg-orange-400 text-white text-left">
                    <th class="p-3 rounded-tl-xl">Nama</th>
                    <th class="p-3">Skill</th>
                    <th class="p-3">CV</th>
                    <th class="p-3">Hapus</th>
                    <th class="p-3">Ekspektasi Range Gaji</th>
                    <th class="p-3 rounded-tr-xl">Status</th>
                </tr>
            </thead>
            <tbody>
                @for ($i = 0; $i < 10; $i++)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="p-3 flex items-center space-x-3">
                            <img src="{{ asset('img/user.jpg') }}" alt="User" class="w-8 h-8 rounded-full">
                            <span>Bambang Kurnia</span>
                        </td>
                        <td class="p-3 text-gray-700">Videographer</td>
                        <td class="p-3 text-center">
                            <a href="#" class="text-orange-500 hover:text-orange-600">
                                <i class="fas fa-download"></i>
                            </a>
                        </td>
                        <td class="p-3 text-center">
                            <button class="text-orange-500 hover:text-orange-600">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                        <td class="p-3 text-gray-700">Rp. 6.500.000</td>
                        <td class="p-3 text-green-500 font-medium">Diterima</td>
                    </tr>
                @endfor
            </tbody>
        </table>
    </div>
</div>
@endsection
