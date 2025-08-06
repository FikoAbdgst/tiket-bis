<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Armada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArmadaController extends Controller
{
    public function index()
    {
        $armadas = Armada::latest()->paginate(10);
        return view('admin.armada.index', compact('armadas'));
    }

    public function create()
    {
        return view('admin.armada.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bus' => 'required|string|max:255',
            'nomor_polisi' => 'required|string|unique:armadas',
            'jumlah_kursi' => 'required|integer|min:1',
            'kelas' => 'required|in:ekonomi,bisnis,executive',
            'foto_bus' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'supir' => 'required|string|max:255',
            'no_hp_supir' => 'required|string|max:20',
            'fasilitas' => 'nullable|string',
            'status' => 'required|in:aktif,maintenance,tidak_aktif'
        ]);

        if ($request->hasFile('foto_bus')) {
            $validated['foto_bus'] = $request->file('foto_bus')->store('armada', 'public');
        }

        Armada::create($validated);

        return redirect()->route('admin.armada.index')->with('success', 'Armada berhasil ditambahkan');
    }

    public function show(Armada $armada)
    {
        return view('admin.armada.show', compact('armada'));
    }

    public function edit(Armada $armada)
    {
        return view('admin.armada.edit', compact('armada'));
    }

    public function update(Request $request, Armada $armada)
    {
        $validated = $request->validate([
            'nama_bus' => 'required|string|max:255',
            'nomor_polisi' => 'required|string|unique:armadas,nomor_polisi,' . $armada->id,
            'jumlah_kursi' => 'required|integer|min:1',
            'kelas' => 'required|in:ekonomi,bisnis,executive',
            'foto_bus' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'supir' => 'required|string|max:255',
            'no_hp_supir' => 'required|string|max:20',
            'fasilitas' => 'nullable|string',
            'status' => 'required|in:aktif,maintenance,tidak_aktif'
        ]);

        if ($request->hasFile('foto_bus')) {
            // Delete old photo
            if ($armada->foto_bus) {
                Storage::disk('public')->delete($armada->foto_bus);
            }
            $validated['foto_bus'] = $request->file('foto_bus')->store('armada', 'public');
        }

        $armada->update($validated);

        return redirect()->route('admin.armada.index')->with('success', 'Armada berhasil diupdate');
    }

    public function destroy(Armada $armada)
    {
        if ($armada->foto_bus) {
            Storage::disk('public')->delete($armada->foto_bus);
        }

        $armada->delete();

        return redirect()->route('admin.armada.index')->with('success', 'Armada berhasil dihapus');
    }
}
