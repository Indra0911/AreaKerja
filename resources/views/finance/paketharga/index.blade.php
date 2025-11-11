@extends('finance.layouts.app')
@section('content')
<main class="flex-1 overflow-y-auto">
    <!-- Header -->
    <div class="flex justify-between items-center p-2 border-b bg-transparan">
        <h1 class="text-2xl font-bold">Paket Harga</h1>
        <div class="flex items-center space-x-4">
            <style>
                @keyframes ring {
                    0%,100% { transform: rotate(0); }
                    15% { transform: rotate(15deg); }
                    30% { transform: rotate(-15deg); }
                    45% { transform: rotate(10deg); }
                    60% { transform: rotate(-10deg); }
                    75% { transform: rotate(5deg); }
                }
                .ring-hover:hover {
                    animation: ring 0.6s ease-in-out;
                    transform-origin: top center;
                }
            </style>

            <div class="relative">
                <i data-feather="bell" class="w-6 h-6 text-gray-700 ring-hover"></i>
                <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs font-bold px-1.5 py-0.5 rounded-full">7</span>
            </div>

            <!-- Profil Mini -->
            <div class="flex items-center gap-2 border border-orange-500 px-3 py-2 rounded-lg shadow-sm hover:shadow-md transition">
                <img src="{{ asset('img/logo_sevenInc.webp') }}" alt="logo" class="w-10 h-10">
                <div>
                    <p class="font-semibold text-sm">Seven Inc</p>
                    <p class="text-xs text-gray-500">financeseven@gmail.com</p>
                </div>
            </div>
        </div>
    </div>

    <div x-data="{ openKoin: false, openBayar: false }" class="ml-2 p-6 rounded-lg">

        <!-- Paket Harga Koin -->
        <div class="mb-8">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-2xl font-semibold">Paket Harga Koin</h2>
                <button @click="openKoin = true"
                    class="bg-orange-500 text-white px-4 py-2 rounded-md hover:bg-orange-600 transition">Edit</button>
            </div>
            <div class="overflow-hidden rounded-lg shadow border border-gray-200">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-orange-500 text-white text-left">
                            <th class="px-4 py-2">Nama</th>
                            <th class="px-4 py-2">Harga</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        @forelse($hargaKoins as $koin)
                            <tr class="border-b">
                                <td class="px-4 py-2">{{ $koin->nama }}</td>
                                <td class="px-4 py-2">{{ number_format($koin->harga, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="text-center p-3 text-gray-500">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Paket Harga Pembayaran -->
        <div>
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-2xl font-semibold">Paket Harga Pembayaran</h2>
                <button @click="openBayar = true"
                    class="bg-orange-500 text-white px-4 py-2 rounded-md hover:bg-orange-600 transition">Edit</button>
            </div>
            <div class="overflow-hidden bg-white shadow rounded-lg border border-gray-200">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-orange-500 text-white text-left">
                            <th class="px-4 py-2">Nama</th>
                            <th class="px-4 py-2">Harga</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        @forelse($hargaPembayarans as $p)
                            <tr class="border-b">
                                <td class="px-4 py-2">{{ $p->nama }}</td>
                                <td class="px-4 py-2">{{ number_format($p->harga, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="text-center p-3 text-gray-500">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Edit Paket Koin -->
        <div x-show="openKoin" x-cloak class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div class="bg-white rounded-2xl shadow-lg w-[800px] max-w-4xl p-6">
                <form action="{{ route('finance.paketharga.updateKoin') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <h2 class="text-lg font-semibold mb-3">Edit Paket Harga Koin</h2>
                    <table class="w-full border border-gray-300 rounded-xl overflow-hidden">
                        <thead class="bg-orange-500 text-white">
                            <tr>
                                <th class="py-2 px-4 text-left">Nama</th>
                                <th class="py-2 px-4 text-right">Harga</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($hargaKoins as $index => $koin)
                                <tr>
                                    <td class="py-2 px-4">
                                        <input type="hidden" name="data[{{ $index }}][id]" value="{{ $koin->id }}">
                                        <input type="text" name="data[{{ $index }}][nama]"
                                            class="border rounded px-2 py-1 w-48"
                                            value="{{ $koin->nama }}">
                                    </td>
                                    <td class="py-2 px-4 text-right">
                                        <input type="number" name="data[{{ $index }}][harga]"
                                            class="border rounded px-2 py-1 w-32 text-right"
                                            value="{{ $koin->harga }}">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="flex justify-center mt-4">
                        <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-full">
                            Simpan
                        </button>
                        <button type="button" @click="openKoin=false"
                            class="ml-2 bg-gray-400 hover:bg-gray-500 text-white px-6 py-2 rounded-full">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Edit Paket Pembayaran -->
        <div x-show="openBayar" x-cloak class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div class="bg-white rounded-2xl shadow-lg w-[800px] max-w-4xl p-6">
                <form action="{{ route('finance.paketharga.updatePembayaran') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <h2 class="text-lg font-semibold mb-3">Edit Paket Harga Pembayaran</h2>
                    <table class="w-full border border-gray-300 rounded-xl overflow-hidden">
                        <thead class="bg-orange-500 text-white">
                            <tr>
                                <th class="py-2 px-4 text-left">Nama</th>
                                <th class="py-2 px-4 text-right">Harga</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($hargaPembayarans as $index => $p)
                                <tr>
                                    <td class="py-2 px-4">
                                        <input type="hidden" name="data[{{ $index }}][id]" value="{{ $p->id }}">
                                        <input type="text" name="data[{{ $index }}][nama]"
                                            class="border rounded px-2 py-1 w-48"
                                            value="{{ $p->nama }}">
                                    </td>
                                    <td class="py-2 px-4 text-right">
                                        <input type="number" name="data[{{ $index }}][harga]"
                                            class="border rounded px-2 py-1 w-32 text-right"
                                            value="{{ $p->harga }}">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="flex justify-center mt-4">
                        <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-full">
                            Simpan
                        </button>
                        <button type="button" @click="openBayar=false"
                            class="ml-2 bg-gray-400 hover:bg-gray-500 text-white px-6 py-2 rounded-full">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <script src="//unpkg.com/alpinejs" defer></script>
</main>
@endsection
