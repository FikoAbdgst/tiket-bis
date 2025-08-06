<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'total_pemesanan' => $user->pemesanans()->count(),
            'pemesanan_aktif' => $user->pemesanans()->where('status', 'dikonfirmasi')->count(),
            'tiket_aktif' => $user->tikets()->where('status', 'aktif')->count(),
            'total_pengeluaran' => $user->pemesanans()
                ->whereHas('pembayaran', function ($q) {
                    $q->where('status', 'dikonfirmasi');
                })
                ->sum('total_harga'),
        ];

        $recent_pemesanan = $user->pemesanans()
            ->with(['armada', 'pembayaran', 'tiket'])
            ->latest()
            ->take(5)
            ->get();

        $upcoming_trips = $user->pemesanans()
            ->where('status', 'dikonfirmasi')
            ->where('tanggal_keberangkatan', '>=', now()->toDateString())
            ->with(['armada', 'tiket'])
            ->orderBy('tanggal_keberangkatan')
            ->take(3)
            ->get();

        return view('user.dashboard', compact('stats', 'recent_pemesanan', 'upcoming_trips'));
    }
}
