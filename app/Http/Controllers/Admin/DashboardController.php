<?php
// app/Http/Controllers/Admin/DashboardController.php - Updated
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Armada;
use App\Models\User;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use App\Models\Jadwal;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik dasar
        $stats = [
            'total_armada' => Armada::count(),
            'total_users' => User::where('role', 'user')->count(),
            'total_jadwal' => Jadwal::where('status', 'aktif')->count(),
            'pemesanan_pending' => Pemesanan::where('status', 'pending')->count(),
            'pembayaran_pending' => Pembayaran::where('status', 'pending')->count(),
            'revenue_bulan_ini' => Pemesanan::where('status', 'dikonfirmasi')
                ->whereBetween('created_at', [
                    Carbon::now()->startOfMonth(),
                    Carbon::now()->endOfMonth()
                ])->sum('total_harga'),
            'pemesanan_hari_ini' => Pemesanan::whereDate('created_at', Carbon::today())->count(),
        ];

        // Pemesanan terbaru
        $recent_pemesanan = Pemesanan::with(['user', 'armada'])
            ->latest()
            ->take(10)
            ->get();

        // Pembayaran pending untuk reminder
        $pembayaran_pending = Pembayaran::with('pemesanan.user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        // Chart data - pemesanan per hari (7 hari terakhir)
        $chartData = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $count = Pemesanan::whereDate('created_at', $date)->count();
            $revenue = Pemesanan::whereDate('created_at', $date)
                ->where('status', 'dikonfirmasi')
                ->sum('total_harga');

            $chartData->push([
                'date' => $date->format('d/m'),
                'count' => $count,
                'revenue' => $revenue
            ]);
        }

        return view('admin.dashboard', compact(
            'stats',
            'recent_pemesanan',
            'pembayaran_pending',
            'chartData'
        ));
    }
}
