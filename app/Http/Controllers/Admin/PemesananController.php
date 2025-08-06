<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\Pembatalan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PemesananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Pemesanan::with(['user', 'armada', 'jadwal'])
            ->latest();

        // Filter berdasarkan status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->has('tanggal_mulai') && $request->tanggal_mulai != '') {
            $query->whereDate('tanggal_keberangkatan', '>=', $request->tanggal_mulai);
        }

        if ($request->has('tanggal_selesai') && $request->tanggal_selesai != '') {
            $query->whereDate('tanggal_keberangkatan', '<=', $request->tanggal_selesai);
        }

        // Search berdasarkan kode booking atau nama customer
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_booking', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    });
            });
        }

        $pemesanans = $query->paginate(15)->withQueryString();

        return view('admin.pemesanan.index', compact('pemesanans'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pemesanan = Pemesanan::with([
            'user',
            'armada',
            'jadwal',
            'pembayaran',
            'pembatalan'
        ])->findOrFail($id);

        return view('admin.pemesanan.show', compact('pemesanan'));
    }

    /**
     * Konfirmasi pemesanan
     */
    public function konfirmasi(Pemesanan $pemesanan, Request $request)
    {
        $request->validate([
            'catatan_admin' => 'nullable|string|max:1000'
        ]);

        DB::beginTransaction();
        try {
            $pemesanan->update([
                'status' => 'dikonfirmasi',
                'catatan_admin' => $request->catatan_admin
            ]);

            DB::commit();

            return redirect()->route('admin.pemesanan.index')
                ->with('success', 'Pemesanan berhasil dikonfirmasi!');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat mengkonfirmasi pemesanan.');
        }
    }

    /**
     * Batalkan pemesanan secara manual oleh admin
     */
    public function batalkan(Pemesanan $pemesanan, Request $request)
    {
        $request->validate([
            'alasan_pembatalan' => 'required|string|max:1000',
            'jumlah_refund' => 'nullable|numeric|min:0'
        ]);

        DB::beginTransaction();
        try {
            // Update status pemesanan
            $pemesanan->update([
                'status' => 'dibatalkan',
                'catatan_admin' => $request->alasan_pembatalan
            ]);

            // Buat record pembatalan jika belum ada
            if (!$pemesanan->pembatalan) {
                Pembatalan::create([
                    'pemesanan_id' => $pemesanan->id,
                    'alasan' => $request->alasan_pembatalan,
                    'tanggal_pembatalan' => now(),
                    'status' => 'disetujui',
                    'catatan_admin' => 'Pembatalan dilakukan oleh admin',
                    'jumlah_refund' => $request->jumlah_refund ?? 0
                ]);
            }

            DB::commit();

            return redirect()->route('admin.pemesanan.index')
                ->with('success', 'Pemesanan berhasil dibatalkan!');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat membatalkan pemesanan.');
        }
    }

    /**
     * Reschedule pemesanan
     */
    public function reschedule(Pemesanan $pemesanan, Request $request)
    {
        $request->validate([
            'jadwal_id' => 'required|exists:jadwals,id',
            'catatan_admin' => 'nullable|string|max:1000'
        ]);

        DB::beginTransaction();
        try {
            $pemesanan->update([
                'jadwal_id' => $request->jadwal_id,
                'catatan_admin' => $request->catatan_admin
            ]);

            DB::commit();

            return redirect()->route('admin.pemesanan.show', $pemesanan)
                ->with('success', 'Pemesanan berhasil direschedule!');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat melakukan reschedule.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Admin biasanya tidak perlu create pemesanan manual
        // Tapi bisa ditambahkan jika diperlukan
        return redirect()->route('admin.pemesanan.index')
            ->with('info', 'Fitur tambah pemesanan manual belum tersedia.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Implementasi jika diperlukan create manual
        return redirect()->route('admin.pemesanan.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Edit biasanya tidak diperlukan, gunakan show untuk aksi
        return redirect()->route('admin.pemesanan.show', $id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Update handling sudah ada di method khusus seperti konfirmasi, batalkan, dll
        return redirect()->route('admin.pemesanan.show', $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Pemesanan biasanya tidak dihapus, hanya dibatalkan
        return redirect()->route('admin.pemesanan.index')
            ->with('warning', 'Pemesanan tidak dapat dihapus. Gunakan fitur pembatalan.');
    }
}
