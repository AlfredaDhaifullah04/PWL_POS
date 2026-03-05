<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['supplier_id' => 1, 'supplier_kode' => 'SUP01', 'supplier_nama' => 'PT Sumber Makmur', 'supplier_alamat' => 'Jl. Merdeka 1'],
            ['supplier_id' => 2, 'supplier_kode' => 'SUP02', 'supplier_nama' => 'CV Maju Jaya', 'supplier_alamat' => 'Jl. Sudirman 2'],
            ['supplier_id' => 3, 'supplier_kode' => 'SUP03', 'supplier_nama' => 'UD Sejahtera', 'supplier_alamat' => 'Jl. Diponegoro 3'],
        ];

        DB::table('m_supplier')->insert($data);
    }
}