<?php

namespace App\Services;

use App\Models\Part;
use App\Models\PartStock;
use App\Models\StockTransaction;
use App\Models\StockTransfer;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StockService
{
    /** Ambil baris stok dengan row lock agar dua transaksi bersamaan tidak saling menimpa. */
    public function lockedStock(string $partId, string $warehouseId): PartStock
    {
        PartStock::firstOrCreate(
            ['part_id' => $partId, 'warehouse_id' => $warehouseId],
            ['qty' => 0]
        );

        return PartStock::where('part_id', $partId)
            ->where('warehouse_id', $warehouseId)
            ->lockForUpdate()
            ->firstOrFail();
    }

    /** Catat transaksi beserta petugas yang sedang login. */
    public function logTransaction(string $type, string $partId, string $sourceWh, ?string $destWh, int $qty, ?string $ref, ?string $notes, ?string $transferId = null): void
    {
        $user = Auth::user();

        StockTransaction::create([
            'id'          => 'TX-' . now()->format('ymd') . '-' . Str::upper(Str::random(5)),
            'occurred_at' => now(),
            'type'        => $type,
            'part_id'     => $partId,
            'source_wh'   => $sourceWh,
            'dest_wh'     => $destWh,
            'qty'         => $qty,
            'ref'         => filled($ref) ? $ref : '-',
            'notes'       => filled($notes) ? $notes : '-',
            'user_id'     => $user?->id,
            'user_name'   => $user?->name,
            'transfer_id' => $transferId,
        ]);
    }

    /**
     * Kirim mutasi: stok langsung berkurang di gudang asal, tetapi BELUM bertambah di gudang tujuan
     * sampai kiriman dikonfirmasi diterima (lihat receiveTransfer).
     */
    public function shipTransfer(string $partId, string $sourceWh, string $destWh, int $qty, ?string $ref, ?string $notes): StockTransfer
    {
        return DB::transaction(function () use ($partId, $sourceWh, $destWh, $qty, $ref, $notes) {
            $part   = Part::findOrFail($partId);
            $source = $this->lockedStock($partId, $sourceWh);

            if ($qty > $source->qty) {
                $whName = Warehouse::findOrFail($sourceWh)->name;
                abort(422, "Stok tidak mencukupi! Sisa di {$whName} hanya {$source->qty} {$part->unit}.");
            }

            $source->decrement('qty', $qty);

            $user = Auth::user();
            $transfer = StockTransfer::create([
                'id'              => 'TF-' . now()->format('ymd') . '-' . Str::upper(Str::random(5)),
                'part_id'         => $partId,
                'source_wh'       => $sourceWh,
                'dest_wh'         => $destWh,
                'qty'             => $qty,
                'status'          => StockTransfer::SHIPPED,
                'ref'             => filled($ref) ? $ref : '-',
                'notes'           => filled($notes) ? $notes : '-',
                'shipped_at'      => now(),
                'shipped_by'      => $user?->id,
                'shipped_by_name' => $user?->name,
            ]);

            $this->logTransaction('TRANSFER', $partId, $sourceWh, $destWh, $qty, $ref, $notes, $transfer->id);

            return $transfer;
        });
    }

    /** Konfirmasi barang diterima: stok gudang tujuan bertambah. Hanya admin gudang tujuan / Admin Pusat. */
    public function receiveTransfer(string $transferId, User $user): StockTransfer
    {
        return DB::transaction(function () use ($transferId, $user) {
            $transfer = StockTransfer::lockForUpdate()->findOrFail($transferId);

            abort_if($transfer->status !== StockTransfer::SHIPPED, 422, 'Kiriman ini sudah diproses sebelumnya.');
            abort_unless(
                $user->role === User::ROLE_ADMIN || $user->warehouse_id === $transfer->dest_wh,
                403,
                'Hanya admin gudang tujuan atau Admin Pusat yang dapat menerima kiriman ini.'
            );

            $this->lockedStock($transfer->part_id, $transfer->dest_wh)->increment('qty', $transfer->qty);

            $transfer->update([
                'status'           => StockTransfer::RECEIVED,
                'received_at'      => now(),
                'received_by'      => $user->id,
                'received_by_name' => $user->name,
            ]);

            return $transfer;
        });
    }

    /**
     * Batalkan (oleh pengirim) atau tolak (oleh penerima) kiriman yang masih dalam perjalanan.
     * Stok dikembalikan ke gudang asal.
     */
    public function cancelTransfer(string $transferId, User $user): StockTransfer
    {
        return DB::transaction(function () use ($transferId, $user) {
            $transfer = StockTransfer::lockForUpdate()->findOrFail($transferId);

            abort_if($transfer->status !== StockTransfer::SHIPPED, 422, 'Kiriman ini sudah diproses sebelumnya.');
            abort_unless(
                $user->role === User::ROLE_ADMIN
                    || in_array($user->warehouse_id, [$transfer->source_wh, $transfer->dest_wh], true),
                403,
                'Hanya admin gudang asal, gudang tujuan, atau Admin Pusat yang dapat membatalkan kiriman ini.'
            );

            $this->lockedStock($transfer->part_id, $transfer->source_wh)->increment('qty', $transfer->qty);

            $transfer->update([
                'status'            => StockTransfer::CANCELLED,
                'cancelled_at'      => now(),
                'cancelled_by'      => $user->id,
                'cancelled_by_name' => $user->name,
            ]);

            return $transfer;
        });
    }

    /**
     * Keluarkan banyak barang dari satu gudang. Semua berhasil atau semuanya dibatalkan.
     *
     * @param  array<int, array{partId: string, qty: int}>  $items
     * @return int jumlah jenis barang yang dikeluarkan
     */
    public function issueBatch(string $warehouseId, array $items, ?string $ref, ?string $notes): int
    {
        // Gabungkan baris part yang sama, urutkan agar urutan lock konsisten.
        $grouped = collect($items)
            ->groupBy('partId')
            ->map(fn ($rows) => (int) $rows->sum('qty'))
            ->sortKeys();

        DB::transaction(function () use ($grouped, $warehouseId, $ref, $notes) {
            $whName = Warehouse::findOrFail($warehouseId)->name;

            foreach ($grouped as $partId => $qty) {
                $part  = Part::findOrFail($partId);
                $stock = $this->lockedStock($partId, $warehouseId);

                if ($qty > $stock->qty) {
                    abort(422, "Stok {$part->sku} tidak mencukupi! Sisa di {$whName} hanya {$stock->qty} {$part->unit}.");
                }

                $stock->decrement('qty', $qty);
                $this->logTransaction('OUT', $partId, $warehouseId, null, $qty, $ref, $notes);
            }
        });

        return $grouped->count();
    }
}
