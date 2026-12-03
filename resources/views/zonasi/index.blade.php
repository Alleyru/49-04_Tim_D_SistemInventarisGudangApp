@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Zonasi & Rak Gudang</h2>
            <p class="text-muted mb-0">Data lorong, kode rak, dan kapasitas penyimpanan gudang.</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalZonasi">
            + Tambah Rak Baru
        </button>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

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

    {{-- Tabel Data Zonasi & Rak --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">Data Zonasi & Rak</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Nomor Lorong</th>
                            <th>Kode Rak</th>
                            <th>Kapasitas Fisik</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data_rak as $row)
                            <tr>
                                <td class="ps-3">{{ $loop->iteration }}</td>
                                <td class="fw-medium">{{ $row->nomor_lorong }}</td>
                                <td><code>{{ $row->kode_rak }}</code></td>
                                <td>{{ $row->kapasitas_fisik }}</td>
                                <td class="text-end pe-3">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('zonasi.edit', $row->id) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                        <form action="{{ route('zonasi.destroy', $row->id) }}" method="POST"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus data rak ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada data zonasi & rak gudang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah Rak Baru --}}
<div class="modal fade" id="modalZonasi" tabindex="-1" aria-labelledby="modalZonasiLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('zonasi.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-semibold" id="modalZonasiLabel">Tambah Zonasi & Rak</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="nomor_lorong" class="form-label">Nomor Lorong</label>
                        <input type="text" class="form-control" id="nomor_lorong" name="nomor_lorong" placeholder="Contoh: Lorong A-01" required>
                    </div>
                    <div class="col-md-6">
                        <label for="kode_rak" class="form-label">Kode Rak</label>
                        <input type="text" class="form-control" id="kode_rak" name="kode_rak" placeholder="Contoh: RK-A1-01" required>
                    </div>
                    <div class="col-md-6">
                        <label for="kapasitas_fisik" class="form-label">Kapasitas Fisik</label>
                        <input type="text" class="form-control" id="kapasitas_fisik" name="kapasitas_fisik" placeholder="Contoh: 500 Unit" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.querySelectorAll('.modal').forEach(function (modalEl) {
        modalEl.addEventListener('hidden.bs.modal', function () {
            var form = modalEl.querySelector('form');
            if (form) form.reset();
        });
    });
</script>
@endsection
