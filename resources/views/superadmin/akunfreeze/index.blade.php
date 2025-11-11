@extends('superadmin.layouts.app')

@section('title', 'Manajemen Akun')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Mananjemen Akun'])

    <div class="p-6">

        <!-- Search -->
        <div class="flex justify-end mt-6 mb-4">
            <form action="{{ route('sa.akunbeku.index') }}" method="GET" class="flex items-center space-x-2">
                <input type="text" name="q" placeholder="nama/username ..." value="{{ request('q') }}"
                    class="border rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:outline-none w-64">
                <button type="submit"
                    class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition">Cari</button>
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto mt-6 bg-white rounded-lg shadow">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="bg-orange-500 text-white text-sm uppercase">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Username</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">Telepon</th>
                        <th class="px-6 py-3">Alamat</th>
                        <th class="px-6 py-3">Status Akun</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $index => $user)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-3">{{ ($users->currentPage() - 1) * $users->perPage() + $index + 7 }}</td>
                            <td class="px-6 py-3">{{ $user->username }}</td>
                            <td class="px-6 py-3">{{ $user->email }}</td>
                            <td class="px-6 py-3">
                                @if($user->role == 'pelamar' && $user->detail_info)
                                    {{ $user->detail_info->teleponPelamar ?: '-' }}
                                @elseif($user->role == 'perusahaan' && $user->detail_info)
                                    {{ $user->detail_info->teleponPerusahaan ?: '-' }}
                                @else
                                    {{ $user->no_tlp ?: '-' }}
                                @endif
                            </td>
                            <td class="px-6 py-3">{{ $user->alamat }}</td>
                            <td class="px-6 py-3">
                                @if ($user->status == 'aktif')
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Aktif</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-center">
                                <div class="flex justify-center space-x-2">
                                    <a href="{{ route('sa.akunbeku.show', $user->id) }}"
                                        class="text-blue-600 hover:text-blue-800" title="Detail">
                                        <i data-feather="file-text"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                Tidak ada data pengguna
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4 flex justify-center">
            {{ $users->links() }}
        </div>

    </div>

    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&display=swap" rel="stylesheet">

    <style>
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.85; }
        }
    
        .glow {
            font-family: 'Cinzel', serif;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.7),
                         0 0 20px rgba(255, 255, 255, 0.5);
            animation: blink 1.8s infinite ease-in-out;
            transition: all 0.3s ease-in-out;
        }
    
        .alert-position {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 420px;
            text-align: right;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
        }
    
        .alert-success {
            background: linear-gradient(135deg, #006d2c, #00a64f);
            color: white;
            border: 2px solid #4ade80;
        }
    
        .alert-error {
            background: linear-gradient(135deg, #7f1d1d, #dc2626);
            color: white;
            border: 2px solid #f87171;
        }
    
        .fade-out {
            animation: fadeOut 0.6s ease-out forwards;
        }
    
        @keyframes fadeOut {
            to { opacity: 0; transform: translateY(-10px); }
        }
    </style>
    
    @if (session('success'))
        <div id="alert" class="alert-position glow alert-success px-6 py-4">
            ✅ {{ session('success') }}
        </div>
    @endif
    
    @if (session('error'))
        <div id="alert" class="alert-position glow alert-error px-6 py-4">
            ⚠️ {{ session('error') }}
        </div>
    @endif
    
    <script>
        // Hilang otomatis setelah 4 detik
        setTimeout(() => {
            const alert = document.getElementById('alert');
            if (alert) {
                alert.classList.add('fade-out');
                setTimeout(() => alert.remove(), 600);
            }
        }, 4000);
    </script>

@endsection