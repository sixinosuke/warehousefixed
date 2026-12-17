<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\PartStock;
use App\Models\StockTransaction;
use App\Models\StockTransfer;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\StockService;
use Database\Seeders\WarehouseSeeder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Services\FcmNotificationService;

class WmsController extends Controller
{
    /** Batas jumlah transaksi yang dikirim ke dashboard (yang terbaru). */
    private const TX_LIMIT = 2000;

    /**
     * Admin gudang cabang boleh MENGIRIM (mutasi) stok dari gudangnya ke gudang lain.
     * Ubah ke false bila mutasi keluar juga ingin dilarang total.
     */
    private const BRANCH_CAN_TRANSFER_OUT = true;

    public function __construct(private StockService $stock)
    {
    }

    public function index()
    {
        return view('wms');
    }

    /** Seluruh data aplikasi dalam format yang sama dengan appState di frontend. */
    public function state(): JsonResponse
    {
        return response()->json($this->buildState());
    }

    // ==================== OTORISASI PER GUDANG ====================

    /**
     * Mengembalikan ID gudang tugas bila pengguna adalah admin gudang cabang,
     * atau null bila Admin Pusat (boleh semua gudang).
     */
    private function warehouseScope(Request $request): ?string
    {
        $user = $request->user();

        if ($user->role === User::ROLE_ADMIN_GUDANG) {
            abort_if(! $user->warehouse_id, 403, 'Akun Anda belum ditetapkan ke gudang. Hubungi Admin Pusat.');
            return $user->warehouse_id;
        }

        return null;
    }

    // ==================== MASTER SPAREPART ====================

    public function storePart(Request $request): JsonResponse
    {
        $data = $this->validatePart($request);
        $initStock = (int) ($request->input('initStock', 0));
        abort_if($initStock < 0, 422, 'Saldo awal tidak boleh negatif.');

        // Admin gudang cabang: saldo awal hanya masuk ke gudang tugasnya.
        $scope  = $this->warehouseScope($request);
        $initWh = $scope ?? 'WH-MAIN';

        DB::transaction(function () use ($data, $initStock, $scope, $initWh) {
            $part = Part::create([
                'id'        => $this->nextPartId(),
                'sku'       => $data['sku'],
                'name'      => $data['name'],
                'category'  => $data['category'],
                'unit'      => $data['unit'],
                'price'     => $data['price'] ?? 0,
                'min_stock' => $data['minStock'] ?? 1,
                'created_wh' => $scope,
            ]);

            foreach (Warehouse::pluck('id') as $whId) {
                PartStock::create([
                    'part_id'      => $part->id,
                    'warehouse_id' => $whId,
                    'qty'          => $whId === $initWh ? $initStock : 0,
                ]);
            }

            if ($initStock > 0) {
                $this->stock->logTransaction('IN', $part->id, $initWh, null, $initStock,
                    'SALDO-AWAL-MASTER', 'Input saldo awal saat pendaftaran master sparepart');
            }
        });

        return response()->json([
            'message' => 'Sparepart baru berhasil ditambahkan ke katalog.',
            'state'   => $this->buildState(),
        ], 201);
    }

    public function updatePart(Request $request, string $id): JsonResponse
    {
        $part = Part::findOrFail($id);

        // Admin gudang cabang hanya boleh mengubah part yang didaftarkan oleh gudangnya.
        $scope = $this->warehouseScope($request);
        if ($scope !== null && $part->created_wh !== $scope) {
            abort(403, 'Anda hanya dapat mengubah data sparepart yang didaftarkan oleh gudang Anda. Hubungi Admin Pusat untuk perubahan lainnya.');
        }

        $data = $this->validatePart($request, $part->id);

        $part->update([
            'sku'       => $data['sku'],
            'name'      => $data['name'],
            'category'  => $data['category'],
            'unit'      => $data['unit'],
            'price'     => $data['price'] ?? 0,
            'min_stock' => $data['minStock'] ?? 1,
        ]);

        return response()->json([
            'message' => 'Data sparepart berhasil diperbarui.',
            'state'   => $this->buildState(),
        ]);
    }

    // ==================== TRANSAKSI STOK ====================

