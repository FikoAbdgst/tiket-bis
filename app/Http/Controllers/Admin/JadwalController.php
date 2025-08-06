<?php
// app/Http/Controllers/Admin/JadwalController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Armada;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwals = Jadwal::with('armada')->latest()->paginate(10);
        return view('admin.jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        $armadas = Armada::where('status', 'aktif')->get();
        return view('admin.jadwal.create', compact('armadas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'armada_id' => 'required|exists:armadas,id',
            'kota_asal' => 'required|string|max:255',
            'kota_tujuan' => 'required|string|max:255',
            'tanggal_keberangkatan' => 'required|date|after_or_equal:today',
            'jam_keberangkatan' => 'required',
            'harga_per_tiket' => 'required|numeric|min:0',
            'status' => 'required|in:aktif,tidak_aktif'
        ]);

        Jadwal::create($request->all());

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil ditambahkan!');
    }

    public function show(Jadwal $jadwal)
    {
        $jadwal->load('armada');
        return view('admin.jadwal.show', compact('jadwal'));
    }

    public function edit(Jadwal $jadwal)
    {
        $armadas = Armada::where('status', 'aktif')->get();
        return view('admin.jadwal.edit', compact('jadwal', 'armadas'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $request->validate([
            'armada_id' => 'required|exists:armadas,id',
            'kota_asal' => 'required|string|max:255',
            'kota_tujuan' => 'required|string|max:255',
            'tanggal_keberangkatan' => 'required|date',
            'jam_keberangkatan' => 'required',
            'harga_per_tiket' => 'required|numeric|min:0',
            'status' => 'required|in:aktif,tidak_aktif'
        ]);

        $jadwal->update($request->all());

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil diperbarui!');
    }

    public function destroy(Jadwal $jadwal)
    {
        // Cek apakah jadwal memiliki pemesanan aktif
        if ($jadwal->pemesanans()->where('status', '!=', 'dibatalkan')->exists()) {
            return redirect()->route('admin.jadwal.index')->with('error', 'Tidak dapat menghapus jadwal yang memiliki pemesanan aktif!');
        }

        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil dihapus!');
    }
}
