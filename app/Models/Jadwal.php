<?php
// app/Models/Jadwal.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwals';

    protected $fillable = [
        'armada_id',
        'kota_asal',
        'kota_tujuan',
        'tanggal_keberangkatan',
        'jam_keberangkatan',
        'harga_per_tiket',
        'status'
    ];

    protected $casts = [
        'tanggal_keberangkatan' => 'date',
        'jam_keberangkatan' => 'datetime',
        'harga_per_tiket' => 'decimal:2'
    ];

    public function armada()
    {
        return $this->belongsTo(Armada::class);
    }

    public function pemesanans()
    {
        return $this->hasMany(Pemesanan::class);
    }

    // Helper method untuk mendapatkan kursi yang sudah dipesan
    public function getKursiTerpesanAttribute()
    {
        return $this->pemesanans()
            ->where('status', '!=', 'dibatalkan')
            ->get()
            ->pluck('nomor_kursi')
            ->flatten()
            ->toArray();
    }
}
