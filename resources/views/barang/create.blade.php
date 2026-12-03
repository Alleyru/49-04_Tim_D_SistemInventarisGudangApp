@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">Tambah Data Barang</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('barang.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="kode_barang" class="form-label">Kode Barang</label>
                            <input type="text" class="form-control" id="kode_barang" name="kode_barang" placeholder="Contoh: BRG001" maxlength="50" required>
                        </div>

                        <div class="mb-3">
                            <label for="merk_barang" class="form-label">Merk Barang</label>
                            <input type="text" class="form-control" id="merk_barang" name="merk_barang" placeholder="Contoh: Asus" maxlength="50" required>
                        </div>

                        <div class="mb-3">
                            <label for="nama_barang" class="form-label">Nama Barang</label>
                            <input type="text" class="form-control" id="nama_barang" name="nama_barang" placeholder="Contoh: Laptop ROG" maxlength="100" required>
                        </div>

                        <div class="mb-3">
                            <label for="tipe_barang" class="form-label">Tipe Barang</label>
                            <input type="text" class="form-control" id="tipe_barang" name="tipe_barang" placeholder="Contoh: Elektronik" maxlength="50" required>
                        </div>

                        <div class="mb-4">
                            <label for="jumlah_barang" class="form-label">Jumlah Barang</label>
                            <input type="number" class="form-control" id="jumlah_barang" name="jumlah_barang" placeholder="Contoh: 10" min="0" required>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
