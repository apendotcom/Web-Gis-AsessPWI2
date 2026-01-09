<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'WebGIS Wisata')</title>

    <!-- TAILWIND -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background-color: #F1F3E0; /* Cream muda seperti screenshot */
        }
    </style>
</head>

<body class="min-h-screen flex flex-col">

    {{-- NAVBAR --}}
    @include('partials.navbar')

    {{-- SIDEBAR (hidden by default) --}}
    @include('layouts.sidebar')

    {{-- CONTENT --}}
    <main class="flex-1 container mx-auto px-6 py-6">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    @include('partials.footer')

    <script>
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggleSidebar');

    let sidebarLocked = false;

    // Klik tombol → buka sidebar
    toggleBtn.addEventListener('click', () => {
        sidebar.classList.remove('-translate-x-full');
        sidebarLocked = true;
    });

    // Hover tombol → buka sidebar
    function showSidebar() {
        if (!sidebarLocked) {
            sidebar.classList.remove('-translate-x-full');
        }
    }

    // Hover sidebar → tetap terbuka
    function keepSidebarOpen() {
        sidebarLocked = true;
    }

    // Keluar sidebar → tutup sidebar
    function hideSidebar() {
        sidebarLocked = false;
        sidebar.classList.add('-translate-x-full');
    }
</script>

</body>
</html>
