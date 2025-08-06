<?php
// database/migrations/xxxx_xx_xx_create_pembatalans_table.php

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
        Schema::create('pembatalans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemesanan_id')->constrained('pemesanans')->onDelete('cascade');
            $table->text('alasan'); // Alasan pembatalan dari customer
            $table->timestamp('tanggal_pembatalan');
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
            $table->text('catatan_admin')->nullable(); // Catatan dari admin
            $table->decimal('jumlah_refund', 15, 2)->default(0); // Jumlah yang akan direfund
            $table->timestamps();

            $table->index(['status', 'tanggal_pembatalan']);
            $table->index('pemesanan_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembatalans');
    }
};
