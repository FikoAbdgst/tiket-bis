<?php
// app/Http/Controllers/Admin/LaporanController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use App\Models\Armada;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();
        $armada_id = $request->armada_id;

        // Query dasar
        $query = Pemesanan::with(['user', 'armada', 'pembayarans'])
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($armada_id) {
            $query->where('armada_id', $armada_id);
        }

        $pemesanans = $query->latest()->get();

        // Statistik
        $stats = [
            'total_pemesanan' => $pemesanans->count(),
            'total_pendapatan' => $pemesanans->where('status', 'dikonfirmasi')->sum('total_harga'),
            'total_refund' => $pemesanans->where('status', 'dibatalkan')->sum('total_harga'),
            'pemesanan_dikonfirmasi' => $pemesanans->where('status', 'dikonfirmasi')->count(),
            'pemesanan_pending' => $pemesanans->where('status', 'pending')->count(),
            'pemesanan_dibatalkan' => $pemesanans->where('status', 'dibatalkan')->count(),
        ];

        // Data untuk chart (per hari)
        $chartData = $pemesanans->groupBy(function ($item) {
            return $item->created_at->format('Y-m-d');
        })->map(function ($group) {
            return [
                'date' => $group->first()->created_at->format('d/m'),
                'total' => $group->sum('total_harga'),
                'count' => $group->count()
            ];
        })->values();

        $armadas = Armada::all();

        return view('admin.laporan.index', compact('pemesanans', 'stats', 'chartData', 'armadas', 'startDate', 'endDate', 'armada_id'));
    }

    public function export(Request $request)
    {
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();
        $armada_id = $request->armada_id;

        $query = Pemesanan::with(['user', 'armada', 'pembayarans'])
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($armada_id) {
            $query->where('armada_id', $armada_id);
        }

        $pemesanans = $query->latest()->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="laporan_pemesanan_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($pemesanans) {
            $file = fopen('php://output', 'w');

            // Header CSV
            fputcsv($file, [
                'Kode Booking',
                'Tanggal',
                'Customer',
                'Email',
                'Armada',
                'Rute',
                'Jumlah Penumpang',
                'Total Harga',
                'Status',
                'Metode Pembayaran'
            ]);

            // Data
            foreach ($pemesanans as $pemesanan) {
                fputcsv($file, [
                    $pemesanan->kode_booking,
                    $pemesanan->created_at->format('d/m/Y H:i'),
                    $pemesanan->user->name,
                    $pemesanan->user->email,
                    $pemesanan->armada->nama_bus,
                    $pemesanan->kota_asal . ' - ' . $pemesanan->kota_tujuan,
                    $pemesanan->jumlah_penumpang,
                    $pemesanan->total_harga,
                    $pemesanan->status,
                    $pemesanan->pembayarans->first()?->metode_pembayaran ?? '-'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
