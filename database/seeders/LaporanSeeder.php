<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use App\Models\Pembatalan;
use Carbon\Carbon;

class LaporanSeeder extends Seeder
{
    public function run()
    {
        // Seeder ini hanya mengkombinasikan data dari seeders sebelumnya
        // untuk menghasilkan data laporan yang bermakna

        $this->command->info('Data laporan dihasilkan dari data pemesanan, pembayaran, dan pembatalan.');

        // Update beberapa pemesanan untuk data historis
        Pemesanan::whereIn('id', Pemesanan::pluck('id')->random(10))
            ->update(['created_at' => Carbon::now()->subMonths(3)]);

        Pembayaran::whereIn('id', Pembayaran::pluck('id')->random(5))
            ->update(['created_at' => Carbon::now()->subMonths(2)]);

        Pembatalan::whereIn('id', Pembatalan::pluck('id')->random(3))
            ->update(['tanggal_pembatalan' => Carbon::now()->subMonth()]);
    }
}
