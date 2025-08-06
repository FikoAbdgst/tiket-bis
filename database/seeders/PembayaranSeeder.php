<?php

namespace Database\Seeders;

use App\Models\Pembayaran;
use App\Models\Pemesanan;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PembayaranSeeder extends Seeder
{
    public function run()
    {
        $pemesanans = Pemesanan::all();

        if ($pemesanans->isEmpty()) {
            $this->call(PemesananSeeder::class);
            $pemesanans = Pemesanan::all();
        }

        $metodes = ['transfer_bank', 'kartu_kredit', 'e_wallet', 'tunai'];
        $statuses = ['pending', 'dikonfirmasi', 'ditolak'];

        foreach ($pemesanans as $pemesanan) {
            // Skip jika status pemesanan dibatalkan
            if ($pemesanan->status === 'dibatalkan') continue;

            Pembayaran::create([
                'pemesanan_id' => $pemesanan->id,
                'jumlah_bayar' => $pemesanan->total_harga,
                'metode_pembayaran' => $metodes[array_rand($metodes)],
                'bukti_transfer' => rand(0, 1) ? 'bukti_transfer_' . uniqid() . '.jpg' : null,
                'status' => $pemesanan->status === 'pending' ? 'pending' : ($pemesanan->status === 'dikonfirmasi' ? 'dikonfirmasi' : $statuses[array_rand($statuses)]),
                'catatan_admin' => rand(0, 1) ? 'Catatan admin tentang pembayaran' : null,
                'tanggal_bayar' => Carbon::now()->subDays(rand(0, 7))
            ]);
        }

        $this->command->info('Pembayaran berhasil ditambahkan!');
    }
}
