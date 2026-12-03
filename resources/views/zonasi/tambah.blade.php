@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">Tambah Zonasi & Rak</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('zonasi.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="nomor_lorong" class="form-label">Nomor Lorong</label>
                            <input type="text" class="form-control" id="nomor_lorong" name="nomor_lorong" placeholder="Contoh: Lorong A-01" required>
                        </div>

                        <div class="mb-3">
                            <label for="kode_rak" class="form-label">Kode Rak</label>
                            <input type="text" class="form-control" id="kode_rak" name="kode_rak" placeholder="Contoh: RK-A1-01" required>
                        </div>

                        <div class="mb-4">
                            <label for="kapasitas_fisik" class="form-label">Kapasitas Fisik</label>
                            <input type="text" class="form-control" id="kapasitas_fisik" name="kapasitas_fisik" placeholder="Contoh: 500 Unit" required>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('zonasi.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
