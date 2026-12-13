<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('warehouse_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('warehouse_code')->default('P2');
            $table->string('warehouse_name')->default('Gudang Finished Goods P2');
            $table->integer('max_capacity_slots')->default(0); // Kapasitas maksimal ruang/slot P2
            $table->integer('used_slots')->default(0);         // Slot yang sedang terisi barang
            $table->integer('total_pallets')->default(0);      // Total fisik papan pallet milik P2 (dinamis)
            $table->integer('used_pallets')->default(0);       // Pallet yang sedang dipakai barang
            $table->integer('damaged_pallets')->default(0);    // Pallet rusak (bad)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warehouse_statuses');
    }
};
