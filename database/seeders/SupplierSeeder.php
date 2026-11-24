<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'kode_supplier' => 'SUP001',
                'nama_supplier' => 'PT Sumber Makmur',
                'alamat' => 'Jl. Asia Afrika No. 10, Bandung',
                'legalitas' => 'NIB',
                'nomor_legalitas' => 'NIB-001',
                'pic' => 'Andi Saputra',
                'jabatan' => 'Manager',
                'telepon' => '081234567890',
                'email' => 'sumbermakmur@example.com',
            ],
            [
                'kode_supplier' => 'SUP002',
                'nama_supplier' => 'CV Berkah Jaya',
                'alamat' => 'Jl. Soekarno Hatta No. 25, Bandung',
                'legalitas' => 'SIUP',
                'nomor_legalitas' => 'SIUP-002',
                'pic' => 'Budi Santoso',
                'jabatan' => 'Direktur',
                'telepon' => '081298765432',
                'email' => 'berkahjaya@example.com',
            ],
            [
                'kode_supplier' => 'SUP003',
                'nama_supplier' => 'PT Mitra Sejahtera',
                'alamat' => 'Jl. Cibaduyut No. 15, Bandung',
                'legalitas' => 'NIB',
                'nomor_legalitas' => 'NIB-003',
                'pic' => 'Citra Amelia',
                'jabatan' => 'Staff',
                'telepon' => '082112345678',
                'email' => 'mitrasejahtera@example.com',
            ],
        ];

        foreach ($suppliers as $supplier) {
            DB::table('supplier')->updateOrInsert(
                ['kode_supplier' => $supplier['kode_supplier']],
                array_merge($supplier, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