    public function storeTransaction(Request $request): JsonResponse
    {
        $data = $request->validate([
            'type'     => ['required', Rule::in(['IN', 'OUT', 'TRANSFER'])],
            'partId'   => ['required', 'exists:parts,id'],
            'sourceWh' => ['required', 'exists:warehouses,id'],
            'destWh'   => ['nullable', 'required_if:type,TRANSFER', 'exists:warehouses,id'],
            'qty'      => ['required', 'integer', 'min:1', 'max:1000000'],
            'ref'      => ['nullable', 'string', 'max:255'],
            'notes'    => ['nullable', 'string', 'max:1000'],
        ], [
            'qty.min'      => 'Jumlah transaksi harus lebih dari 0.',
            'qty.integer'  => 'Jumlah transaksi harus berupa angka bulat.',
            'qty.required' => 'Jumlah transaksi wajib diisi.',
        ]);

        // Admin gudang cabang: hanya boleh menulis di gudang tugasnya (stok gudang lain lihat saja).
        $scope = $this->warehouseScope($request);
        if ($scope !== null) {
            if ($data['sourceWh'] !== $scope) {
                abort(403, 'Anda hanya dapat mencatat transaksi pada gudang tugas Anda ('
                    . Warehouse::find($scope)->name . '). Stok gudang lain hanya bisa dilihat.');
            }
            if ($data['type'] === 'TRANSFER' && ! self::BRANCH_CAN_TRANSFER_OUT) {
                abort(403, 'Admin gudang cabang tidak diizinkan melakukan mutasi antar gudang.');
            }
        }

        $type = $data['type'];
        $qty  = (int) $data['qty'];

        if ($type === 'TRANSFER' && $data['sourceWh'] === $data['destWh']) {
            abort(422, 'Gudang asal dan gudang tujuan mutasi tidak boleh sama.');
        }

        // Mutasi antar gudang: stok keluar dari gudang asal sekarang, masuk ke gudang tujuan
        // setelah penerima menekan "Terima".
        if ($type === 'TRANSFER') {
            $this->stock->shipTransfer(
                $data['partId'], $data['sourceWh'], $data['destWh'], $qty,
                $data['ref'] ?? null, $data['notes'] ?? null
            );

            $partCode = Part::where('id', $data['partId'])->value('sku') ?? $data['partId'];

            app(FcmNotificationService::class)->sendToWarehouseAndAdmins(
                destWarehouseId: (string) $data['destWh'],
                branchTitle: 'Pengiriman Barang Masuk',
                branchBody: "Ada pengiriman barang ({$partCode}, qty {$qty}) dari {$data['sourceWh']} ke {$data['destWh']}.",
                adminTitle: 'Pengeluaran Barang Antar-Gudang',
                adminBody: "{$data['sourceWh']} melakukan pengeluaran barang ({$partCode}, qty {$qty}) ke {$data['destWh']}.",
                data: [
                    'part_id'   => (string) $data['partId'],
                    'source_wh' => (string) $data['sourceWh'],
                    'dest_wh'   => (string) $data['destWh'],
                    'type'      => 'stock_transfer',
                ]
            );

            return response()->json([
                'message' => 'Mutasi dikirim. Stok gudang tujuan akan bertambah setelah kiriman dikonfirmasi diterima.',
                'state'   => $this->buildState(),
            ], 201);
        }

        DB::transaction(function () use ($data, $type, $qty) {
            $part   = Part::findOrFail($data['partId']);
            $source = $this->stock->lockedStock($part->id, $data['sourceWh']);

            if ($type === 'IN') {
                $source->increment('qty', $qty);
            } else {
                if ($qty > $source->qty) {
                    $whName = Warehouse::find($data['sourceWh'])->name;
                    abort(422, "Stok tidak mencukupi! Sisa di {$whName} hanya {$source->qty} {$part->unit}.");
                }
                $source->decrement('qty', $qty);
            }

            $this->stock->logTransaction(
                $type, $part->id, $data['sourceWh'], null,
                $qty, $data['ref'] ?? null, $data['notes'] ?? null
            );
        });

        $label = ['IN' => 'Barang Masuk', 'OUT' => 'Barang Keluar', 'TRANSFER' => 'Mutasi Gudang'][$type];

        return response()->json([
            'message' => "Transaksi {$label} berhasil disimpan.",
            'state'   => $this->buildState(),
        ], 201);
    }

    // ==================== PENGIRIMAN MUTASI ====================

    public function receiveTransfer(Request $request, string $id): JsonResponse
    {
        $this->stock->receiveTransfer($id, $request->user());

        return response()->json([
            'message' => 'Kiriman diterima. Stok gudang tujuan sudah bertambah.',
            'state'   => $this->buildState(),
        ]);
    }

    public function cancelTransfer(Request $request, string $id): JsonResponse
    {
        $this->stock->cancelTransfer($id, $request->user());

        return response()->json([
            'message' => 'Kiriman dibatalkan. Stok dikembalikan ke gudang asal.',
            'state'   => $this->buildState(),
        ]);
    }

    // ==================== HELPER ====================

