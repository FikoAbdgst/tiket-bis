<?php
// app/Http/Controllers/Admin/PembatalanController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembatalan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembatalanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pembatalan::with('pemesanan.user', 'pemesanan.armada')
            ->latest('tanggal_pembatalan');

        // Filter berdasarkan status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->has('tanggal_mulai') && $request->tanggal_mulai != '') {
            $query->whereDate('tanggal_pembatalan', '>=', $request->tanggal_mulai);
        }

        if ($request->has('tanggal_selesai') && $request->tanggal_selesai != '') {
            $query->whereDate('tanggal_pembatalan', '<=', $request->tanggal_selesai);
        }

        // Search berdasarkan kode booking atau nama customer
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('pemesanan', function ($q) use ($search) {
                $q->where('kode_booking', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    });
            });
        }

        $pembatalans = $query->paginate(15)->withQueryString();

        return view('admin.pembatalan.index', compact('pembatalans'));
    }

    public function show(Pembatalan $pembatalan)
    {
        $pembatalan->load([
            'pemesanan.user',
            'pemesanan.armada',
            'pemesanan.jadwal',
            'pemesanan.pembayaran'
        ]);

        return view('admin.pembatalan.show', compact('pembatalan'));
    }

    public function approve(Pembatalan $pembatalan, Request $request)
    {
        // Validasi bahwa pembatalan masih bisa diproses
        if (!$pembatalan->canBeProcessed()) {
            return redirect()->back()->with('error', 'Pembatalan ini sudah diproses sebelumnya.');
        }

        $request->validate([
            'catatan_admin' => 'nullable|string|max:1000',
            'jumlah_refund' => 'required|numeric|min:0|max:' . $pembatalan->pemesanan->total_harga
        ]);

        DB::beginTransaction();
        try {
            // Update status pembatalan
            $pembatalan->update([
                'status' => Pembatalan::STATUS_DISETUJUI,
                'catatan_admin' => $request->catatan_admin,
                'jumlah_refund' => $request->jumlah_refund
            ]);

            // Update status pemesanan menjadi dibatalkan
            $pembatalan->pemesanan->update([
                'status' => 'dibatalkan',
                'catatan_admin' => 'Pemesanan dibatalkan - Refund: Rp ' . number_format($request->jumlah_refund, 0, ',', '.')
            ]);

            // TODO: Implement actual refund process
            // Bisa ditambahkan logic untuk:
            // 1. Mengembalikan kursi ke available
            // 2. Proses refund ke payment gateway
            // 3. Kirim email notifikasi ke customer

            DB::commit();

            return redirect()->route('admin.pembatalan.index')
                ->with('success', 'Pembatalan berhasil disetujui dan refund akan diproses!');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memproses pembatalan: ' . $e->getMessage());
        }
    }

    public function reject(Pembatalan $pembatalan, Request $request)
    {
        // Validasi bahwa pembatalan masih bisa diproses
        if (!$pembatalan->canBeProcessed()) {
            return redirect()->back()->with('error', 'Pembatalan ini sudah diproses sebelumnya.');
        }

        $request->validate([
            'catatan_admin' => 'required|string|max:1000'
        ]);

        DB::beginTransaction();
        try {
            // Update status pembatalan
            $pembatalan->update([
                'status' => Pembatalan::STATUS_DITOLAK,
                'catatan_admin' => $request->catatan_admin
            ]);

            // Pemesanan tetap aktif jika pembatalan ditolak
            $pembatalan->pemesanan->update([
                'catatan_admin' => 'Pengajuan pembatalan ditolak: ' . $request->catatan_admin
            ]);

            // TODO: Kirim email notifikasi ke customer tentang penolakan

            DB::commit();

            return redirect()->route('admin.pembatalan.index')
                ->with('success', 'Pembatalan berhasil ditolak!');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memproses pembatalan: ' . $e->getMessage());
        }
    }

    /**
     * Bulk action untuk memproses multiple pembatalan
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'pembatalan_ids' => 'required|array|min:1',
            'pembatalan_ids.*' => 'exists:pembatalans,id',
            'bulk_catatan' => 'nullable|string|max:1000',
            'bulk_refund' => 'nullable|numeric|min:0'
        ]);

        $pembatalans = Pembatalan::whereIn('id', $request->pembatalan_ids)
            ->where('status', Pembatalan::STATUS_PENDING)
            ->get();

        if ($pembatalans->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada pembatalan yang dapat diproses.');
        }

        DB::beginTransaction();
        try {
            $processed = 0;

            foreach ($pembatalans as $pembatalan) {
                if ($request->action === 'approve') {
                    $refundAmount = $request->bulk_refund ?? 0;

                    // Validasi refund amount tidak melebihi total harga
                    if ($refundAmount > $pembatalan->pemesanan->total_harga) {
                        continue;
                    }

                    $pembatalan->update([
                        'status' => Pembatalan::STATUS_DISETUJUI,
                        'catatan_admin' => $request->bulk_catatan,
                        'jumlah_refund' => $refundAmount
                    ]);

                    $pembatalan->pemesanan->update([
                        'status' => 'dibatalkan',
                        'catatan_admin' => 'Pembatalan bulk - Refund: Rp ' . number_format($refundAmount, 0, ',', '.')
                    ]);
                } else if ($request->action === 'reject') {
                    $pembatalan->update([
                        'status' => Pembatalan::STATUS_DITOLAK,
                        'catatan_admin' => $request->bulk_catatan ?: 'Pembatalan ditolak secara bulk'
                    ]);

                    $pembatalan->pemesanan->update([
                        'catatan_admin' => 'Pengajuan pembatalan ditolak: ' . ($request->bulk_catatan ?: 'Pembatalan ditolak secara bulk')
                    ]);
                }

                $processed++;
            }

            DB::commit();

            return redirect()->route('admin.pembatalan.index')
                ->with('success', "Berhasil memproses {$processed} pembatalan!");
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memproses bulk action: ' . $e->getMessage());
        }
    }

    /**
     * Export pembatalan report
     */
    public function export(Request $request)
    {
        // TODO: Implement export functionality
        // Bisa menggunakan Excel export atau PDF

        return redirect()->back()->with('info', 'Fitur export sedang dalam pengembangan.');
    }

    /**
     * Dashboard statistics untuk pembatalan
     */
    public function statistics()
    {
        $stats = [
            'total_pembatalan' => Pembatalan::count(),
            'pending' => Pembatalan::where('status', Pembatalan::STATUS_PENDING)->count(),
            'disetujui' => Pembatalan::where('status', Pembatalan::STATUS_DISETUJUI)->count(),
            'ditolak' => Pembatalan::where('status', Pembatalan::STATUS_DITOLAK)->count(),
            'total_refund' => Pembatalan::where('status', Pembatalan::STATUS_DISETUJUI)->sum('jumlah_refund'),
            'pembatalan_bulan_ini' => Pembatalan::whereMonth('tanggal_pembatalan', now()->month)
                ->whereYear('tanggal_pembatalan', now()->year)
                ->count()
        ];

        return response()->json($stats);
    }
}
