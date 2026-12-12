<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Produksi : hanya master gudang.
        // Lokal    : gudang + data simulasi (sparepart & transaksi contoh).
        if (app()->isProduction()) {
            $this->call(WarehouseSeeder::class);
        } else {
            $this->call(DemoDataSeeder::class);
        }
    }
}
