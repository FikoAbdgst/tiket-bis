<?php
// app/Models/Armada.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Armada extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_bus',
        'nomor_polisi',
        'jumlah_kursi',
        'kelas',
        'foto_bus',
        'supir',
        'no_hp_supir',
        'fasilitas',
        'status'
    ];

    public function pemesanans()
    {
        return $this->hasMany(Pemesanan::class);
    }
    public function jadwals()
    {
        return $this->hasMany(Jadwal::class);
    }
}
