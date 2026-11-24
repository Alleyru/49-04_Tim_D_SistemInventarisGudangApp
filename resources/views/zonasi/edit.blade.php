<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Rak Gudang - Laravel</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    <div class="container" style="max-width: 600px;">
        <h4>Form Edit Zonasi & Rak Gudang</h4>
        
        <form action="{{ route('zonasi.update', $row->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="nomor_lorong">Nomor Lorong</label>
                <input type="text" id="nomor_lorong" name="nomor_lorong" value="{{ $row->nomor_lorong }}" required>
            </div>
            
            <div class="form-group">
                <label for="kode_rak">Kode Rak</label>
                <input type="text" id="kode_rak" name="kode_rak" value="{{ $row->kode_rak }}" required>
            </div>
            
            <div class="form-group">
                <label for="kapasitas_fisik">Kapasitas Fisik</label>
                <input type="text" id="kapasitas_fisik" name="kapasitas_fisik" value="{{ $row->kapasitas_fisik }}" required>
            </div>
            
            <div class="form-actions">
                <a href="{{ route('zonasi.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-success">Update Data</button>
            </div>
        </form>
    </div>

</body>
</html>