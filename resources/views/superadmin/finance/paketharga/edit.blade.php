@extends('superadmin.layouts.app')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Edit paket Harga'])

    <div class="mt-6">
        <form id="formHarga" class="space-y-8">
            @csrf
            @isset($hargaKoins)
                <div class="mb-10 overflow-hidden p-4">
                    <div class="mb-6">
                        <h2 class="text-4xl font-bold text-gray-800">Paket Harga Koin</h2>
                    </div>


                    <!-- Tabel Paket Harga Koin -->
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
                @endisset

                @isset($hargaPembayarans)
                    <!-- Paket Harga Pembayaran -->
                    <div class="mb-6">
                        <h2 class="text-4xl font-bold text-gray-800">Paket Harga Pembayaran</h2>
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
                @endisset


                <!-- Tombol Selesai -->
                <div class="flex justify-center mt-6">
                    <button type="submit"
                        class="bg-orange-500 text-white font-semibold px-8 py-3 rounded-full shadow hover:bg-orange-600 transition duration-300 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:ring-offset-2">
                        Selesai
                    </button>
                </div>
        </form>
    </div>

    <!-- Modal Notifikasi -->
    <div id="notifModal" tabindex="-1" aria-hidden="true"
        class="hidden fixed inset-0 z-50 items-center justify-center bg-black/50 backdrop-blur-sm transition-opacity duration-300">
        <div id="notifContent"
            class="bg-white rounded-2xl shadow-2xl p-6 max-w-sm w-full mx-4 transform scale-95 opacity-0 transition-all duration-300">

            <!-- Icon -->
            <div class="flex justify-center mb-4">
                <div id="notifIcon"
                    class="w-16 h-16 flex items-center justify-center rounded-full shadow-md bg-blue-100 text-blue-600">
                    <!-- default info icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.662 1.732-3L13.732 4c-.77-1.338-2.694-1.338-3.464 0L4.34 16c-.77 1.338.192 3 1.732 3z" />
                    </svg>
                </div>
            </div>

            <!-- Title & Message -->
            <h3 id="notifTitle" class="text-xl font-semibold text-center text-gray-800"></h3>
            <p id="notifMessage" class="mt-2 text-gray-600 text-center"></p>

            <!-- Button -->
            <div class="mt-6 flex justify-center">
                <button id="notifClose"
                    class="px-5 py-2.5 rounded-xl text-white font-medium shadow-md hover:opacity-90 transition duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2">
                    OK
                </button>
            </div>
        </div>
    </div>
    </div>

    <script>
        function showNotif(title, message, type = "info") {
            const modal = document.getElementById("notifModal");
            const content = document.getElementById("notifContent");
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
            modal.classList.add("flex");
            setTimeout(() => {
                content.classList.remove("opacity-0", "scale-95");
                content.classList.add("opacity-100", "scale-100");
            }, 10);

            // Tombol OK
            notifClose.onclick = function() {
                modal.classList.add("hidden");
                modal.classList.remove("flex");
                content.classList.add("opacity-0", "scale-95");

                if (type === "success") {
                    // redirect ke halaman Paket Harga
                    window.location.href = "{{ route('sa.paket-harga.index') }}";
                }
            };
        }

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
