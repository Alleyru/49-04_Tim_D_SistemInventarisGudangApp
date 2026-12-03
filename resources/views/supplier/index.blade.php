@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Manajemen Supplier Gudang</h2>
            <p class="text-muted mb-0">Data pemasok, legalitas, dan kontak PIC gudang.</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalSupplier">
            + Tambah Supplier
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

    {{-- Tabel Data Supplier --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <h5 class="mb-0 fw-semibold">Data Supplier</h5>
                <span class="text-muted small">({{ $totalData }} data)</span>
            </div>
            <form method="get" action="{{ route('suppliers.index') }}" class="d-flex gap-2">
                <input type="text" name="q" value="{{ $keyword }}" class="form-control form-control-sm"
                       style="min-width: 240px;" placeholder="Cari kode, nama, PIC, legalitas, telepon...">
                <button type="submit" class="btn btn-sm btn-outline-secondary">Cari</button>
                @if ($keyword !== '')
                    <a href="{{ route('suppliers.index') }}" class="btn btn-sm btn-outline-warning">Reset</a>
                @endif
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Kode</th>
                            <th>Nama Supplier</th>
                            <th>Alamat Kantor</th>
                            <th>Legalitas</th>
                            <th>No. Legalitas</th>
                            <th>PIC</th>
                            <th>Jabatan</th>
                            <th>Telepon</th>
                            <th>Email</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($suppliers as $row)
                            <tr>
                                <td class="ps-3">{{ $loop->iteration }}</td>
                                <td><code>{{ $row->kode_supplier }}</code></td>
                                <td class="fw-medium">{{ $row->nama_supplier }}</td>
                                <td>{!! nl2br(e($row->alamat)) !!}</td>
                                <td><span class="badge bg-primary">{{ $row->legalitas }}</span></td>
                                <td>{{ $row->nomor_legalitas ?: '-' }}</td>
                                <td>{{ $row->pic }}</td>
                                <td>{{ $row->jabatan ?: '-' }}</td>
                                <td>{{ $row->telepon }}</td>
                                <td>{{ $row->email }}</td>
                                <td class="text-end pe-3">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('suppliers.index', ['edit' => $row->id]) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                        <form action="{{ route('suppliers.destroy', $row->id) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center text-muted py-4">
                                    Belum ada data supplier.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah Supplier --}}
<div class="modal fade" id="modalSupplier" tabindex="-1" aria-labelledby="modalSupplierLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('suppliers.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-semibold" id="modalSupplierLabel">Tambah Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="kode_supplier" class="form-label">Kode Supplier <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="kode_supplier" name="kode_supplier" maxlength="20" required>
                    </div>
                    <div class="col-md-6">
                        <label for="nama_supplier" class="form-label">Nama Supplier <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_supplier" name="nama_supplier" maxlength="100" required>
                    </div>
                    <div class="col-12">
                        <label for="alamat" class="form-label">Alamat Kantor <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="2" required></textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="legalitas" class="form-label">Legalitas <span class="text-danger">*</span></label>
                        <select class="form-select" id="legalitas" name="legalitas" required>
                            <option value="" disabled selected hidden>Pilih</option>
                            @foreach (['PT', 'CV', 'UD', 'Koperasi', 'Firma', 'Lainnya'] as $opsi)
                                <option value="{{ $opsi }}">{{ $opsi }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="nomor_legalitas" class="form-label">Nomor Legalitas</label>
                        <input type="text" class="form-control" id="nomor_legalitas" name="nomor_legalitas" maxlength="50">
                    </div>
                    <div class="col-md-6">
                        <label for="pic" class="form-label">PIC Supplier <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="pic" name="pic" maxlength="100" required>
                    </div>
                    <div class="col-md-6">
                        <label for="jabatan" class="form-label">Jabatan PIC</label>
                        <input type="text" class="form-control" id="jabatan" name="jabatan" maxlength="100">
                    </div>
                    <div class="col-md-6">
                        <label for="telepon" class="form-label">Telepon <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="telepon" name="telepon" maxlength="20" required>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" maxlength="100" required>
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

{{-- Modal Edit Supplier --}}
@if ($dataEdit)
<div class="modal fade" id="modalEditSupplier" tabindex="-1" aria-labelledby="modalEditSupplierLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('suppliers.update', $dataEdit->id) }}" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-semibold" id="modalEditSupplierLabel">Edit Supplier</h5>
                <a href="{{ route('suppliers.index') }}" class="btn-close" aria-label="Close"></a>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="edit_kode_supplier" class="form-label">Kode Supplier <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_kode_supplier" name="kode_supplier" maxlength="20"
                               value="{{ old('kode_supplier', $dataEdit->kode_supplier) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="edit_nama_supplier" class="form-label">Nama Supplier <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nama_supplier" name="nama_supplier" maxlength="100"
                               value="{{ old('nama_supplier', $dataEdit->nama_supplier) }}" required>
                    </div>
                    <div class="col-12">
                        <label for="edit_alamat" class="form-label">Alamat Kantor <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="edit_alamat" name="alamat" rows="2" required>{{ old('alamat', $dataEdit->alamat) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="edit_legalitas" class="form-label">Legalitas <span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_legalitas" name="legalitas" required>
                            @foreach (['PT', 'CV', 'UD', 'Koperasi', 'Firma', 'Lainnya'] as $opsi)
                                <option value="{{ $opsi }}" @selected(old('legalitas', $dataEdit->legalitas) === $opsi)>{{ $opsi }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="edit_nomor_legalitas" class="form-label">Nomor Legalitas</label>
                        <input type="text" class="form-control" id="edit_nomor_legalitas" name="nomor_legalitas" maxlength="50"
                               value="{{ old('nomor_legalitas', $dataEdit->nomor_legalitas) }}">
                    </div>
                    <div class="col-md-6">
                        <label for="edit_pic" class="form-label">PIC Supplier <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_pic" name="pic" maxlength="100"
                               value="{{ old('pic', $dataEdit->pic) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="edit_jabatan" class="form-label">Jabatan PIC</label>
                        <input type="text" class="form-control" id="edit_jabatan" name="jabatan" maxlength="100"
                               value="{{ old('jabatan', $dataEdit->jabatan) }}">
                    </div>
                    <div class="col-md-6">
                        <label for="edit_telepon" class="form-label">Telepon <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_telepon" name="telepon" maxlength="20"
                               value="{{ old('telepon', $dataEdit->telepon) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="edit_email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="edit_email" name="email" maxlength="100"
                               value="{{ old('email', $dataEdit->email) }}" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endif

<script>
    var modalTambah = document.getElementById('modalSupplier');
    if (modalTambah) {
        modalTambah.addEventListener('hidden.bs.modal', function () {
            var form = modalTambah.querySelector('form');
            if (form) form.reset();
        });
    }

    @if ($dataEdit)
    document.addEventListener('DOMContentLoaded', function () {
        var modalEdit = document.getElementById('modalEditSupplier');
        if (modalEdit && window.bootstrap) {
            new window.bootstrap.Modal(modalEdit).show();
            modalEdit.addEventListener('hidden.bs.modal', function () {
                window.location.href = "{{ route('suppliers.index') }}";
            });
        }
    });
    @endif
</script>
@endsection
