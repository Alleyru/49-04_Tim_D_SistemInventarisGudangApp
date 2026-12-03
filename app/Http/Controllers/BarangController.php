<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barangs = \App\Models\Barang::all(); 
        
        return view('barang.index', compact('barangs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('barang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_barang'   => 'required|unique:barangs,kode_barang',
            'merk_barang'   => 'required',
            'nama_barang'   => 'required',
            'tipe_barang'   => 'required',
            'jumlah_barang' => 'required|numeric',
        ]);

        \App\Models\Barang::create([
            'kode_barang'   => $request->kode_barang,
            'merk_barang'   => $request->merk_barang,
            'nama_barang'   => $request->nama_barang,
            'tipe_barang'   => $request->tipe_barang,
            'jumlah_barang' => $request->jumlah_barang,
        ]);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $barang = \App\Models\Barang::findOrFail($id);

        return view('barang.edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'kode_barang'   => 'required|unique:barangs,kode_barang,' . $id,
            'merk_barang'   => 'required',
            'nama_barang'   => 'required',
            'tipe_barang'   => 'required',
            'jumlah_barang' => 'required|numeric',
        ]);

        $barang = \App\Models\Barang::findOrFail($id);
        $barang->update([
            'kode_barang'   => $request->kode_barang,
            'merk_barang'   => $request->merk_barang,
            'nama_barang'   => $request->nama_barang,
            'tipe_barang'   => $request->tipe_barang,
            'jumlah_barang' => $request->jumlah_barang,
        ]);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $barang = \App\Models\Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil dihapus.');
    }
}
