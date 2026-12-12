<?php

namespace Database\Seeders;

use App\Models\Warehouse;
use Illuminate\Database\Seeder;

/**
 * Data master gudang (1 utama + 5 cabang). Aman dijalankan berulang kali
 * (idempotent), dan WAJIB dijalankan sekali saat pertama kali deploy.
 */
class WarehouseSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['WH-MAIN', 'Gudang Utama', 'Utama', 'CENTRAL', 'Hub Pusat Logistik'],
            ['WH-BR1', 'Gudang Cabang 1', 'Cabang 1', 'BRANCH', 'Site Tambang Utara'],
            ['WH-BR2', 'Gudang Cabang 2', 'Cabang 2', 'BRANCH', 'Site Tambang Selatan'],
            ['WH-BR3', 'Gudang Cabang 3', 'Cabang 3', 'BRANCH', 'Workshop Pelabuhan'],
            ['WH-BR4', 'Gudang Cabang 4', 'Cabang 4', 'BRANCH', 'Proyek Infrastruktur Timur'],
            ['WH-BR5', 'Gudang Cabang 5', 'Cabang 5', 'BRANCH', 'Depot Armada Barat'],
        ];

        foreach ($rows as [$id, $name, $shortName, $type, $location]) {
            Warehouse::updateOrCreate(
                ['id' => $id],
                ['name' => $name, 'short_name' => $shortName, 'type' => $type, 'location' => $location]
            );
        }
    }
}
