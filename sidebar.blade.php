<div id="sidebar"
     class="fixed top-0 left-0 h-full w-64 bg-white shadow-lg transform -translate-x-full 
            transition-transform duration-300 z-50"
     onmouseenter="keepSidebarOpen()"
     onmouseleave="hideSidebar()">

    <div class="p-6">
        <h2 class="text-lg font-semibold text-green-700 mb-4">Menu</h2>

        <ul class="space-y-3 text-gray-700">
            <li><a href="/" class="block hover:text-green-700">Home</a></li>
            {{-- <li><a href="/tambah-wisata" class="block hover:text-green-700">Tambah Wisata</a></li>
            <li><a href="/peta" class="block hover:text-green-700">Peta</a></li> --}}
            <li><a href="/tentang" class="block hover:text-green-700">Tentang</a></li>
        </ul>
    </div>

</div>