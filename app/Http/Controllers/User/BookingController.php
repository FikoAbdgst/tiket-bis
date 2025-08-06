<?php
// app/Http/Controllers/User/BookingController.php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    // Halaman pencarian jadwal
    public function search(Request $request)
    {
        $jadwals = collect();

        if ($request->filled(['kota_asal', 'kota_tujuan', 'tanggal_keberangkatan'])) {
            $jadwals = Jadwal::with('armada')
                ->where('kota_asal', $request->kota_asal)
                ->where('kota_tujuan', $request->kota_tujuan)
                ->whereDate('tanggal_keberangkatan', $request->tanggal_keberangkatan)
                ->where('status', 'aktif')
                ->get();
        }

        return view('user.booking.search', compact('jadwals'));
    }

    // Halaman pilih kursi
    public function selectSeat(Jadwal $jadwal)
    {
        $kursi_terpesan = $jadwal->pemesanans()
            ->whereIn('status', ['pending', 'dikonfirmasi'])
            ->pluck('nomor_kursi')
            ->flatten()
            ->toArray();

        return view('user.booking.select-seat', compact('jadwal', 'kursi_terpesan'));
    }

    // Proses pemesanan
    public function store(Request $request, Jadwal $jadwal)
    {
        $request->validate([
            'nama_penumpang' => 'required|array|min:1',
            'nama_penumpang.*' => 'required|string|max:255',
            'nomor_kursi' => 'required|array|min:1',
            'nomor_kursi.*' => 'required|integer|min:1|max:' . $jadwal->armada->jumlah_kursi,
            'no_hp' => 'required|string|max:15'
        ]);

        // Cek kursi masih tersedia
        $kursi_terpesan = $jadwal->pemesanans()
            ->whereIn('status', ['pending', 'dikonfirmasi'])
            ->pluck('nomor_kursi')
            ->flatten()
            ->toArray();

        foreach ($request->nomor_kursi as $kursi) {
            if (in_array($kursi, $kursi_terpesan)) {
                return back()->with('error', "Kursi nomor {$kursi} sudah terpesan!");
            }
        }

        DB::beginTransaction();
        try {
            $pemesanan = Pemesanan::create([
                'user_id' => Auth::id(),
                'jadwal_id' => $jadwal->id,
                'armada_id' => $jadwal->armada_id,
                'kode_booking' => 'TKT' . strtoupper(Str::random(6)),
                'nama_penumpang' => $request->nama_penumpang,
                'nomor_kursi' => $request->nomor_kursi,
                'jumlah_penumpang' => count($request->nama_penumpang),
                'kota_asal' => $jadwal->kota_asal,
                'kota_tujuan' => $jadwal->kota_tujuan,
                'tanggal_keberangkatan' => $jadwal->tanggal_keberangkatan,
                'jam_keberangkatan' => $jadwal->jam_keberangkatan,
                'total_harga' => count($request->nama_penumpang) * $jadwal->harga_per_tiket,
                'no_hp' => $request->no_hp,
                'status' => 'belum_dibayar'
            ]);

            DB::commit();
            return redirect()->route('user.booking.payment', $pemesanan);
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan saat memproses pemesanan.');
        }
    }

    // Halaman pembayaran
    public function payment(Pemesanan $pemesanan)
    {
        if ($pemesanan->user_id !== Auth::id()) {
            abort(403);
        }

        return view('user.booking.payment', compact('pemesanan'));
    }

    // Upload bukti pembayaran
    public function uploadPayment(Request $request, Pemesanan $pemesanan)
    {
        if ($pemesanan->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'metode_pembayaran' => 'required|string'
        ]);

        $file = $request->file('bukti_pembayaran');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->storeAs('bukti_pembayaran', $filename, 'public');

        Pembayaran::create([
            'pemesanan_id' => $pemesanan->id,
            'jumlah' => $pemesanan->total_harga,
            'metode_pembayaran' => $request->metode_pembayaran,
            'bukti_pembayaran' => $filename,
            'status' => 'pending'
        ]);

        $pemesanan->update(['status' => 'pending']);

        return redirect()->route('user.booking.success', $pemesanan);
    }

    // Halaman sukses
    public function success(Pemesanan $pemesanan)
    {
        if ($pemesanan->user_id !== Auth::id()) {
            abort(403);
        }

        return view('user.booking.success', compact('pemesanan'));
    }

    // Riwayat pemesanan
    public function history()
    {
        $pemesanans = Auth::user()->pemesanans()
            ->with('armada', 'pembayaran')
            ->latest()
            ->paginate(10);

        return view('user.booking.history', compact('pemesanans'));
    }
}
