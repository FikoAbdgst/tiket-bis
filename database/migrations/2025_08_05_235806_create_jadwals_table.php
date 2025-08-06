<?php
// database/migrations/2025_08_06_create_jadwals_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('armada_id')->constrained()->onDelete('cascade');
            $table->string('kota_asal');
            $table->string('kota_tujuan');
            $table->date('tanggal_keberangkatan');
            $table->time('jam_keberangkatan');
            $table->decimal('harga_per_tiket', 10, 2);
            $table->enum('status', ['aktif', 'tidak_aktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('jadwals');
    }
};
