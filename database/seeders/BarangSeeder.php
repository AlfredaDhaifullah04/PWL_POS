<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $data = [];
        $kode = 1;
        for ($i = 1; $i <= 15; $i++) {
            $data[] = [
                'barang_id' => $i,
                'kategori_id' => (($i - 1) % 5) + 1, // 5 kategori
                'barang_kode' => 'BRG' . str_pad($kode, 3, '0', STR_PAD_LEFT),
                'barang_nama' => 'Barang ' . $i,
                'harga_beli' => rand(5000, 20000),
                'harga_jual' => rand(21000, 50000),
            ];
            $kode++;
        }
        DB::table('m_barang')->insert($data);
    }
}