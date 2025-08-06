<?php
// app/Http/Controllers/Admin/PembayaranController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayarans = Pembayaran::with('pemesanan.user', 'pemesanan.armada')
            ->latest()
            ->paginate(10);

        return view('admin.pembayaran.index', compact('pembayarans'));
    }

    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load('pemesanan.user', 'pemesanan.armada');
        return view('admin.pembayaran.show', compact('pembayaran'));
    }

    public function konfirmasi(Pembayaran $pembayaran, Request $request)
    {
        $request->validate([
            'catatan_admin' => 'nullable|string'
        ]);

        $pembayaran->update([
            'status' => 'dikonfirmasi',
            'catatan_admin' => $request->catatan_admin
        ]);

        // Update status pemesanan menjadi dikonfirmasi
        $pembayaran->pemesanan->update([
            'status' => 'dikonfirmasi'
        ]);

        return redirect()->route('admin.pembayaran.index')->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }

    public function tolak(Pembayaran $pembayaran, Request $request)
    {
        $request->validate([
            'catatan_admin' => 'required|string'
        ]);

        $pembayaran->update([
            'status' => 'ditolak',
            'catatan_admin' => $request->catatan_admin
        ]);

        return redirect()->route('admin.pembayaran.index')->with('success', 'Pembayaran berhasil ditolak!');
    }
}
