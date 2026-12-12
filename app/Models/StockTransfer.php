<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockTransfer extends Model
{
    public const SHIPPED   = 'SHIPPED';     // dalam pengiriman (stok sudah keluar dari gudang asal)
    public const RECEIVED  = 'RECEIVED';    // sudah diterima gudang tujuan (stok tujuan bertambah)
    public const CANCELLED = 'CANCELLED';   // dibatalkan / ditolak (stok kembali ke gudang asal)

    public $incrementing = false;
    protected $keyType = 'string';
    protected $guarded = [];

    protected $casts = [
        'shipped_at'   => 'datetime',
        'received_at'  => 'datetime',
        'cancelled_at' => 'datetime',
    ];
}
