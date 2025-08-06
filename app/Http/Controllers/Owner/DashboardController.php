<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Armada;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_armada' => Armada::count(),
            'total_pemesanan' => Pemesanan::count(),
            'pemesanan_bulan_ini' => Pemesanan::whereMonth('created_at', now()->month)->count(),
            'revenue_bulan_ini' => Pembayaran::where('status', 'dikonfirmasi')
                ->whereMonth('created_at', now()->month)
                ->sum('jumlah_bayar'),
            'revenue_total' => Pembayaran::where('status', 'dikonfirmasi')->sum('jumlah_bayar'),
        ];

        // Data untuk chart
        $monthly_revenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthly_revenue[] = [
                'month' => $month->format('M Y'),
                'revenue' => Pembayaran::where('status', 'dikonfirmasi')
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->sum('jumlah_bayar')
            ];
        }

        return view('owner.dashboard', compact('stats', 'monthly_revenue'));
    }
}
