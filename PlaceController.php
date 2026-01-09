<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image; // pastikan ini ada
use Illuminate\Support\Facades\Storage;

class PlaceController extends Controller
{
    // Home → peta + list
    public function map()
    {
        $places = Place::all();
        return view('wisata.home', compact('places'));
    }

    // Daftar semua tempat
    public function index()
    {
        $places = Place::all();
        return view('wisata.index', compact('places'));
    }

    // Form tambah
    public function create()
    {
        $categories = Place::select('kategori')->distinct()->pluck('kategori');
        return view('wisata.create', compact('categories')); // atau edit

        return view('wisata.create');
    }

    // Simpan data
    public function store(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'kategori' => 'required|string|max:100',
        'deskripsi' => 'nullable|string',
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png', // 5MB
    ]);

    if ($request->hasFile('foto')) {
        $file = $request->file('foto');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->storeAs('places', $filename);
        $data['foto'] = 'places/'.$filename;
    }

    Place::create($data);

    return redirect()->route('wisata.index')
        ->with('success', 'Data berhasil ditambahkan');
}


    // Form edit
    public function edit(Place $place)
    {
        $categories = Place::select('kategori')->distinct()->pluck('kategori');
        // return view('wisata.edit', compact('categories')); // atau edit
        return view('wisata.edit', compact('place'));   
    }

    // Update data
    public function update(Request $request, Place $place)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        if ($request->hasFile('foto')) {
        if ($place->foto && file_exists(storage_path('app/public/'.$place->foto))) {
            unlink(storage_path('app/public/'.$place->foto));
        }
        $file = $request->file('foto');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->storeAs('places', $filename);
        $data['foto'] = 'places'.$filename;
        }


        $place->update($data);

        return redirect()->route('wisata.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    // Hapus data
    public function destroy(Place $place)
    {
        if ($place->foto && file_exists(storage_path('app/public/'.$place->foto))) {
            unlink(storage_path('app/public/'.$place->foto));
        }

        $place->delete();

        return redirect()->route('wisata.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
