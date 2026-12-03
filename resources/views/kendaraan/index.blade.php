@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Armada Operasional</h2>
            <p class="text-muted mb-0">Data kendaraan operasional gudang.</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalKendaraan">
            + Tambah Kendaraan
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

    {{-- Kartu Ringkasan --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase small fw-semibold">Total Armada</h6>
                    <h2 class="fw-bold mb-1">{{ $total }}</h2>
                    <span class="text-muted small">Unit kendaraan</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase small fw-semibold">Armada Aktif</h6>
                    <h2 class="fw-bold text-success mb-1">{{ $aktif }}</h2>
                    <span class="text-muted small">Siap digunakan</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted text-uppercase small fw-semibold">Sedang Servis</h6>
                    <h2 class="fw-bold text-warning mb-1">{{ $servis }}</h2>
                    <span class="text-muted small">Dalam perawatan</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Data Kendaraan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">Data Kendaraan</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Nama Kendaraan</th>
                            <th>Jenis</th>
                            <th>Nomor Seri</th>
                            <th>Status</th>
                            @if (auth()->user()->isAdmin())
                                <th class="text-end pe-3">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftar as $k)
                            <tr>
                                <td class="ps-3">{{ $loop->iteration }}</td>
                                <td class="fw-medium">{{ $k->nama_kendaraan }}</td>
                                <td>{{ $k->jenis }}</td>
                                <td><code>{{ $k->nomor_seri }}</code></td>
                                <td>
                                    @if ($k->status === 'Aktif')
                                        <span class="badge bg-success">{{ $k->status }}</span>
                                    @else
                                        <span class="badge bg-warning text-dark">{{ $k->status }}</span>
                                    @endif
                                </td>
                                @if (auth()->user()->isAdmin())
                                    <td class="text-end pe-3">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('kendaraan.edit', $k) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                            <form method="post" action="{{ route('kendaraan.destroy', $k) }}"
                                                  onsubmit="return confirm('Hapus kendaraan ini beserta riwayat perawatannya?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}" class="text-center text-muted py-4">
                                    Belum ada data kendaraan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Bagian Riwayat Perawatan --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-semibold">Riwayat Perawatan</h5>
            @if ($dipilih && auth()->user()->isAdmin())
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalPerawatan">
                    + Tambah Perawatan
                </button>
            @endif
        </div>
        <div class="card-body p-0">
            @if ($dipilih)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Tanggal</th>
                                <th>Jenis Perawatan</th>
                                <th>Keterangan</th>
                                @if (auth()->user()->isAdmin())
                                    <th class="text-end pe-3">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($riwayat as $r)
                                <tr>
                                    <td class="ps-3">{{ \Carbon\Carbon::parse($r->tanggal)->format('d/m/Y') }}</td>
                                    <td>{{ $r->jenis_perawatan }}</td>
                                    <td>{{ $r->keterangan }}</td>
                                    @if (auth()->user()->isAdmin())
                                        <td class="text-end pe-3">
                                            <form method="post" action="{{ route('perawatan.destroy', $r) }}" class="d-inline"
                                                  onsubmit="return confirm('Hapus riwayat ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->isAdmin() ? 4 : 3 }}" class="text-center text-muted py-4">
                                        Belum ada riwayat perawatan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-4 text-center text-muted">
                    Tambahkan kendaraan terlebih dahulu untuk melihat riwayat perawatan.
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Modal Tambah Kendaraan --}}
<div class="modal fade" id="modalKendaraan" tabindex="-1" aria-labelledby="modalKendaraanLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="{{ route('kendaraan.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-semibold" id="modalKendaraanLabel">Tambah Kendaraan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nama_kendaraan" class="form-label">Nama Kendaraan</label>
                        <input type="text" class="form-control" id="nama_kendaraan" name="nama_kendaraan" maxlength="100" required>
                    </div>
                    <div class="col-md-6">
                        <label for="jenis" class="form-label">Jenis Kendaraan</label>
                        <select class="form-select" id="jenis" name="jenis" required>
                            <option value="" disabled selected hidden>Pilih</option>
                            <option value="Truck">Truck</option>
                            <option value="Forklift">Forklift</option>
                            <option value="Pick-up">Pick-up</option>
                            <option value="Troli">Troli</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="nomor_seri" class="form-label">Nomor Seri</label>
                        <input type="text" class="form-control" id="nomor_seri" name="nomor_seri" maxlength="50" required>
                    </div>
                    <div class="col-md-6">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Servis">Servis</option>
                        </select>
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

{{-- Modal Tambah Perawatan --}}
@if ($daftar->count() > 0 && auth()->user()->isAdmin())
<div class="modal fade" id="modalPerawatan" tabindex="-1" aria-labelledby="modalPerawatanLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="{{ route('perawatan.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-semibold" id="modalPerawatanLabel">Tambah Perawatan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="pilih_kendaraan" class="form-label">Kendaraan</label>
                    <select class="form-select" id="pilih_kendaraan" name="kendaraan_id" required>
                        @foreach ($daftar as $k)
                            <option value="{{ $k->id }}" @selected($dipilih && $dipilih->id === $k->id)>
                                {{ $k->nama_kendaraan }} ({{ $k->nomor_seri }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                    </div>
                    <div class="col-md-6">
                        <label for="jenis_perawatan" class="form-label">Jenis Perawatan</label>
                        <select class="form-select" id="jenis_perawatan" name="jenis_perawatan" onchange="cekLainnya(this, 'perawatan_lainnya')" required>
                            <option value="" disabled selected hidden>Pilih</option>
                            <option value="Ganti Oli">Ganti Oli</option>
                            <option value="Pemeriksaan">Pemeriksaan</option>
                            <option value="Servis Berkala">Servis Berkala</option>
                            <option value="Perbaikan">Perbaikan</option>
                            <option value="Lainnya">Lainnya (ketik sendiri)</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3 d-none" id="wrap_perawatan_lainnya">
                    <input type="text" id="perawatan_lainnya" name="perawatan_lainnya" class="form-control" maxlength="100" placeholder="Ketik jenis perawatan">
                </div>

                <div class="mb-0">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <textarea class="form-control" id="keterangan" name="keterangan" rows="2" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endif

<script>
    function cekLainnya(select, idInput) {
        var wrap = document.getElementById('wrap_' + idInput);
        var input = document.getElementById(idInput);
        var tampil = select.value === 'Lainnya';
        wrap.classList.toggle('d-none', !tampil);
        input.required = tampil;
        if (!tampil) input.value = '';
    }

    document.querySelectorAll('.modal').forEach(function (modalEl) {
        modalEl.addEventListener('hidden.bs.modal', function () {
            var form = modalEl.querySelector('form');
            if (form) form.reset();
            var wrap = document.getElementById('wrap_perawatan_lainnya');
            var input = document.getElementById('perawatan_lainnya');
            if (wrap && input) {
                wrap.classList.add('d-none');
                input.required = false;
            }
        });
    });
</script>
@endsection