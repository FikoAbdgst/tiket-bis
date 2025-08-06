@extends('layouts.admin')

@section('title', 'Tambah Jadwal')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Tambah Jadwal</h1>
    </div>

    <div class="bg-white shadow-lg rounded-lg p-6">
        <form action="{{ route('admin.jadwal.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Armada</label>
                    <select name="armada_id" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                        <option value="">Pilih Armada</option>
                        @foreach ($armadas as $armada)
                            <option value="{{ $armada->id }}" {{ old('armada_id') == $armada->id ? 'selected' : '' }}>
                                {{ $armada->nama_bus }} ({{ $armada->kelas }})
                            </option>
                        @endforeach
                    </select>
                    @error('armada_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                        <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="tidak_aktif" {{ old('status') == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif
                        </option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kota Asal</label>
                    <input type="text" name="kota_asal" value="{{ old('kota_asal') }}"
                        class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                    @error('kota_asal')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kota Tujuan</label>
                    <input type="text" name="kota_tujuan" value="{{ old('kota_tujuan') }}"
                        class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                    @error('kota_tujuan')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Keberangkatan</label>
                    <input type="date" name="tanggal_keberangkatan" value="{{ old('tanggal_keberangkatan') }}"
                        class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                    @error('tanggal_keberangkatan')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jam Keberangkatan</label>
                    <input type="time" name="jam_keberangkatan" value="{{ old('jam_keberangkatan') }}"
                        class="w-full border border-gray-300 rounded-md px-3 py-2" required>
                    @error('jam_keberangkatan')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Harga per Tiket</label>
                    <input type="number" name="harga_per_tiket" value="{{ old('harga_per_tiket') }}"
                        class="w-full border border-gray-300 rounded-md px-3 py-2" min="0" step="1000" required>
                    @error('harga_per_tiket')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex space-x-4">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Simpan
                </button>
                <a href="{{ route('admin.jadwal.index') }}"
                    class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
