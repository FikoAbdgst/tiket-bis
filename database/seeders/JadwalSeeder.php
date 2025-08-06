<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\Armada;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class JadwalSeeder extends Seeder
{
    public function run()
    {
        $armadas = Armada::all();

        if ($armadas->isEmpty()) {
            $this->call(ArmadaSeeder::class);
            $armadas = Armada::all();
        }

        $rutes = [
            ['Jakarta', 'Bandung'],
            ['Bandung', 'Yogyakarta'],
            ['Yogyakarta', 'Surabaya'],
            ['Surabaya', 'Malang'],
            ['Malang', 'Bali']
        ];

        foreach ($armadas as $armada) {
            for ($i = 0; $i < 5; $i++) {
                $rute = $rutes[array_rand($rutes)];
                $tanggal = Carbon::today()->addDays(rand(1, 30));

                Jadwal::create([
                    'armada_id' => $armada->id,
                    'kota_asal' => $rute[0],
                    'kota_tujuan' => $rute[1],
                    'tanggal_keberangkatan' => $tanggal,
                    'jam_keberangkatan' => rand(6, 22) . ':00:00',
                    'harga_per_tiket' => rand(100000, 500000),
                    'status' => rand(0, 1) ? 'aktif' : 'tidak_aktif'
                ]);
            }
        }

        $this->command->info('Jadwal berhasil ditambahkan!');
    }
}
