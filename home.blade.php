@extends('layouts.master')

@section('content')

<h1 class="text-2xl font-bold mb-4">Peta & Daftar Tempat Wisata</h1>

<!-- Tombol tambah -->
<a href="{{ route('wisata.create') }}"
   class="inline-block mb-4 bg-blue-600 text-white px-4 py-2 rounded">
   + Tambah Wisata
</a>

<!-- PETA -->
<div id="map" style="height: 400px;" class="mb-6"></div>

<!-- TABEL -->
<div class="bg-white shadow rounded p-4">
<table class="w-full border">
    <thead>
        <tr class="bg-gray-100">
            <th class="border p-3">Nama</th>
            <th class="border p-3">Koordinat</th>
            <th class="border p-3">Kategori</th>
            <th class="border p-3">Deskripsi</th>
            <th class="border p-3">Foto</th>
            <th class="border p-3">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($places as $place)
        <tr>
            <td class="border p-3">{{ $place->name }}</td>
            <td class="border p-3">
                {{ $place->latitude }}, {{ $place->longitude }}
            </td>
            <td class="border p-3">{{ $place->kategori }}</td>
            <td class="border p-3">{{ $place->deskripsi }}</td>
            <td class="border p-3">
                @if($place->foto)
                    <img src="{{ asset('storage/'.$place->foto) }}" 
                         alt="{{ $place->name }}" class="w-20 rounded shadow">
                @else
                    -
                @endif
            </td>
            <td class="border p-3">
                <a href="{{ route('wisata.edit', $place->id) }}" class="text-blue-600">Edit</a>

                <form action="{{ route('wisata.destroy', $place->id) }}"
                      method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Hapus data?')"
                            class="text-red-600">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>

<!-- GOOGLE MAPS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<div id="map" style="height: 400px;" class="mb-6"></div>

<script>
let map = L.map('map').setView([-6.9298, 107.6186], 13);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// contoh marker
@foreach($places as $place)
    @if($place->latitude && $place->longitude)
        L.marker([{{ $place->latitude }}, {{ $place->longitude }}])
         .addTo(map)
         .bindPopup(`
            <b>{{ $place->name }}</b><br>
                    {{ $place->deskripsi ?? '' }}<br><br>
                    <a href="https://www.google.com/maps?q={{ $place->latitude }},{{ $place->longitude }}"
                       target="_blank">
                        Buka di Google Maps
                    </a>
         `);
        //  .bindPopup("<strong>{{ $place->name }}</strong><br>Kategori: {{ $place->kategori }}");
    @endif
@endforeach 
</script>
@endsection

{{-- @extends('layouts.master')