    private function validatePart(Request $request, ?string $ignoreId = null): array
    {
        $request->merge(['sku' => Str::upper(trim((string) $request->input('sku')))]);

        return $request->validate([
            'sku'      => ['required', 'string', 'max:60', Rule::unique('parts', 'sku')->ignore($ignoreId, 'id')],
            'name'     => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:60'],
            'unit'     => ['required', 'string', 'max:20'],
            'price'    => ['nullable', 'numeric', 'min:0'],
            'minStock' => ['nullable', 'integer', 'min:1'],
        ], [
            'sku.unique'   => 'Kode SKU sudah digunakan oleh sparepart lain.',
            'sku.required' => 'Kode SKU wajib diisi.',
            'name.required' => 'Nama sparepart wajib diisi.',
        ]);
    }

    private function nextPartId(): string
    {
        $max = Part::lockForUpdate()->pluck('id')
            ->map(fn ($id) => (int) preg_replace('/\D/', '', $id))
            ->max() ?? 100;

        return 'P-' . ($max + 1);
    }

    private function buildState(): array
    {
        // Pengaman: bila master gudang belum terisi (seeder belum dijalankan), isi otomatis.
        if (Warehouse::count() === 0) {
            app(WarehouseSeeder::class)->run();
        }

        $warehouses = Warehouse::orderByRaw("type = 'CENTRAL' desc")->orderBy('id')->get();

        $parts = Part::with('stocks')->orderByDesc('created_at')->orderByDesc('id')->get()
            ->map(function (Part $p) use ($warehouses) {
                $stocks = [];
                foreach ($warehouses as $wh) {
                    $stocks[$wh->id] = (int) ($p->stocks->firstWhere('warehouse_id', $wh->id)->qty ?? 0);
                }
                return [
                    'id'       => $p->id,
                    'sku'      => $p->sku,
                    'name'     => $p->name,
                    'category' => $p->category,
                    'unit'     => $p->unit,
                    'price'    => (int) $p->price,
                    'minStock' => (int) $p->min_stock,
                    'stocks'   => (object) $stocks,   // selalu objek JSON, bukan array
                    'createdWh' => $p->created_wh,
                ];
            })->values();

        $transactions = StockTransaction::orderByDesc('occurred_at')->orderByDesc('created_at')
            ->limit(self::TX_LIMIT)->get()
            ->map(fn (StockTransaction $t) => [
                'id'       => $t->id,
                'date'     => $t->occurred_at->format('Y-m-d H:i'),
                'type'     => $t->type,
                'partId'   => $t->part_id,
                'sourceWh' => $t->source_wh,
                'destWh'   => $t->dest_wh,
                'qty'      => (int) $t->qty,
                'ref'      => $t->ref ?? '-',
                'notes'    => $t->notes ?? '-',
                'user'     => $t->user_name ?? '-',
                'transferId' => $t->transfer_id,
            ])->values();

        $fmt = fn ($d) => $d?->format('Y-m-d H:i');
        $inTransit = StockTransfer::where('status', StockTransfer::SHIPPED)->get();
        $closed    = StockTransfer::where('status', '!=', StockTransfer::SHIPPED)
            ->orderByDesc('updated_at')->limit(100)->get();

        $transfers = $inTransit->concat($closed)->sortByDesc('shipped_at')->values()
            ->map(fn (StockTransfer $t) => [
                'id'          => $t->id,
                'partId'      => $t->part_id,
                'sourceWh'    => $t->source_wh,
                'destWh'      => $t->dest_wh,
                'qty'         => (int) $t->qty,
                'status'      => $t->status,
                'ref'         => $t->ref ?? '-',
                'notes'       => $t->notes ?? '-',
                'shippedAt'   => $fmt($t->shipped_at),
                'shippedBy'   => $t->shipped_by_name ?? '-',
                'receivedAt'  => $fmt($t->received_at),
                'receivedBy'  => $t->received_by_name,
                'cancelledAt' => $fmt($t->cancelled_at),
                'cancelledBy' => $t->cancelled_by_name,
            ]);

        $me = auth()->user();

        return [
            'me' => [
                'name'        => $me->name,
                'role'        => $me->role,
                'warehouseId' => $me->warehouse_id,
            ],
            'warehouses' => $warehouses->map(fn (Warehouse $w) => [
                'id'        => $w->id,
                'name'      => $w->name,
                'shortName' => $w->short_name,
                'type'      => $w->type,
                'location'  => $w->location,
            ])->values(),
            'parts'        => $parts,
            'transactions' => $transactions,
            'transfers'    => $transfers,
        ];
    }
}
