@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">Edit Kendaraan</h5>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route('kendaraan.update', $kendaraan) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama Kendaraan</label>
                            <input type="text" class="form-control" name="nama_kendaraan" value="{{ old('nama_kendaraan', $kendaraan->nama_kendaraan) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis</label>
                            <select class="form-select" name="jenis" required>
                                @foreach (['Truck', 'Forklift', 'Pick-up', 'Troli'] as $j)
                                    <option value="{{ $j }}" @selected(old('jenis', $kendaraan->jenis) === $j)>{{ $j }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor Seri</label>
                            <input type="text" class="form-control" name="nomor_seri" value="{{ old('nomor_seri', $kendaraan->nomor_seri) }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" required>
                                @foreach (['Aktif', 'Servis'] as $s)
                                    <option value="{{ $s }}" @selected(old('status', $kendaraan->status) === $s)>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('kendaraan.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection