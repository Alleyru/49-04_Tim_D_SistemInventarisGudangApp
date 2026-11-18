@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">Edit Data Barang</div>

                <div class="card-body">
                    <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Kode Barang</label>
                            <input type="text" name="kode_barang" class="form-control" value="{{ $barang->kode_barang }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Merk Barang</label>
                            <input type="text" name="merk_barang" class="form-control" value="{{ $barang->merk_barang }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control" value="{{ $barang->nama_barang }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tipe Barang</label>
                            <input type="text" name="tipe_barang" class="form-control" value="{{ $barang->tipe_barang }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah Barang</label>
                            <input type="number" name="jumlah_barang" class="form-control" value="{{ $barang->jumlah_barang }}" required>
                        </div>

                        <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-warning">Update Barang</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection