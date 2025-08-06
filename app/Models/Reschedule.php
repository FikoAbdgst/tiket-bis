<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reschedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'pemesanan_id',
        'tanggal_lama',
        'jam_lama',
        'tanggal_baru',
        'jam_baru',
        'alasan',
        'status',
        'catatan_admin'
    ];

    protected $casts = [
        'tanggal_lama' => 'date',
        'tanggal_baru' => 'date',
        'jam_lama' => 'datetime',
        'jam_baru' => 'datetime'
    ];

    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class);
    }
}
