<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Armada;

class ArmadaSeeder extends Seeder
{
    public function run()
    {
        $armadas = [
            [
                'nama_bus' => 'Sinar Jakarta Express',
                'nomor_polisi' => 'B 1234 ABC',
                'jumlah_kursi' => 40,
                'kelas' => 'ekonomi',
                'supir' => 'Pak Budi',
                'no_hp_supir' => '081234567893',
                'fasilitas' => 'AC, WiFi, Toilet',
                'status' => 'aktif'
            ],
            [
                'nama_bus' => 'Harapan Jaya Bisnis',
                'nomor_polisi' => 'B 5678 DEF',
                'jumlah_kursi' => 32,
                'kelas' => 'bisnis',
                'supir' => 'Pak Andi',
                'no_hp_supir' => '081234567894',
                'fasilitas' => 'AC, WiFi, Toilet, Reclining Seat',
                'status' => 'aktif'
            ],
            [
                'nama_bus' => 'Royal Executive',
                'nomor_polisi' => 'B 9012 GHI',
                'jumlah_kursi' => 24,
                'kelas' => 'executive',
                'supir' => 'Pak Candra',
                'no_hp_supir' => '081234567895',
                'fasilitas' => 'AC, WiFi, Toilet, Reclining Seat, Entertainment System',
                'status' => 'aktif'
            ]
        ];

        foreach ($armadas as $armada) {
            Armada::create($armada);
        }
    }
}
