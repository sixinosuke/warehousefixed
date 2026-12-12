<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parts', function (Blueprint $table) {
            // Gudang yang mendaftarkan part ini. NULL = dibuat Admin Pusat / data awal.
            $table->string('created_wh', 20)->nullable()->after('min_stock');
            $table->foreign('created_wh')->references('id')->on('warehouses')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('parts', function (Blueprint $table) {
            $table->dropForeign(['created_wh']);
            $table->dropColumn('created_wh');
        });
    }
};
