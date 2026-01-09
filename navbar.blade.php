<nav class="bg-white shadow-md w-full flex items-center justify-between px-6 py-4">

    <!-- Tombol Sidebar -->
    <button id="toggleSidebar" 
            class="text-green-700 text-2xl mr-4 hover:text-green-900"
            onmouseenter="showSidebar()">
        ☰
    </button>

    <h1 class="text-xl font-semibold text-green-700">
        WebGIS Wisata
    </h1>

    <ul class="flex space-x-6 text-gray-700">
        <li><a href="/" class="hover:text-green-700">Home</a></li>
        {{-- <li><a href="/tambah-wisata" class="hover:text-green-700">Tambah Wisata</a></li>
        <li><a href="/peta" class="hover:text-green-700">Peta</a></li> --}}
        <li><a href="/tentang" class="hover:text-green-700">Tentang</a></li>
    </ul>

</nav>
