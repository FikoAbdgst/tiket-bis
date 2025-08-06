<?php

namespace Database\Seeders;

use App\Models\Pembatalan;
use App\Models\Pemesanan;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PembatalanSeeder extends Seeder
{
    public function run()
    {
        $pemesanans = Pemesanan::where('status', 'dibatalkan')->get();

        if ($pemesanans->isEmpty()) {
            // Buat beberapa pemesanan dengan status dibatalkan
            Pemesanan::whereIn('id', Pemesanan::pluck('id')->random(5))
                ->update(['status' => 'dibatalkan']);

            $pemesanans = Pemesanan::where('status', 'dibatalkan')->get();
        }

        $alasan = [
            'Perubahan jadwal perjalanan',
            'Kendala keuangan',
            'Tidak jadi bepergian',
            'Menemukan transportasi lain',
            'Kesehatan tidak memungkinkan'
        ];

        foreach ($pemesanans as $pemesanan) {
            Pembatalan::create([
                'pemesanan_id' => $pemesanan->id,
                'alasan' => $alasan[array_rand($alasan)],
                'tanggal_pembatalan' => Carbon::parse($pemesanan->created_at)->addDays(rand(1, 3)),
                'status' => 'disetujui',
                'catatan_admin' => 'Pembatalan telah diproses',
                'jumlah_refund' => rand(0, 1) ? $pemesanan->total_harga * 0.8 : 0 // 80% refund atau tidak ada
            ]);
        }

        // Tambahkan beberapa pembatalan pending
        $pendingPemesanans = Pemesanan::where('status', '!=', 'dibatalkan')
            ->inRandomOrder()
            ->limit(3)
            ->get();

        foreach ($pendingPemesanans as $pemesanan) {
            Pembatalan::create([
                'pemesanan_id' => $pemesanan->id,
                'alasan' => $alasan[array_rand($alasan)],
                'tanggal_pembatalan' => Carbon::now(),
                'status' => 'pending',
                'jumlah_refund' => $pemesanan->total_harga * 0.8
            ]);
        }

        $this->command->info('Pembatalan berhasil ditambahkan!');
    }
}
