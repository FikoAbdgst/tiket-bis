<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pembatalan extends Model
{
    use HasFactory;

    protected $fillable = [
        'pemesanan_id',
        'alasan',
        'tanggal_pembatalan',
        'status',
        'catatan_admin',
        'jumlah_refund'
    ];

    protected $casts = [
        'tanggal_pembatalan' => 'datetime',
        'jumlah_refund' => 'decimal:2'
    ];

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_DISETUJUI = 'disetujui';
    const STATUS_DITOLAK = 'ditolak';

    public static function getStatuses()
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_DISETUJUI => 'Disetujui',
            self::STATUS_DITOLAK => 'Ditolak'
        ];
    }

    /**
     * Relationship dengan model Pemesanan
     */
    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class);
    }

    /**
     * Scope untuk filter berdasarkan status
     */
    public function scopeByStatus($query, $status)
    {
        if (!empty($status)) {
            return $query->where('status', $status);
        }
        return $query;
    }

    /**
     * Scope untuk filter berdasarkan tanggal
     */
    public function scopeByDateRange($query, $startDate = null, $endDate = null)
    {
        if ($startDate) {
            $query->whereDate('tanggal_pembatalan', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('tanggal_pembatalan', '<=', $endDate);
        }

        return $query;
    }

    /**
     * Scope untuk pencarian
     */
    public function scopeSearch($query, $search)
    {
        if (!empty($search)) {
            return $query->whereHas('pemesanan', function ($q) use ($search) {
                $q->where('kode_booking', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    });
            });
        }
        return $query;
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeColorAttribute()
    {
        switch ($this->status) {
            case self::STATUS_PENDING:
                return 'bg-yellow-100 text-yellow-800';
            case self::STATUS_DISETUJUI:
                return 'bg-green-100 text-green-800';
            case self::STATUS_DITOLAK:
                return 'bg-red-100 text-red-800';
            default:
                return 'bg-gray-100 text-gray-800';
        }
    }

    /**
     * Check if pembatalan can be processed
     */
    public function canBeProcessed()
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if refund is available
     */
    public function hasRefund()
    {
        return $this->jumlah_refund > 0;
    }

    /**
     * Get formatted refund amount
     */
    public function getFormattedRefundAttribute()
    {
        if ($this->jumlah_refund > 0) {
            return 'Rp ' . number_format($this->jumlah_refund, 0, ',', '.');
        }
        return 'Tidak ada refund';
    }

    /**
     * Get days since cancellation request
     */
    public function getDaysSinceCancellationAttribute()
    {
        return $this->tanggal_pembatalan->diffInDays(now());
    }

    /**
     * Automatically set tanggal_pembatalan when creating
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($pembatalan) {
            if (empty($pembatalan->tanggal_pembatalan)) {
                $pembatalan->tanggal_pembatalan = now();
            }
            if (empty($pembatalan->status)) {
                $pembatalan->status = self::STATUS_PENDING;
            }
        });
    }
}
