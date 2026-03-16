<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mtokokomputer;

class Ctokokomputer extends Controller
    {
    public function tampil()
    {
 $tokokomputer = Mtokokomputer::all();
 return view('tokokomputer.tampil', compact('tokokomputer'));
   }
   public function tambah()
    {
 return view('tokokomputer.tambah');
    }

    public function simpan(Request $request)
    {
        $tokokomputer = new Mtokokomputer();
        $tokokomputer ->kode     =$request->kode;
        $tokokomputer ->merek    =$request->merek;
        $tokokomputer ->tipe  =$request->tipe;
        $tokokomputer ->spesifikasi  =$request->spesifikasi;
        $tokokomputer ->harga  =$request->harga;
        $tokokomputer ->stok  =$request->stok;
        $tokokomputer->save();

        return redirect()->route('tokokomputer.tampil')->with('status', ['judul' => 'Berhasil', 'pesan' => 'Data berhasil disimpan', 'icon' => 'success']);
    }
    public function edit (string $kode)
    {
        $tokokomputer = Mtokokomputer::where('kode', $kode)->first();
        return view ('tokokomputer.edit', compact('tokokomputer'));
    }

    public function simpan_edit(Request $request, string $kode)
    {
    
        $tokokomputer = Mtokokomputer::where('kode', $kode)->first();

        $tokokomputer->merek     = $request->merek;
        $tokokomputer->tipe   = $request->tipe;
        $tokokomputer->spesifikasi   = $request->spesifikasi;
        $tokokomputer->harga   = $request->harga;
        $tokokomputer->stok   = $request->stok;
        $tokokomputer->save();
    
        return redirect()->route('tokokomputer.tampil')->with('success', 'Data berhasil diperbarui');
    }
    public function hapus($kode)
    {
        $tokokomputer = Mtokokomputer::where('kode', $kode)->first();

        $tokokomputer->delete();
        return redirect()->route('tokokomputer.tampil')->with('success', 'Data toko komputer berhasil dihapus');
    }
}