<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenjualanDetailSeeder extends Seeder
{
    public function run(): void
    {
        $data = [];
        $detailId = 1;
        for ($i = 1; $i <= 10; $i++) { // 10 transaksi penjualan
            // Pilih 3 barang unik untuk setiap transaksi
            $barangIds = range(1, 15);
            shuffle($barangIds);
            for ($j = 0; $j < 3; $j++) {
                $data[] = [
                    'detail_id' => $detailId++,
                    'penjualan_id' => $i,
                    'barang_id' => $barangIds[$j],
                    'harga' => rand(10000, 50000),
                    'jumlah' => rand(1, 5),
                ];
            }
        }
        DB::table('t_penjualan_detail')->insert($data);
    }
}