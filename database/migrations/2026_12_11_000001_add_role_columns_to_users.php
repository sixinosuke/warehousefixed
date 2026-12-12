<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 40)->nullable()->unique()->after('name');
            $table->string('role', 20)->default('mekanik')->after('password');   // admin | mekanik
            $table->boolean('is_active')->default(true)->after('role');
            $table->string('warehouse_id', 20)->nullable()->after('is_active');  // gudang tugas mekanik

            $table->foreign('warehouse_id')->references('id')->on('warehouses')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['warehouse_id']);
            $table->dropColumn(['username', 'role', 'is_active', 'warehouse_id']);
        });
    }
};
