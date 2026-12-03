@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">Edit Zonasi & Rak</h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('zonasi.update', $row->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nomor_lorong" class="form-label">Nomor Lorong</label>
                            <input type="text" class="form-control" id="nomor_lorong" name="nomor_lorong" value="{{ old('nomor_lorong', $row->nomor_lorong) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="kode_rak" class="form-label">Kode Rak</label>
                            <input type="text" class="form-control" id="kode_rak" name="kode_rak" value="{{ old('kode_rak', $row->kode_rak) }}" required>
                        </div>

                        <div class="mb-4">
                            <label for="kapasitas_fisik" class="form-label">Kapasitas Fisik</label>
                            <input type="text" class="form-control" id="kapasitas_fisik" name="kapasitas_fisik" value="{{ old('kapasitas_fisik', $row->kapasitas_fisik) }}" required>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('zonasi.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
