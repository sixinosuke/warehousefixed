<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\StockTransaction;
use App\Services\StockService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Halaman & API scan pengeluaran barang untuk mekanik lapangan. */
class ScanController extends Controller
{
    public function __construct(private StockService $stock)
    {
    }

    public function index()
    {
        return view('scan');
    }

    public function state(Request $request): JsonResponse
    {
        return response()->json($this->buildState($request));
    }

    public function out(Request $request): JsonResponse
    {
        $user = $request->user();

        // Gudang SELALU diambil dari akun mekanik, bukan dari kiriman browser.
        abort_if(! $user->warehouse_id, 422, 'Akun Anda belum ditetapkan ke gudang. Hubungi admin gudang.');

        $data = $request->validate([
            'items'          => ['required', 'array', 'min:1', 'max:100'],
            'items.*.partId' => ['required', 'exists:parts,id'],
            'items.*.qty'    => ['required', 'integer', 'min:1', 'max:100000'],
            'ref'            => ['nullable', 'string', 'max:255'],
            'notes'          => ['nullable', 'string', 'max:1000'],
        ], [
            'items.required'  => 'Belum ada barang yang di-scan.',
            'items.min'       => 'Belum ada barang yang di-scan.',
            'items.*.qty.min' => 'Jumlah tiap barang harus lebih dari 0.',
        ]);

        $notes = '[Scan QR]' . (filled($data['notes'] ?? null) ? ' ' . $data['notes'] : '');

        $count = $this->stock->issueBatch($user->warehouse_id, $data['items'], $data['ref'] ?? null, $notes);

        return response()->json([
            'message' => "Pengeluaran {$count} jenis barang berhasil dicatat.",
            'state'   => $this->buildState($request),
        ], 201);
    }

    private function buildState(Request $request): array
    {
        $user = $request->user()->load('warehouse');
        $wh   = $user->warehouse;

        $parts = collect();
        if ($wh) {
            $parts = Part::with(['stocks' => fn ($q) => $q->where('warehouse_id', $wh->id)])
                ->orderBy('name')->get()
                ->map(fn (Part $p) => [
                    'id'       => $p->id,
                    'sku'      => $p->sku,
                    'name'     => $p->name,
                    'category' => $p->category,
                    'unit'     => $p->unit,
                    'stock'    => (int) ($p->stocks->first()->qty ?? 0),
                ])->values();
        }

        $recent = StockTransaction::with('part:id,sku,name,unit')
            ->where('user_id', $user->id)
            ->where('type', 'OUT')
            ->orderByDesc('occurred_at')->orderByDesc('created_at')
            ->limit(15)->get()
            ->map(fn (StockTransaction $t) => [
                'date' => $t->occurred_at->format('d/m H:i'),
                'sku'  => $t->part->sku ?? '-',
                'name' => $t->part->name ?? '-',
                'unit' => $t->part->unit ?? '',
                'qty'  => (int) $t->qty,
                'ref'  => $t->ref ?? '-',
            ])->values();

        return [
            'user'      => ['name' => $user->name],
            'warehouse' => $wh ? ['id' => $wh->id, 'name' => $wh->name, 'location' => $wh->location] : null,
            'parts'     => $parts,
            'recent'    => $recent,
        ];
    }
}
