<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pengiriman mutasi antar gudang dengan konfirmasi penerimaan.
        Schema::create('stock_transfers', function (Blueprint $table) {
            $table->string('id', 30)->primary();                // contoh: TF-261213-A1B2C
            $table->string('part_id', 20);
            $table->string('source_wh', 20);
            $table->string('dest_wh', 20);
            $table->unsignedInteger('qty');
            $table->string('status', 20)->default('SHIPPED')->index();   // SHIPPED | RECEIVED | CANCELLED
            $table->string('ref')->default('-');
            $table->text('notes')->nullable();

            $table->dateTime('shipped_at');
            $table->unsignedBigInteger('shipped_by')->nullable();
            $table->string('shipped_by_name', 100)->nullable();

            $table->dateTime('received_at')->nullable();
            $table->unsignedBigInteger('received_by')->nullable();
            $table->string('received_by_name', 100)->nullable();

            $table->dateTime('cancelled_at')->nullable();
            $table->unsignedBigInteger('cancelled_by')->nullable();
            $table->string('cancelled_by_name', 100)->nullable();

            $table->timestamps();

            $table->foreign('part_id')->references('id')->on('parts')->restrictOnDelete();
            $table->foreign('source_wh')->references('id')->on('warehouses')->restrictOnDelete();
            $table->foreign('dest_wh')->references('id')->on('warehouses')->restrictOnDelete();
            $table->foreign('shipped_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('received_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('cancelled_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('stock_transactions', function (Blueprint $table) {
            $table->string('transfer_id', 30)->nullable()->after('user_name');
            $table->foreign('transfer_id')->references('id')->on('stock_transfers')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('stock_transactions', function (Blueprint $table) {
            $table->dropForeign(['transfer_id']);
            $table->dropColumn('transfer_id');
        });

        Schema::dropIfExists('stock_transfers');
    }
};
