<?php

namespace Database\Seeders;

use App\Models\Part;
use App\Models\PartStock;
use App\Models\StockTransaction;
use App\Models\StockTransfer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data simulasi awal (10 sparepart alat berat + 5 transaksi contoh).
 * PERHATIAN: seeder ini menghapus semua data sparepart, stok, dan transaksi
 * sebelum mengisi ulang. Jangan dijalankan di server produksi yang sudah berisi data asli.
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(WarehouseSeeder::class);

        DB::transaction(function () {
            StockTransaction::query()->delete();
            StockTransfer::query()->delete();
            PartStock::query()->delete();
            Part::query()->delete();

            // [id, sku, nama, kategori, satuan, harga, min stok, [stok per gudang]]
            $parts = [
            ['P-101', 'CAT-1R-0750', 'Fuel Filter Spin-On High Efficiency', 'Filter', 'Pcs', 485000, 10, ['WH-MAIN' => 65, 'WH-BR1' => 14, 'WH-BR2' => 8, 'WH-BR3' => 18, 'WH-BR4' => 12, 'WH-BR5' => 6]],
            ['P-102', 'KOM-600-211-1340', 'Engine Oil Filter Cartridge PC200/300', 'Filter', 'Pcs', 390000, 12, ['WH-MAIN' => 80, 'WH-BR1' => 20, 'WH-BR2' => 15, 'WH-BR3' => 9, 'WH-BR4' => 16, 'WH-BR5' => 14]],
            ['P-103', 'HYD-708-2L-00300', 'Main Hydraulic Pump Seal Kit', 'Hydraulic', 'Set', 3450000, 3, ['WH-MAIN' => 14, 'WH-BR1' => 4, 'WH-BR2' => 2, 'WH-BR3' => 5, 'WH-BR4' => 3, 'WH-BR5' => 1]],
            ['P-104', 'UND-20Y-30-00014', 'Track Roller Assembly Heavy Duty', 'Undercarriage', 'Unit', 4200000, 4, ['WH-MAIN' => 24, 'WH-BR1' => 6, 'WH-BR2' => 4, 'WH-BR3' => 8, 'WH-BR4' => 2, 'WH-BR5' => 5]],
            ['P-105', 'LUB-SAE15W40-209L', 'Oli Mesin Diesel SAE 15W-40 CI-4 (Drum)', 'Oli & Pelumas', 'Drum', 7850000, 2, ['WH-MAIN' => 18, 'WH-BR1' => 5, 'WH-BR2' => 3, 'WH-BR3' => 4, 'WH-BR4' => 2, 'WH-BR5' => 3]],
            ['P-106', 'ELC-600-815-7650', 'Alternator Assembly 24V 90A', 'Electrical', 'Unit', 6750000, 2, ['WH-MAIN' => 9, 'WH-BR1' => 3, 'WH-BR2' => 2, 'WH-BR3' => 1, 'WH-BR4' => 2, 'WH-BR5' => 2]],
            ['P-107', 'ENG-6754-71-1210', 'Common Rail Fuel Injector Assy', 'Engine', 'Pcs', 8900000, 4, ['WH-MAIN' => 18, 'WH-BR1' => 6, 'WH-BR2' => 4, 'WH-BR3' => 6, 'WH-BR4' => 3, 'WH-BR5' => 4]],
            ['P-108', 'HYD-HOSE-R12-1IN', 'Hydraulic Hose High Pressure 1" x 2.5m', 'Hydraulic', 'Pcs', 920000, 6, ['WH-MAIN' => 40, 'WH-BR1' => 10, 'WH-BR2' => 7, 'WH-BR3' => 12, 'WH-BR4' => 8, 'WH-BR5' => 5]],
            ['P-109', 'UND-195-78-21331', 'Bucket Tooth Point Rock Chisel (Kuku Bucket)', 'Undercarriage', 'Pcs', 680000, 10, ['WH-MAIN' => 75, 'WH-BR1' => 18, 'WH-BR2' => 12, 'WH-BR3' => 20, 'WH-BR4' => 9, 'WH-BR5' => 15]],
            ['P-110', 'ELC-7861-93-1651', 'Hydraulic Oil Pressure Sensor', 'Electrical', 'Pcs', 1450000, 3, ['WH-MAIN' => 15, 'WH-BR1' => 4, 'WH-BR2' => 3, 'WH-BR3' => 5, 'WH-BR4' => 2, 'WH-BR5' => 3]],
            ];

            foreach ($parts as [$id, $sku, $name, $category, $unit, $price, $minStock, $stocks]) {
                Part::create([
                    'id' => $id, 'sku' => $sku, 'name' => $name, 'category' => $category,
                    'unit' => $unit, 'price' => $price, 'min_stock' => $minStock,
                    'created_at' => '2026-12-01 00:00:00', 'updated_at' => '2026-12-01 00:00:00',
                ]);
                foreach ($stocks as $warehouseId => $qty) {
                    PartStock::create(['part_id' => $id, 'warehouse_id' => $warehouseId, 'qty' => $qty]);
                }
            }

            // [id, waktu, jenis, part, gudang asal, gudang tujuan, qty, referensi, catatan]
            $transactions = [
            ['TX-20261207-01', '2026-12-07 08:30', 'IN', 'P-101', 'WH-MAIN', null, 30, 'PO-2026-1142 (PT Trakindo Utama)', 'Restock bulanan filter bahan bakar'],
            ['TX-20261207-02', '2026-12-07 09:15', 'TRANSFER', 'P-104', 'WH-MAIN', 'WH-BR1', 4, 'DO-MUT-089', 'Pengiriman rutin armada truk logistik ke Site Utara'],
            ['TX-20261207-03', '2026-12-07 10:05', 'OUT', 'P-103', 'WH-BR2', null, 1, 'WO-EXC-04 (Unit Excavator PC300-04)', 'Perbaikan kebocoran main pump HM 12.450'],
            ['TX-20261207-04', '2026-12-07 10:45', 'OUT', 'P-101', 'WH-BR5', null, 4, 'WO-DT-19 (Dump Truck HD785-19)', 'Periodic Service PS-500'],
            ['TX-20261207-05', '2026-12-07 11:20', 'TRANSFER', 'P-106', 'WH-MAIN', 'WH-BR3', 1, 'DO-MUT-090', 'Permintaan darurat workshop pelabuhan'],
            ];

            foreach ($transactions as [$id, $date, $type, $partId, $sourceWh, $destWh, $qty, $ref, $notes]) {
                StockTransaction::create([
                    'id' => $id, 'occurred_at' => $date, 'type' => $type, 'part_id' => $partId,
                    'source_wh' => $sourceWh, 'dest_wh' => $destWh, 'qty' => $qty,
                    'ref' => $ref, 'notes' => $notes,
                ]);
            }
        });
    }
}
