<?php
// app/Models/User.php
namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relationships


    public function tikets()
    {
        return $this->hasMany(Tiket::class);
    }

    // Helper methods untuk role
    public function isAdmin()
    {
        return $this->hasRole('admin');
    }

    public function isOwner()
    {
        return $this->hasRole('owner');
    }

    public function isUser()
    {
        return $this->hasRole('user');
    }
    // Relationships (tambahkan di dalam class User)
    public function pemesanans()
    {
        return $this->hasMany(Pemesanan::class);
    }

    // Helper methods untuk dashboard user
    public function getPemesananStats()
    {
        return [
            'total_pemesanan' => $this->pemesanans->count(),
            'pemesanan_aktif' => $this->pemesanans()->active()->count(),
            'tiket_aktif' => $this->pemesanans()->confirmed()
                ->where('tanggal_keberangkatan', '>=', now())
                ->count(),
            'total_pengeluaran' => $this->pemesanans()->confirmed()->sum('total_harga')
        ];
    }

    public function getUpcomingTrips()
    {
        return $this->pemesanans()
            ->confirmed()
            ->where('tanggal_keberangkatan', '>=', now())
            ->orderBy('tanggal_keberangkatan')
            ->limit(3)
            ->get();
    }

    public function getRecentPemesanan()
    {
        return $this->pemesanans()
            ->with('armada')
            ->latest()
            ->limit(5)
            ->get();
    }
}
