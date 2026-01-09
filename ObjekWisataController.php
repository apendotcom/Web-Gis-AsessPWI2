<?php

namespace App\Http\Controllers;

use App\Models\ObjekWisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ObjekWisataController extends Controller
{
    public function index()
    {
        $wisata = ObjekWisata::all();
        return view('wisata.index', compact('wisata'));
    }

    public function create()
    {
        return view('wisata.create');
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'nama' => 'required',
        'deskripsi' => 'nullable',
        'kategori' => 'nullable',
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
        'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
    ]);

    if ($request->hasFile('gambar')) {
        $filename = time().'_'.$request->gambar->getClientOriginalName();
        $request->gambar->storeAs('wisata', $filename, 'public');
        $validated['gambar'] = $filename;
    }

    ObjekWisata::create($validated);

    return redirect()->route('wisata.index')->with('success', 'Data berhasil ditambahkan!');
}

    public function edit(ObjekWisata $wisata)
    {
        return view('wisata.edit', ['wisata' => $wisata]);
    }

    public function update(Request $request, ObjekWisata $wisata)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'deskripsi' => 'nullable',
            'kategori' => 'nullable',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // Upload foto baru
        if ($request->hasFile('gambar')) {
            $filename = time().'_'.$request->gambar->getClientOriginalName();
            $request->gambar->Storage('wisata', $filename, 'public');
            $validated['gambar'] = $filename;
        }

        $wisata->update($validated);

        return redirect()->route('wisata.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(ObjekWisata $wisata)
    {
        if ($wisata->gambar) {
            Storage::disk('public')->delete('wisata/'.$wisata->gambar);
        }

        $wisata->delete();

        return redirect()->route('wisata.index')->with('success', 'Data berhasil dihapus!');
    }
    public function apiAll()
    {
        return ObjekWisata::all();
    }
}


// class ObjekWisataController extends Controller
// {
//     public function index()
//     {
//         $data = ObjekWisata::orderBy('id', 'desc')->get();
//         return view('wisata.index', compact('data'));
//     }

//     public function create()
//     {
//         return view('wisata.create');
//     }

//     public function store(Request $request)
//     {
//         $request->validate([
//             'nama' => 'required',
//             'deskripsi' => 'nullable',
//             'kategori' => 'nullable',
//             'latitude' => 'nullable|numeric',
//             'longitude' => 'nullable|numeric',
//             'gambar' => 'nullable|image|max:2048',
//         ]);

//         $path = null;
//         if ($request->hasFile('gambar')) {
//             $path = $request->file('gambar')->store('wisata', 'public');
//         }

//         ObjekWisata::create([
//             'nama' => $request->nama,
//             'deskripsi' => $request->deskripsi,
//             'kategori' => $request->kategori,
//             'latitude' => $request->latitude,
//             'longitude' => $request->longitude,
//             'gambar' => $path,
//         ]);

//         return redirect()->route('wisata.index')->with('success', 'Data berhasil ditambahkan');
//     }

//     public function show(ObjekWisata $wisata)
//     {
//         return view('wisata.show', compact('wisata'));
//     }

//     public function edit(ObjekWisata $wisata)
//     {
//         return view('wisata.edit', compact('wisata'));
//     }

//     public function update(Request $request, ObjekWisata $wisata)
//     {
//         $request->validate([
//             'nama' => 'required',
//         ]);

//         $path = $wisata->gambar;

//         if ($request->hasFile('gambar')) {
//             if ($path) {
//                 \Storage::disk('public')->delete($path);
//             }

//             $path = $request->file('gambar')->store('wisata', 'public');
//         }

//         $wisata->update([
//             'nama' => $request->nama,
//             'deskripsi' => $request->deskripsi,
//             'kategori' => $request->kategori,
//             'latitude' => $request->latitude,
//             'longitude' => $request->longitude,
//             'gambar' => $path,
//         ]);

//         return redirect()->route('wisata.index')->with('success', 'Data berhasil diperbarui');
//     }

//     public function destroy(ObjekWisata $wisata)
//     {
//         if ($wisata->gambar) {
//             \Storage::disk('public')->delete($wisata->gambar);
//         }

//         $wisata->delete();
//         return redirect()->route('wisata.index')->with('success', 'Data berhasil dihapus');
//     }

//     public function apiAll()
//     {
//         return ObjekWisata::all();
//     }
// }
