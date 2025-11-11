<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Super Admin - Area Kerja')</title>
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('img/logo_aker.png') }}">

    {{-- Feather Icons --}}
    <script src="https://unpkg.com/feather-icons"></script>

    {{-- Font Awesome --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    {{-- Vite CSS & JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>


<body class="flex min-h-screen bg-gray-100 font-sans antialiased">

    <!-- Sidebar -->
    <aside class="fixed inset-y-0 w-64 bg-white shadow-md">
        @include('superadmin.layouts.sidebar')
    </aside>

    <!-- Main Content -->

    <!-- Header -->


    <main class="flex-1 ml-64 p-6">
        @yield('content')
    </main>

    {{-- AlpineJS --}}
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Feather Init --}}
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            feather.replace();
        });
    </script>
    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')

</body>

</html>
