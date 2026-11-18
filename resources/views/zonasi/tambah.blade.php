<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Rak Gudang - Laravel</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    <div class="container" style="max-width: 600px;">
        <h4>Form Tambah Zonasi & Rak Gudang</h4>
        
        <form action="{{ route('zonasi.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="nomor_lorong">Nomor Lorong</label>
                <input type="text" id="nomor_lorong" name="nomor_lorong" placeholder="Contoh: Lorong A-01" required>
            </div>
            
            <div class="form-group">
                <label for="kode_rak">Kode Rak</label>
                <input type="text" id="kode_rak" name="kode_rak" placeholder="Contoh: RK-A1-01" required>
            </div>
            
            <div class="form-group">
                <label for="kapasitas_fisik">Kapasitas Fisik</label>
                <input type="text" id="kapasitas_fisik" name="kapasitas_fisik" placeholder="Contoh: 500 Unit" required>
            </div>
            
            <div class="form-actions">
                <a href="{{ route('zonasi.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-success">Simpan Data</button>
            </div>
        </form>
    </div>

</body>
</html>