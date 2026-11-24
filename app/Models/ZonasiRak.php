<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZonasiRak extends Model
{
    use HasFactory;

    // Menentukan nama tabel secara manual agar sesuai dengan database
    protected $table = 'zonasi_rak';

    protected $fillable = [
        'nomor_lorong',
        'kode_rak',
        'kapasitas_fisik',
    ];
}