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
        Schema::create('daily_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->date('log_date');
            // IN = barang masuk, OUT = barang keluar, ADD_PALLET = pengadaan pallet baru,
            // DAMAGED = pallet rusak, REPAIR = pallet selesai diperbaiki, DISPOSE = afkir permanen
            $table->string('type');
            $table->integer('pallet_qty');
            $table->integer('carton_qty')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_logs');
    }
};
