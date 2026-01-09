@extends('layouts.master')

@section('content')

<h1 class="text-3xl font-bold mb-6">Peta Objek Wisata</h1>

<!-- Card wrapper -->
<div class="bg-white shadow rounded-xl p-6">

    <!-- Peta -->
    <div id="map" class="w-full rounded-xl" style="height: 600px;"></div>

</div>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
    // Peta default pusat Surabaya
    var map = L.map('map').setView([-7.250445, 112.768845], 12);

    // Layer OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
    }).addTo(map);

    // Ambil data wisata dari API
    fetch('/api/wisata')
        .then(response => response.json())
        .then(data => {
            var bounds = [];

            data.forEach(w => {
                // Marker untuk setiap titik
                var marker = L.marker([w.latitude, w.longitude]).addTo(map);

                marker.bindPopup(`
                    <div style="min-width: 150px">
                        <strong>${w.nama}</strong><br>
                        <span>${w.deskripsi ?? ''}</span>
                    </div>
                `);

                bounds.push([w.latitude, w.longitude]);
            });

            // Zoom otomatis agar semua marker terlihat
            if (bounds.length > 0) {
                map.fitBounds(bounds);
            }
        })
        .catch(err => console.error('Gagal mengambil data wisata:', err));
</script>

@endsection
