<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('armadas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bus');
            $table->string('nomor_polisi')->unique();
            $table->integer('jumlah_kursi');
            $table->string('kelas')->default('ekonomi'); // ekonomi, bisnis, executive
            $table->string('foto_bus')->nullable();
            $table->string('supir');
            $table->string('no_hp_supir');
            $table->text('fasilitas')->nullable();
            $table->enum('status', ['aktif', 'maintenance', 'tidak_aktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('armadas');
    }
};
