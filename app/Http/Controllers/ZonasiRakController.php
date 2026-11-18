<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ZonasiRak;

class ZonasiRakController extends Controller
{
    // 1. Menampilkan seluruh data (Index / Read)
    public function index()
    {
        $data_rak = ZonasiRak::orderBy('id', 'desc')->get();
        return view('zonasi.index', compact('data_rak'));
    }

    // 2. Menampilkan form tambah data
    public function create()
    {
        return view('zonasi.tambah');
    }

    // 3. Menyimpan data baru ke database (Store / Create)
    public function store(Request $request)
    {
        $request->validate([
            'nomor_lorong' => 'required',
            'kode_rak' => 'required',
            'kapasitas_fisik' => 'required',
        ]);

        ZonasiRak::create([
            'nomor_lorong' => $request->nomor_lorong,
            'kode_rak' => $request->kode_rak,
            'kapasitas_fisik' => $request->kapasitas_fisik,
        ]);

        return redirect()->route('zonasi.index')->with('success', 'Data rak berhasil ditambahkan!');
    }

    // 4. Menampilkan form edit berdasarkan ID
    public function edit($id)
    {
        $row = ZonasiRak::findOrFail($id);
        return view('zonasi.edit', compact('row'));
    }

    // 5. Mengupdate data di database (Update)
    public function update(Request $request, $id)
    {
        $request->validate([
            'nomor_lorong' => 'required',
            'kode_rak' => 'required',
            'kapasitas_fisik' => 'required',
        ]);

        $rak = ZonasiRak::findOrFail($id);
        $rak->update([
            'nomor_lorong' => $request->nomor_lorong,
            'kode_rak' => $request->kode_rak,
            'kapasitas_fisik' => $request->kapasitas_fisik,
        ]);

        return redirect()->route('zonasi.index')->with('success', 'Data rak berhasil diupdate!');
    }

    // 6. Menghapus data (Delete)
    public function destroy($id)
    {
        $rak = ZonasiRak::findOrFail($id);
        $rak->delete();

        return redirect()->route('zonasi.index')->with('success', 'Data rak berhasil dihapus!');
    }
}