<?php

namespace Database\Seeders;

use App\Models\Pemesanan;
use App\Models\User;
use App\Models\Jadwal;
use App\Models\Armada;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PemesananSeeder extends Seeder
{
    public function run()
    {
        $users = User::where('role', 'user')->get();
        $jadwals = Jadwal::with('armada')->where('status', 'aktif')->get();

        if ($users->isEmpty() || $jadwals->isEmpty()) {
            $this->call([AdminUserSeeder::class, JadwalSeeder::class]);
            $users = User::where('role', 'user')->get();
            $jadwals = Jadwal::with('armada')->where('status', 'aktif')->get();
        }

        $statuses = ['pending', 'dikonfirmasi', 'dibatalkan', 'selesai'];

        foreach ($users as $user) {
            for ($i = 0; $i < rand(1, 5); $i++) {
                $jadwal = $jadwals->random();
                $jumlahPenumpang = rand(1, 5);
                $kursi = $this->generateSeatNumbers($jumlahPenumpang, $jadwal->armada->kapasitas);

                Pemesanan::create([
                    'kode_booking' => Str::upper(Str::random(6)),
                    'user_id' => $user->id,
                    'armada_id' => $jadwal->armada_id,
                    'jadwal_id' => $jadwal->id,
                    'kota_asal' => $jadwal->kota_asal,
                    'kota_tujuan' => $jadwal->kota_tujuan,
                    'tanggal_keberangkatan' => $jadwal->tanggal_keberangkatan,
                    'jam_keberangkatan' => $jadwal->jam_keberangkatan,
                    'nomor_kursi' => $kursi,
                    'jumlah_penumpang' => $jumlahPenumpang,
                    'harga_per_tiket' => $jadwal->harga_per_tiket,
                    'total_harga' => $jumlahPenumpang * $jadwal->harga_per_tiket,
                    'status' => $statuses[array_rand($statuses)],
                    'catatan' => rand(0, 1) ? 'Beberapa catatan dari customer' : null,
                    'created_at' => Carbon::now()->subDays(rand(0, 30))
                ]);
            }
        }

        $this->command->info('Pemesanan berhasil ditambahkan!');
    }

    private function generateSeatNumbers($count, $capacity)
    {
        $seats = [];
        for ($i = 0; $i < $count; $i++) {
            $seats[] = rand(1, $capacity);
        }
        return $seats;
    }
}
