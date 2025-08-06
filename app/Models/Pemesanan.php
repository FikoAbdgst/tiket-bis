<?php
// app/Models/Pemesanan.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'jadwal_id',
        'armada_id',
        'kode_booking',
        'nama_penumpang',
        'nomor_kursi',
        'jumlah_penumpang',
        'kota_asal',
        'kota_tujuan',
        'tanggal_keberangkatan',
        'jam_keberangkatan',
        'total_harga',
        'no_hp',
        'status',
        'catatan_admin'
    ];

    protected $casts = [
        'nama_penumpang' => 'array',
        'nomor_kursi' => 'array',
        'tanggal_keberangkatan' => 'date',
        'jam_keberangkatan' => 'datetime',
        'total_harga' => 'decimal:2'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class);
    }

    public function armada()
    {
        return $this->belongsTo(Armada::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function pembatalan()
    {
        return $this->hasOne(Pembatalan::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['pending', 'dikonfirmasi']);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', 'dikonfirmasi');
    }

    // Helper methods
    public function canBeCancelled()
    {
        return in_array($this->status, ['belum_dibayar', 'pending', 'dikonfirmasi'])
            && $this->tanggal_keberangkatan > now();
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'belum_dibayar' => 'bg-yellow-100 text-yellow-800',
            'pending' => 'bg-blue-100 text-blue-800',
            'dikonfirmasi' => 'bg-green-100 text-green-800',
            'dibatalkan' => 'bg-red-100 text-red-800'
        ];

        return $badges[$this->status] ?? 'bg-gray-100 text-gray-800';
    }
}
