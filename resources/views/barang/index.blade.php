@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Data Inventaris Barang</h2>
            <p class="text-muted mb-0">Daftar stok dan informasi barang gudang.</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalBarang">
            + Tambah Barang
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

    {{-- Tabel Data Barang --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">Daftar Barang</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Kode Barang</th>
                            <th>Merk</th>
                            <th>Nama Barang</th>
                            <th>Tipe</th>
                            <th>Jumlah</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($barangs as $barang)
                            <tr>
                                <td class="ps-3">{{ $loop->iteration }}</td>
                                <td><code>{{ $barang->kode_barang }}</code></td>
                                <td>{{ $barang->merk_barang }}</td>
                                <td class="fw-medium">{{ $barang->nama_barang }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $barang->tipe_barang }}</span></td>
                                <td>{{ $barang->jumlah_barang }}</td>
                                <td class="text-end pe-3">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                        <form action="{{ route('barang.destroy', $barang->id) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data barang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Data barang masih kosong.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah Barang --}}
<div class="modal fade" id="modalBarang" tabindex="-1" aria-labelledby="modalBarangLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('barang.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-semibold" id="modalBarangLabel">Tambah Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="kode_barang" class="form-label">Kode Barang</label>
                        <input type="text" class="form-control" id="kode_barang" name="kode_barang" maxlength="50" placeholder="Contoh: BRG001" required>
                    </div>
                    <div class="col-md-6">
                        <label for="merk_barang" class="form-label">Merk Barang</label>
                        <input type="text" class="form-control" id="merk_barang" name="merk_barang" maxlength="50" placeholder="Contoh: Asus" required>
                    </div>
                    <div class="col-12">
                        <label for="nama_barang" class="form-label">Nama Barang</label>
                        <input type="text" class="form-control" id="nama_barang" name="nama_barang" maxlength="100" placeholder="Contoh: Laptop ROG" required>
                    </div>
                    <div class="col-md-6">
                        <label for="tipe_barang" class="form-label">Tipe Barang</label>
                        <input type="text" class="form-control" id="tipe_barang" name="tipe_barang" maxlength="50" placeholder="Contoh: Elektronik" required>
                    </div>
                    <div class="col-md-6">
                        <label for="jumlah_barang" class="form-label">Jumlah Barang</label>
                        <input type="number" class="form-control" id="jumlah_barang" name="jumlah_barang" min="0" placeholder="Contoh: 10" required>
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
