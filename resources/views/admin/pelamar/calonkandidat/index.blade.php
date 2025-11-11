@extends('admin.layouts.app')

@section('content')
    <!-- Header -->
    @include('admin.layouts.header', ['title' => 'Data Calon Kandidat'])

    <div class="p-4 rounded-lg flex justify-between mt-6 items-center flex-wrap gap-4">
        <div class="flex space-x-2">
            <a href="{{ route('admin.pelamar.kandidat.index') }}"
                class="border border-gray-400 text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-300 transition duration-300">Kandidat</a>
            <a href="{{ route('admin.pelamar.nonkandidat') }}"
                class="border border-gray-400 text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-300 transition duration-300">Non
                Kandidat</a>
            <a href="{{ route('admin.pelamar.calonkandidat') }}"
                class="bg-gray-600 text-white px-4 py-2 rounded-lg font-medium shadow-md">Calon Kandidat</a>
        </div>

        <div class="flex items-center space-x-2 sm:w-auto">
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
                    <th class="py-3 px-6">Nama</th>
                    <th class="py-3 px-6">Skill</th>
                    <th class="py-3 px-6">Pendidikan</th>
                    <th class="py-3 px-6">Alamat</th>
                    <th class="py-3 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-semibold">
                @forelse ($pelamars as $pelamar)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="py-3 px-6 whitespace-nowrap">{{ str_pad($pelamar->id, 1, '0', STR_PAD_LEFT) }}</td>
                        <td class="py-3 px-6 whitespace-nowrap">{{ $pelamar->nama_pelamar }}</td>
                        <td class="py-3 px-6 whitespace-nowrap">
                            @if ($pelamar->skill->count() > 0)
                                @php
                                    $skillAhli = $pelamar->skill->firstWhere('experience_level', 'Ahli');
                                    $skillTampil = $skillAhli ?? $pelamar->skill->first();
                                @endphp
                                <span class="bg-orange-100 text-orange-800 text-xs px-2 py-1 rounded">
                                    {{ $skillTampil->skill }}
                                    @if ($skillTampil->experience_level)
                                        <span class="text-xs">({{ $skillTampil->experience_level }})</span>
                                    @endif
                                </span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 whitespace-nowrap">
                            @if ($pelamar->riwayatPendidikan->count() > 0)
                                @php
                                    $tingkatPendidikan = [
                                        'S3' => 7,
                                        'S2' => 6,
                                        'S1' => 5,
                                        'D4' => 4,
                                        'D3' => 3,
                                        'D2' => 2,
                                        'D1' => 1,
                                        'SMK' => 0,
                                        'SMA' => -1,
                                        'MA' => -2,
                                        'SMP' => -3,
                                        'MTS' => -4,
                                        'SD' => -5,
                                        'MI' => -6,
                                    ];

                                    $pendidikanTertinggi = null;
                                    $maxTingkat = -999;

                                    foreach ($pelamar->riwayatPendidikan as $pendidikan) {
                                        $tingkatStr = strtoupper($pendidikan->pendidikan);
                                        $tingkatKata = explode(' ', $tingkatStr)[0];

                                        if (
                                            array_key_exists($tingkatKata, $tingkatPendidikan) &&
                                            $tingkatPendidikan[$tingkatKata] > $maxTingkat
                                        ) {
                                            $maxTingkat = $tingkatPendidikan[$tingkatKata];
                                            $pendidikanTertinggi = $tingkatKata;
                                        }
                                    }
                                @endphp
                                {{ $pendidikanTertinggi ?? $pelamar->riwayatPendidikan->first()->pendidikan }}
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 whitespace-nowrap">
                            @if ($pelamar->alamatPelamar->count() > 0)
                                @php
                                    $alamat = $pelamar->alamatPelamar->first();
                                @endphp
                                {{ $alamat->kota ?? '-' }},
                                {{ $alamat->provinsi ?? '-' }}
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.pelamar.calonkandidat.show') }}"
                                    class="bg-gray-700 px-2 py-1 transition duration-300">
                                    <i data-feather="eye" class="text-white h-5 w-5"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-3 text-gray-500">
                            Belum ada kandidat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
