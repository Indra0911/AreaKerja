<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Finance - Area Kerja')</title>
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('img/logo_aker.png') }}">

    {{-- Feather Icons --}}
    <script src="https://unpkg.com/feather-icons"></script>

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
          integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+soxkLf5zBw=="
          crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- Vite CSS & JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex bg-gray-100 min-h-screen font-sans antialiased">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-md fixed inset-y-0">
        @include('finance.layouts.sidebar')
    </aside>

    <!-- Main Content -->
    <main class="flex-1 ml-64 p-6">
        @yield('content')
    </main>

    <script>
        feather.replace();
    </script>

   <!-- Tambahkan AlpineJS -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

</body>

</html>
