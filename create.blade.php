@extends('layouts.master')

@section('content')
<h1 class="text-2xl font-bold mb-4">Tambah Tempat Wisata</h1>

@if(session('success'))
    <div class="bg-green-200 border border-green-400 text-green-800 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<form action="{{ route('wisata.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label class="block font-semibold">Nama Tempat</label>
        <input type="text" name="name" class="border w-full p-2" required>
    </div>

    <<div class="mb-3">
    <label>Kategori</label>
    <input type="text" name="kategori" list="kategori-list" class="border w-full p-2" required
           value="{{ old('kategori', $place->kategori ?? '') }}"> <datalist id="kategori-list">
        @foreach($categories as $cat)
            <option value="{{ $cat }}"></option>
        @endforeach
    </datalist>
    </div>
    <div class="mb-3">
        <label class="block font-semibold">Deskripsi</label>
        <textarea name="deskripsi" class="border w-full p-2"></textarea>
    </div>

    <div class="mb-3">
        <label class="block font-semibold">Latitude</label>
        <input type="text" name="latitude" class="border w-full p-2" required>
    </div>

    <div class="mb-3">
        <label class="block font-semibold">Longitude</label>
        <input type="text" name="longitude" class="border w-full p-2" required>
    </div>

    <div class="mb-3">
        <label class="block font-semibold">Foto</label>
        <input type="file" name="foto" class="border w-full p-2">
    </div>

    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
</form>

<hr class="my-6">

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<div id="map" style="height: 400px;" class="mb-4"></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    var map = L.map('map').setView([-2.5489, 118.0149], 5);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    var marker = null;

    map.on('click', function (e) {
        let lat = e.latlng.lat.toFixed(6);
        let lng = e.latlng.lng.toFixed(6);

        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;

        if (marker) {
            map.removeLayer(marker);
        }

        marker = L.marker([lat, lng]).addTo(map);
    });

});
</script>

<div id="map" style="height: 400px;"></div>

<script>
var map = L.map('map').setView([-2.5489, 118.0149], 5);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(map);

var marker;

map.on('click', function(e) {
    let lat = e.latlng.lat;
    let lng = e.latlng.lng;

    document.getElementById('latitude').value = lat;
    document.getElementById('longitude').value = lng;

    if (marker) map.removeLayer(marker);
    marker = L.marker([lat, lng]).addTo(map);
});
</script>
@endsection
