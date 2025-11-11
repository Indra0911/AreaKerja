@extends('superadmin.layouts.app')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Paket harga'])

    <div class="p-6 space-y-8 mt-6">
        <!-- Tombol Paket Harga -->
        <div class="relative">
            <button onclick="toggleDropdown()"
                class="bg-orange-500 text-white px-5 h-10 rounded flex items-center space-x-2 hover:bg-orange-600 transition-colors">
                <span>Paket Harga</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <!-- Isi Dropdown -->
            <div id="dropdownMenu" class="hidden absolute mt-2 w-40 bg-white shadow-md rounded-md z-10">
                <a href="{{ route('sa.paket-harga.index') }}" class="block px-4 py-2 hover:bg-gray-100 bg-orange-50 font-medium text-orange-600">Paket Harga</a>
                <a href="{{ route('sa.finance.riwayat.index') }}" class="block px-4 py-2 hover:bg-gray-100">Riwayat</a>
                <a href="{{ route('sa.laporan.index') }}" class="block px-4 py-2 hover:bg-gray-100 ">Laporan</a>
            </div>
        </div>

        <!-- Paket Harga Koin -->
        <div class="flex justify-between items-center px-6 py-4 border-b">
            <h2 class="font-bold text-4xl text-gray-800">Paket Harga Koin</h2>
            @if ($hargaKoins->isNotEmpty())
                <button onclick="openEditModal('koin')"
                    class="bg-orange-500 text-white px-6 py-3 rounded-lg shadow-sm hover:bg-orange-600 text-xl font-medium transition-colors">
                    Edit
                </button>
            @endif
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <table class="w-full text-sm text-gray-700">
                <thead class="bg-orange-500 text-white">
                    <tr>
                        <th class="px-6 py-3 text-left font-medium">Nama</th>
                        <th class="px-6 py-3 text-right font-medium">Harga</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($hargaKoins as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3">{{ $item->nama }}</td>
                            <td class="px-6 py-3 text-right font-medium">{{ $item->harga }} Koin</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="px-6 py-8 text-center text-gray-500">Belum ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paket Harga Pembayaran -->
        <div class="flex justify-between items-center px-6 py-4 border-b">
            <h2 class="font-bold text-4xl text-gray-800">Paket Harga Pembayaran</h2>
            @if ($hargaPembayarans->isNotEmpty())
                <button onclick="openEditModal('pembayaran')"
                    class="bg-orange-500 text-white px-6 py-3 rounded-lg shadow-sm hover:bg-orange-600 text-xl font-medium transition-colors">
                    Edit
                </button>
            @endif
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <table class="w-full text-sm text-gray-700">
                <thead class="bg-orange-500 text-white">
                    <tr>
                        <th class="px-6 py-3 text-left font-medium">Nama</th>
                        <th class="px-6 py-3 text-right font-medium">Harga</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($hargaPembayarans as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3">{{ $item->nama }}</td>
                            <td class="px-6 py-3 text-right font-medium">Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="px-6 py-8 text-center text-gray-500">Belum ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Edit Paket Harga -->
    <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-3xl font-bold text-gray-800">Edit Paket Harga</h2>
                    <button onclick="closeEditModal()" class="text-gray-500 hover:text-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form id="formHarga" class="space-y-8">
                    @csrf
                    <!-- Paket Harga Koin -->
                    <div id="koinSection" class="space-y-4">
                        <div class="mb-6">
                            <h3 class="text-2xl font-bold text-gray-800">Paket Harga Koin</h3>
                        </div>

                        <div class="bg-white rounded-lg shadow overflow-hidden">
                            <table class="w-full text-sm text-gray-700">
                                <thead class="bg-orange-500 text-white">
                                    <tr>
                                        <th class="px-6 py-3 text-left font-medium">Nama</th>
                                        <th class="px-6 py-3 text-right font-medium">Harga</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($hargaKoins as $item)
                                        <tr>
                                            <td class="px-6 py-3 font-medium">{{ $item->nama }}</td>
                                            <td class="px-6 py-3 text-right">
                                                <div class="flex items-center justify-end">
                                                    <input type="number" name="koin[{{ $item->id }}]"
                                                        value="{{ $item->harga }}"
                                                        class="border rounded px-3 py-2 w-28 text-right focus:outline-none focus:ring-2 focus:ring-orange-300">
                                                    <span class="ml-2 text-gray-500">Koin</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="px-6 py-8 text-center text-gray-500">Belum ada data</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Paket Harga Pembayaran -->
                    <div id="pembayaranSection" class="space-y-4">
                        <div class="mb-6">
                            <h3 class="text-2xl font-bold text-gray-800">Paket Harga Pembayaran</h3>
                        </div>

                        <div class="bg-white rounded-lg shadow overflow-hidden">
                            <table class="w-full text-sm text-gray-700">
                                <thead class="bg-orange-500 text-white">
                                    <tr>
                                        <th class="px-6 py-3 text-left font-medium">Nama</th>
                                        <th class="px-6 py-3 text-right font-medium">Harga</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($hargaPembayarans as $item)
                                        <tr>
                                            <td class="px-6 py-3 font-medium">{{ $item->nama }}</td>
                                            <td class="px-6 py-3 text-right">
                                                <div class="flex items-center justify-end">
                                                    <input type="number" name="pembayaran[{{ $item->id }}]"
                                                        value="{{ $item->harga }}"
                                                        class="border rounded px-3 py-2 w-32 text-right focus:outline-none focus:ring-2 focus:ring-orange-300">
                                                    <span class="ml-2 text-gray-500">Rp</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="px-6 py-8 text-center text-gray-500">Belum ada data</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tombol Selesai -->
                    <div class="flex justify-center mt-6">
                        <button type="submit"
                            class="bg-orange-500 text-white font-semibold px-8 py-3 rounded-full shadow hover:bg-orange-600 transition duration-300 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:ring-offset-2">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Notifikasi -->
    <div id="notifModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-2xl shadow-2xl p-6 max-w-sm w-full mx-4 transform scale-95 opacity-0 transition-all duration-300">
            <!-- Icon -->
            <div class="flex justify-center mb-4">
                <div id="notifIcon" class="w-16 h-16 flex items-center justify-center rounded-full shadow-md bg-blue-100 text-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.662 1.732-3L13.732 4c-.77-1.338-2.694-1.338-3.464 0L4.34 16c-.77 1.338.192 3 1.732 3z" />
                    </svg>
                </div>
            </div>

            <!-- Title & Message -->
            <h3 id="notifTitle" class="text-xl font-semibold text-center text-gray-800"></h3>
            <p id="notifMessage" class="mt-2 text-gray-600 text-center"></p>

            <!-- Button -->
            <div class="mt-6 flex justify-center">
                <button id="notifClose" class="px-5 py-2.5 rounded-xl text-white font-medium shadow-md hover:opacity-90 transition duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2">
                    OK
                </button>
            </div>
        </div>
    </div>

    <script>
        function toggleDropdown() {
            document.getElementById('dropdownMenu').classList.toggle('hidden');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('dropdownMenu');
            const button = event.target.closest('button');

            if (!button || !button.onclick || button.onclick.toString().indexOf('toggleDropdown') === -1) {
                dropdown.classList.add('hidden');
            }
        });

        // Modal functions
        function openEditModal(type) {
            const modal = document.getElementById('editModal');
            const koinSection = document.getElementById('koinSection');
            const pembayaranSection = document.getElementById('pembayaranSection');
            
            // Show/hide sections based on type
            if (type === 'koin') {
                koinSection.classList.remove('hidden');
                pembayaranSection.classList.add('hidden');
            } else {
                koinSection.classList.add('hidden');
                pembayaranSection.classList.remove('hidden');
            }
            
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeEditModal() {
            const modal = document.getElementById('editModal');
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Notification functions
        function showNotif(title, message, type = "info") {
            const modal = document.getElementById("notifModal");
            const content = modal.querySelector('div > div');
            const notifTitle = document.getElementById("notifTitle");
            const notifMessage = document.getElementById("notifMessage");
            const notifClose = document.getElementById("notifClose");
            const notifIcon = document.getElementById("notifIcon");

            notifTitle.textContent = title;
            notifMessage.textContent = message;

            // Warna & ikon sesuai tipe
            const styles = {
                success: {
                    bg: "bg-green-100 text-green-600",
                    btn: "bg-green-600 focus:ring-green-300"
                },
                error: {
                    bg: "bg-red-100 text-red-600",
                    btn: "bg-red-600 focus:ring-red-300"
                },
                info: {
                    bg: "bg-blue-100 text-blue-600",
                    btn: "bg-blue-600 focus:ring-blue-300"
                }
            };
            const style = styles[type] || styles.info;

            notifIcon.className = `w-16 h-16 flex items-center justify-center rounded-full shadow-md ${style.bg}`;
            notifClose.className =
                `px-5 py-2.5 rounded-xl text-white font-medium shadow-md transition duration-300 hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 ${style.btn}`;

            // Ganti ikon
            let iconSvg = "";
            if (type === "success") {
                iconSvg =
                    `<svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>`;
            } else if (type === "error") {
                iconSvg =
                    `<svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>`;
            } else {
                iconSvg =
                    `<svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.662 1.732-3L13.732 4c-.77-1.338-2.694-1.338-3.464 0L4.34 16c-.77 1.338.192 3 1.732 3z" /></svg>`;
            }
            notifIcon.innerHTML = iconSvg;

            // Tampilkan modal
            modal.classList.remove("hidden");
            setTimeout(() => {
                content.classList.remove("opacity-0", "scale-95");
                content.classList.add("opacity-100", "scale-100");
            }, 10);

            // Tombol OK
            notifClose.onclick = function() {
                modal.classList.add("hidden");
                content.classList.add("opacity-0", "scale-95");

                if (type === "success") {
                    // redirect ke halaman Paket Harga
                    window.location.href = "{{ route('sa.paket-harga.index') }}";
                }
            };
        }

        // Form submission
        document.getElementById("formHarga").addEventListener("submit", async function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            try {
                let res = await fetch("{{ route('sa.paket-harga.updateAll') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Accept": "application/json"
                    },
                    body: formData
                });

                if (!res.ok) {
                    const errMsg = await res.text();
                    showNotif("Gagal", "Gagal menyimpan data: " + errMsg, "error");
                    return;
                }

                const data = await res.json();
                showNotif("Berhasil", data.message || "Harga berhasil diperbarui!", "success");

            } catch (err) {
                showNotif("Error", "Terjadi kesalahan: " + err.message, "error");
            }
        });
    </script>
@endsection