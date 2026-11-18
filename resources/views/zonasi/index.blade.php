<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul Zonasi & Rak Gudang - Laravel</title>
    <!-- Memanggil CSS kustom dari folder public -->
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    <div class="container">
        <h2>Data Zonasi & Rak Gudang</h2>
        
        <!-- Tombol Tambah Data -->
        <a href="{{ route('zonasi.create') }}" class="btn btn-primary">+ Tambah Rak Baru</a>

        <!-- Pesan Sukses jika ada aksi berhasil -->
        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 10px; margin: 15px 0; border-radius: 4px;">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tabel Data -->
        <table>
            <thead>
                <tr>
                    <th width="8%">No</th>
                    <th>Nomor Lorong</th>
                    <th>Kode Rak</th>
                    <th>Kapasitas Fisik</th>
                    <th width="20%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data_rak as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $row->nomor_lorong }}</td>
                    <td>{{ $row->kode_rak }}</td>
                    <td>{{ $row->kapasitas_fisik }}</td>
                    <td>
                        <a href="{{ route('zonasi.edit', $row->id) }}" class="btn btn-warning">Edit</a>
                        
                        <!-- Form Delete dengan metode DELETE khas Laravel -->
                        <form action="{{ route('zonasi.destroy', $row->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data rak ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #7f8c8d;">Belum ada data zonasi & rak gudang.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>