<?php

// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\ObjekWisataController;
// use App\Http\Controllers\MapController;
// use App\Http\Controllers\PlaceController;

// /*
// |--------------------------------------------------------------------------
// | Web Routes
// |--------------------------------------------------------------------------
// |
// | Di sini tempat mendefinisikan semua route web aplikasi.
// |
// */

// // Redirect halaman root ke daftar wisata
// Route::get('/', function () {
//     return redirect()->route('wisata.index');
// });

// // Route resource untuk CRUD Objek Wisata
// Route::resource('wisata', ObjekWisataController::class);

// // API untuk mengambil semua data wisata (digunakan di map)
// Route::get('/api/wisata', [ObjekWisataController::class, 'apiAll'])->name('wisata.apiAll');

// // Halaman peta
// Route::get('/map', [MapController::class, 'index'])->name('map.index');

// // Tambahan route /peta supaya link http://127.0.0.1:8000/peta tetap bisa dipakai
// Route::get('/peta', [MapController::class, 'index'])->name('map.peta');

// Route::apiResource('places', PlaceController::class);
// Route::get('/places/{place}/nearby', [PlaceController::class, 'nearby'])->name('places.nearby');


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlaceController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// halaman utama → peta
Route::get('/', [PlaceController::class, 'map'])->name('wisata.map');

// daftar semua tempat
Route::get('/places', [PlaceController::class, 'index'])->name('wisata.index');

// form tambah tempat
Route::get('/places/create', [PlaceController::class, 'create'])->name('wisata.create');

// simpan tempat baru
Route::post('/places', [PlaceController::class, 'store'])->name('wisata.store');

// form edit tempat
Route::get('/places/{place}/edit', [PlaceController::class, 'edit'])->name('wisata.edit');

// update data tempat
Route::put('/places/{place}/update', [PlaceController::class, 'update'])->name('wisata.update');

// hapus tempat
Route::delete('/places/{place}', [PlaceController::class, 'destroy'])->name('wisata.destroy');

Route::get('/test-store', function () {
    dd('ROUTE OK');
});
Route::get('/test-controller', [PlaceController::class, 'store']);
