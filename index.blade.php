@extends('layouts.master')

@section('content')
<h1 class="text-3xl font-bold mb-6">Daftar Tempat Wisata</h1>

<!-- Flash message -->
@if(session('success'))
    <div class="bg-green-200 border border-green-400 text-green-800 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<!-- Tombol aksi -->
<div class="mb-5 flex items-center space-x-4">
    <a href="{{ route('wisata.create') }}" 
       class="bg-blue-500 text-white px-4 py-2 rounded shadow hover:bg-blue-600">
        + Tambah Data
    </a>
    <a href="{{ route('wisata.map') }}" 
       class="bg-green-500 text-white px-4 py-2 rounded shadow hover:bg-green-600">
        Lihat Peta Wisata
    </a>
</div>

<!-- Tabel daftar tempat -->
<div class="bg-white shadow rounded-xl p-6 overflow-x-auto">
    <table class="w-full border-collapse">
        <thead>
            <tr class="bg-gray-100">
                <th class="border p-3 text-left">Nama</th>
                <th class="border p-3 text-left">Koordinat</th>
                <th class="border p-3 text-left">Kategori</th>
                <th class="border p-3 text-left">Deskripsi</th>
                <th class="border p-3 text-left">Foto</th>
                <th class="border p-3 text-center">Aksi</th>
            </tr>
        </thead>

        <tbody>
        @forelse($places as $place)
            <tr class="border hover:bg-gray-50">
                <td class="p-3">{{ $place->name }}</td>
                <td class="p-3">{{ $place->kategori }}</td>
                <td class="p-3">{{ $place->deskripsi }}</td>
                <td class="p-3">
                    @if($place->foto)
                        <img src="{{ asset('storage/'.$place->foto) }}" 
                             alt="{{ $place->name }}" class="w-20 rounded shadow">
                    @else
                        -
                    @endif
                </td>
                <td class="p-3">{{ $place->latitude }}, {{ $place->longitude }}</td>
                <td class="p-3 text-center space-x-2">
                    <a href="{{ route('wisata.edit', $place->id) }}" 
                       class="text-blue-600 underline">
                        Edit
                    </a>

                    <form action="{{ route('wisata.destroy', $place->id) }}"   
                          method="POST" class="inline-block"
                          onsubmit="return confirm('Hapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="p-3 text-center">Belum ada data wisata</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
