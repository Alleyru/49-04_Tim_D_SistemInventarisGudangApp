@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">Tambah Data Barang</div>

                <div class="card-body">
                    <form action="{{ route('barang.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Kode Barang</label>
                            <input type="text" name="kode_barang" class="form-control" placeholder="Contoh: BRG001" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Merk Barang</label>
                            <input type="text" name="merk_barang" class="form-control" placeholder="Contoh: Asus" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Laptop ROG" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tipe Barang</label>
                            <input type="text" name="tipe_barang" class="form-control" placeholder="Contoh: Elektronik" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah Barang</label>
                            <input type="number" name="jumlah_barang" class="form-control" placeholder="Contoh: 10" required>
                        </div>

                        <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-success">Simpan Barang</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection