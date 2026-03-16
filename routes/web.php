<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Ctokokomputer;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('welcome');
})->name('home');

Route::get('/home2', function () {
    return view('welcome2');
})->name('home2');


Route::get('/tokokomputer', [Ctokokomputer::class, 'tampil'])->name('tokokomputer.tampil');
Route::get('/tokokomputer/tambah', [Ctokokomputer::class, 'tambah'])->name('tokokomputer.tambah');
Route::post('/tokokomputer/simpan', [Ctokokomputer::class, 'simpan'])->name('tokokomputer.simpan');
Route::get('/tokokomputer/{id}/edit', [Ctokokomputer::class, 'edit'])->name('tokokomputer.edit');
Route::put('/tokokomputer/{id}/simpan_edit', [Ctokokomputer::class, 'simpan_edit'])->name('tokokomputer.simpan_edit');
Route::delete('/guru/hapus/{id}', [Ctokokomputer::class, 'hapus'])->name('tokokomputer.hapus');
