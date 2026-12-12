<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warehouses', function (Blueprint $table) {
            $table->string('id', 20)->primary();          // contoh: WH-MAIN, WH-BR1
            $table->string('name');
            $table->string('short_name', 50);
            $table->enum('type', ['CENTRAL', 'BRANCH']);
            $table->string('location')->nullable();
            $table->timestamps();
        });

        Schema::create('parts', function (Blueprint $table) {
            $table->string('id', 20)->primary();          // contoh: P-101
            $table->string('sku', 60)->unique();
            $table->string('name');
            $table->string('category', 60);
            $table->string('unit', 20);
            $table->unsignedBigInteger('price')->default(0);   // Rupiah
            $table->unsignedInteger('min_stock')->default(1);
            $table->timestamps();
        });

        Schema::create('part_stocks', function (Blueprint $table) {
            $table->id();
            $table->string('part_id', 20);
            $table->string('warehouse_id', 20);
            $table->unsignedInteger('qty')->default(0);
            $table->timestamps();

            $table->unique(['part_id', 'warehouse_id']);
            $table->foreign('part_id')->references('id')->on('parts')->cascadeOnDelete();
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->restrictOnDelete();
        });

        Schema::create('stock_transactions', function (Blueprint $table) {
            $table->string('id', 30)->primary();          // contoh: TX-261208-A1B2C
            $table->dateTime('occurred_at')->index();
            $table->enum('type', ['IN', 'OUT', 'TRANSFER']);
            $table->string('part_id', 20);
            $table->string('source_wh', 20);
            $table->string('dest_wh', 20)->nullable();
            $table->unsignedInteger('qty');
            $table->string('ref')->default('-');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('part_id')->references('id')->on('parts')->restrictOnDelete();
            $table->foreign('source_wh')->references('id')->on('warehouses')->restrictOnDelete();
            $table->foreign('dest_wh')->references('id')->on('warehouses')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_transactions');
        Schema::dropIfExists('part_stocks');
        Schema::dropIfExists('parts');
        Schema::dropIfExists('warehouses');
    }
};
