@extends('superadmin.layouts.app')

@section('title', 'Daftar User')

@section('content')
    <!-- Header -->
    @include('superadmin.layouts.header', ['title' => 'Kelola Akun'])

    <!-- Meta Tag CSRF -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Action Bar -->
    <div class="flex justify-between items-center mt-6 mb-6">
        <!-- Kiri: Tombol Tambah User -->
        <a href="{{ route('sa.user.create') }}?tab={{ request()->tab ?? 'admin' }}"
            class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded flex items-center w-fit">
            <span>Tambah User</span>
            <span class="text-xl ml-2 font-bold">+</span>
        </a>
    </div>

    <!-- Tab Navigasi -->
    <div class="flex justify-center mt-4 mb-6">
        <div class="flex bg-gray-100 rounded-lg p-1 shadow-sm">
            <a href="{{ route('sa.user.index') }}?tab=admin" 
                class="tab-button {{ (request()->tab ?? 'admin') == 'admin' ? 'active' : '' }} px-6 py-3 rounded-md text-sm font-medium transition-all duration-300 mr-2 relative">
                Admin
                @if ((request()->tab ?? 'admin') == 'admin')
                    <span class="absolute bottom-0 left-0 right-0 h-1 bg-orange-500 rounded-b-md"></span>
                @endif
            </a>
            <a href="{{ route('sa.user.index') }}?tab=company" 
                class="tab-button {{ (request()->tab ?? 'admin') == 'company' ? 'active' : '' }} px-6 py-3 rounded-md text-sm font-medium transition-all duration-300 relative">
                Perusahaan & Pelamar
                @if ((request()->tab ?? 'admin') == 'company')
                    <span class="absolute bottom-0 left-0 right-0 h-1 bg-orange-500 rounded-b-md"></span>
                @endif
            </a>
        </div>
    </div>

    <!-- Tabel User -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-orange-500 text-white text-left text-sm">
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">User</th>
                    <th class="px-6 py-3">Email</th>
                    <th class="px-6 py-3">Username</th>
                    <th class="px-6 py-3">Role</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-700">
                @forelse ($users as $user)
                    <tr class="hover:bg-gray-100" id="row-{{ $user->id }}">
                        <td class="px-6 py-4">{{ $user->id }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-gray-200 overflow-hidden border border-gray-300 mr-3">
                                    <img src="{{ !is_null($user->getRoleRecord()) && $user->getRoleRecord()->img_profile
                                        ? asset('storage/' . $user->getRoleRecord()->img_profile)
                                        : 'https://via.placeholder.com/100' }}"
                                        alt="Profile Picture" class="w-full h-full object-cover" />
                                </div>
                                <div>
                                    <div class="font-medium">
                                        {{ $user->role == 'perusahaan'
                                            ? ($user->perusahaan
                                                ? $user->perusahaan->namaPerusahaan
                                                : '-')
                                            : ($user->role == 'pelamar'
                                                ? ($user->pelamar
                                                    ? $user->pelamar->nama_pelamar
                                                    : '-')
                                                : ($user->getRoleRecord()
                                                    ? $user->getRoleRecord()->nama_lengkap
                                                    : '-')) }}
                                    </div>
                                    <div class="text-gray-500 text-xs">
                                        {{ $user->role == 'perusahaan' ? 'Perusahaan' : ($user->role == 'pelamar' ? 'Pelamar' : ucfirst($user->role)) }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">{{ $user->email }}</td>
                        <td class="px-6 py-4">{{ $user->username }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full 
                                @if ($user->role == 'superadmin') bg-purple-100 text-purple-800
                                @elseif($user->role == 'admin') bg-blue-100 text-blue-800
                                @elseif($user->role == 'finance') bg-green-100 text-green-800
                                @elseif($user->role == 'perusahaan') bg-yellow-100 text-yellow-800
                                @elseif($user->role == 'pelamar') bg-indigo-100 text-orange-800 @endif">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('sa.user.view', $user->id) }}?tab={{ request()->tab ?? 'admin' }}"
                                    class="w-10 h-10 bg-orange-500 hover:bg-orange-600 text-white rounded flex items-center justify-center"
                                    title="Lihat Detail">
                                    <i data-feather="eye"></i>
                                </a>
                                <a href="{{ route('sa.user.edit', $user->id) }}?tab={{ request()->tab ?? 'admin' }}"
                                    class="w-10 h-10 bg-orange-500 hover:bg-orange-600 text-white rounded flex items-center justify-center"
                                    title="Edit">
                                    <i data-feather="edit"></i>
                                </a>
                                <button onclick="showDeletePopup({{ $user->id }})"
                                    class="w-10 h-10 bg-red-500 hover:bg-red-600 text-white rounded flex items-center justify-center"
                                    title="Hapus">
                                    <i data-feather="trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                            @if (request()->tab == 'admin')
                                Tidak ada data admin yang tersedia
                            @else
                                Tidak ada data perusahaan atau pelamar yang tersedia
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex justify-between items-center">
        <div class="text-sm text-gray-700">
            Menampilkan {{ $users->firstItem() }} sampai {{ $users->lastItem() }} dari {{ $users->total() }} data
        </div>
        <div class="flex space-x-1">
            {{ $users->appends(['tab' => request()->tab ?? 'admin'])->links() }}
        </div>
    </div>
@endsection

@push('styles')
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&display=swap" rel="stylesheet">
    
    <style>
        /* Tab Styles - Perbaikan */
        .tab-button.active {
            background-color: #f97316;
            color: white;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transform: translateY(-1px);
        }
        
        .tab-button:not(.active) {
            color: #4b5563;
        }
        
        .tab-button:not(.active):hover {
            background-color: #e5e7eb;
        }
        
        /* Notification Styles */
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.85; }
        }

        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes fadeOut {
            to { opacity: 0; transform: translateY(-10px); }
        }

        .glow {
            font-family: 'Cinzel', serif;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.7),
                        0 0 18px rgba(255, 255, 255, 0.4);
            animation: blink 1.8s infinite ease-in-out;
            transition: all 0.3s ease-in-out;
        }

        .alert-position {
            position: fixed;
            top: 25px;
            right: 25px;
            z-index: 9999;
            max-width: 420px;
            text-align: right;
            border-radius: 12px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.3);
            padding: 14px 20px;
            animation: slideInRight 0.6s ease-out;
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
        
        /* Ajax Notification Styles - Perbaikan */
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .notif-glow {
            font-family: 'Cinzel', serif;
            animation: blink 1.6s infinite ease-in-out, slideIn 0.4s ease-out;
            transition: all 0.4s ease;
            box-shadow: 0 0 15px rgba(255,255,255,0.4), 0 0 30px rgba(0,0,0,0.3);
        }

        .notif-success {
            background: linear-gradient(135deg, #065f46, #059669);
            border: 1px solid #34d399;
        }

        .notif-error {
            background: linear-gradient(135deg, #7f1d1d, #dc2626);
            border: 1px solid #f87171;
        }
    </style>
@endpush

@push('scripts')
    <!-- Feather Icons -->
    <script src="https://unpkg.com/feather-icons"></script>
    
    <!-- SweetAlert Library -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // Initialize Feather Icons
        feather.replace();
        
        // Session Notifications
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-hide session notifications
            setTimeout(() => {
                const alerts = document.querySelectorAll('.alert-position');
                alerts.forEach(alert => {
                    alert.classList.add('fade-out');
                    setTimeout(() => alert.remove(), 600);
                });
            }, 4000);
        });
        
        // Delete Confirmation
        let selectedDeleteId = null;

        function showDeletePopup(id) {
            selectedDeleteId = id;
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "User ini akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    confirmDelete();
                }
            });
        }

        function confirmDelete() {
            if (!selectedDeleteId) return;

            const url = `{{ route('sa.user.destroy', ':id') }}`.replace(':id', selectedDeleteId);

            // Show loading
            Swal.fire({
                title: 'Memproses...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                Swal.close();
                
                if (data.success) {
                    // Show success notification
                    showAjaxNotif(data.message, 'success');
                    
                    // Remove row with animation
                    const row = document.getElementById(`row-${selectedDeleteId}`);
                    if (row) {
                        row.style.transition = 'opacity 0.4s';
                        row.style.opacity = '0';
                        setTimeout(() => {
                            row.remove();
                            // Reload page after animation
                            location.reload();
                        }, 400);
                    }
                } else {
                    // Show error notification
                    showAjaxNotif(data.message || 'Gagal menghapus user', 'error');
                }
            })
            .catch(error => {
                Swal.close();
                showAjaxNotif('Terjadi kesalahan saat menghapus user', 'error');
                console.error('Delete error:', error);
            });
        }

        // Ajax Notification Function - Perbaikan tampilan
        function showAjaxNotif(message, type) {
            // Hapus notifikasi yang sudah ada
            const existingNotif = document.getElementById('ajax-notif');
            if (existingNotif) {
                existingNotif.remove();
            }
            
            // Create notification element
            const notif = document.createElement('div');
            notif.id = 'ajax-notif';
            notif.className = `fixed top-6 right-6 text-white px-6 py-4 rounded-lg shadow-2xl z-50 font-bold text-base notif-glow notif-${type}`;
            notif.style.maxWidth = '400px';
            notif.style.textAlign = 'center';
            notif.style.fontSize = '16px';
            notif.style.boxShadow = '0 10px 25px rgba(0, 0, 0, 0.5)';
            notif.style.transform = 'translateY(-10px)';
            notif.style.opacity = '0';
            notif.style.transition = 'all 0.4s ease';
            
            // Icon berdasarkan tipe
            const icon = type === 'success' ? '✅' : '❌';
            notif.innerHTML = `<div class="flex items-center justify-center">
                <span class="mr-2 text-2xl">${icon}</span>
                <span>${message}</span>
            </div>`;
            
            // Add to DOM
            document.body.appendChild(notif);
            
            // Animasi muncul
            setTimeout(() => {
                notif.style.transform = 'translateY(0)';
                notif.style.opacity = '1';
            }, 100);
            
            // Auto hide after delay
            setTimeout(() => {
                notif.style.transform = 'translateY(-10px)';
                notif.style.opacity = '0';
                setTimeout(() => notif.remove(), 400);
            }, 4000);
        }
    </script>
@endpush