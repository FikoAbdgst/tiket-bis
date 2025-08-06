// database/migrations/2024_01_01_000003_create_pemesanans_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('armada_id')->constrained()->onDelete('cascade');
            $table->foreignId('jadwal_id')->constrained()->onDelete('cascade');
            $table->string('kota_asal');
            $table->string('kota_tujuan');
            $table->date('tanggal_keberangkatan');
            $table->time('jam_keberangkatan');
            $table->json('nomor_kursi'); // array kursi yang dipilih
            $table->integer('jumlah_penumpang');
            $table->decimal('harga_per_tiket', 10, 2);
            $table->decimal('total_harga', 10, 2);
            $table->enum('status', ['pending', 'dikonfirmasi', 'dibatalkan', 'selesai'])->default('pending');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pemesanans');
    }
};
