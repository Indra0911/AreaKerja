@extends('admin.layouts.app')
@section('content')
    <!-- Header -->
    @include('admin.layouts.header', ['title' => 'Data Recruitment'])

    <div class="p-4 mt-6 flex justify-between items-center flex-wrap gap-4 mb-6">
        <div class="flex space-x-2">
            <a href="{{ route('admin.dataperusahaan.perusahaan.index') }}"
                class="border border-gray-400  text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-300 transition duration-300">Perusahaan</a>
            <a href="{{ route('admin.dataperusahaan.perusahaan.recruitment.index') }}"
                class="bg-gray-800 text-white px-4 py-2 rounded-lg font-medium shadow-md">Recruitment</a>
            <a href="{{ route('admin.dataperusahaan.perusahaan.talenthunter.index') }}"
                class="border border-gray-400  text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-300 transition duration-300">Talent
                Hunter</a>
        </div>
        <div class="flex items-center space-x-2 w-full sm:w-auto">
            <div class="relative flex-grow">
                <input type="text" placeholder="nama/username..."
                    class="w-full pl-3 pr-10 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-300">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="absolute right-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <button
                class="bg-gray-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition duration-300">Cari</button>
        </div>
    </div>

    <div class="mt-6 border border-gray-400 p-4 rounded-xl shadow-md overflow-x-auto">
        <table class="w-full table-auto text-left">
            <thead>
                <tr class="text-gray-500 uppercase text-sm leading-normal">
                    <th class="py-3 px-6">ID</th>
                    <th class="py-3 px-6">Nama Perusahaan</th>
                    <th class="py-3 px-6">Email</th>
                    <th class="py-3 px-6">Telepon</th>
                    <th class="py-3 px-6">Alamat</th>
                    <th class="py-3 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-semibold">
                @for ($i = 0; $i < 10; $i++)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="py-3 px-6 whitespace-nowrap">00000001</td>
                        <td class="py-3 px-6 whitespace-nowrap">Seven INC</td>
                        <td class="py-3 px-6 whitespace-nowrap">seveninc@gmail.com</td>
                        <td class="py-3 px-6 whitespace-nowrap">(0351)-123456</td>
                        <td class="py-3 px-6 whitespace-nowrap">Jawa Tengah</td>
                        <td class="py-3 px-6 text-center">
                            <div class="flex justify-center">
                                <a href="{{ route('admin.dataperusahaan.perusahaan.recruitment.show') }}"
                                    class="bg-gray-700 block px-2 py-1 transition duration-300">
                                    <i data-feather="eye" class="text-white h-5 w-5"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endfor
            </tbody>
        </table>
    </div>
@endsection
