@extends('layouts.master')

@section('content')

<h1 class="text-2xl font-bold mb-4">Edit Objek Wisata</h1>
<a href="{{ route('wisata.index') }}">Kembali</a>

<form action="{{ route('wisata.update', $place->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>Nama:</label><br>
    <input type="text" name="name" value="{{ $place->name }}"><br><br>

    <label>Deskripsi:</label><br>
    <textarea name="deskripsi">{{ $place->deskripsi }}</textarea><br><br>

    <label>Kategori:</label><br>
    <input type="text" name="kategori" value="{{ $place->kategori }}"><br><br>

    <label>Latitude:</label><br>
    <input type="text" name="latitude" value="{{ $place->latitude }}"><br><br>

    <label>Longitude:</label><br>
    <input type="text" name="longitude" value="{{ $place->longitude }}"><br><br>

    <label>Foto Baru:</label><br>
    <input type="file" name="gambar"><br><br>

    @if($place->foto)
        <img src="{{ asset('storage/public/places'.$place->foto) }}" width="120"><br><br>
    @endif

    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
</form>

@endsection
{{-- <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Objek Wisata</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        input, textarea {
            width: 300px;
        }
        img {
            margin-top: 10px;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<h2>Edit Objek Wisata</h2>

<form action="{{ route('objek-wisata.update', $objek->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <label>Nama</label><br>
    <input type="text" name="nama" value="{{ $objek->nama }}" required><br><br>

    <label>Kategori</label><br>
    <input type="text" name="kategori" value="{{ $objek->kategori }}"><br><br>

    <label>Deskripsi</label><br>
    <textarea name="deskripsi" rows="4">{{ $objek->deskripsi }}</textarea><br><br>

    <label>Latitude</label><br>
    <input type="text" name="latitude" value="{{ $objek->latitude }}" required><br><br>

    <label>Longitude</label><br>
    <input type="text" name="longitude" value="{{ $objek->longitude }}" required><br><br>

    <label>Gambar</label><br>
    <input type="file" name="gambar"><br>

    @if($objek->gambar)
        <img src="{{ asset('storage/' . $objek->gambar) }}" width="120">
    @endif

    <br><br>
    <button type="submit">Update</button>
</form>

<br>
<a href="{{ route('objek-wisata.index') }}">← Kembali</a>

</body>
</html>
(ini di edit.blade.php) --}}