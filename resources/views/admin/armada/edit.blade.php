@extends('layouts.admin')

@section('title', 'Edit Armada')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Edit Armada</h2>
            <p class="text-gray-600">Update informasi armada {{ $armada->nama_bus }}</p>
        </div>

        <div class="bg-white shadow-lg rounded-lg">
            <form method="POST" action="{{ route('admin.armada.update', $armada) }}" enctype="multipart/form-data"
                class="p-6 space-y-6">
                @csrf
                @method('PUT')

                <!-- Nama Bus -->
                <div>
                    <label for="nama_bus" class="block text-sm font-medium text-gray-700">Nama Bus</label>
                    <input type="text" name="nama_bus" id="nama_bus" required
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                        value="{{ old('nama_bus', $armada->nama_bus) }}">
                    @error('nama_bus')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nomor Polisi -->
                <div>
                    <label for="nomor_polisi" class="block text-sm font-medium text-gray-700">Nomor Polisi</label>
                    <input type="text" name="nomor_polisi" id="nomor_polisi" required
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                        value="{{ old('nomor_polisi', $armada->nomor_polisi) }}">
                    @error('nomor_polisi')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kelas dan Jumlah Kursi -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="kelas" class="block text-sm font-medium text-gray-700">Kelas</label>
                        <select name="kelas" id="kelas" required
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Pilih Kelas</option>
                            <option value="ekonomi" {{ old('kelas', $armada->kelas) == 'ekonomi' ? 'selected' : '' }}>
                                Ekonomi</option>
                            <option value="bisnis" {{ old('kelas', $armada->kelas) == 'bisnis' ? 'selected' : '' }}>Bisnis
                            </option>
                            <option value="executive" {{ old('kelas', $armada->kelas) == 'executive' ? 'selected' : '' }}>
                                Executive</option>
                        </select>
                        @error('kelas')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="jumlah_kursi" class="block text-sm font-medium text-gray-700">Jumlah Kursi</label>
                        <input type="number" name="jumlah_kursi" id="jumlah_kursi" required min="1"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            value="{{ old('jumlah_kursi', $armada->jumlah_kursi) }}">
                        @error('jumlah_kursi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Current Photo -->
                @if ($armada->foto_bus)
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Foto Saat Ini</label>
                        <div class="mt-1">
                            <img src="{{ asset('storage/' . $armada->foto_bus) }}" alt="{{ $armada->nama_bus }}"
                                class="h-32 w-32 object-cover rounded-lg">
                        </div>
                    </div>
                @endif

                <!-- Foto Bus -->
                <div>
                    <label for="foto_bus" class="block text-sm font-medium text-gray-700">
                        {{ $armada->foto_bus ? 'Ganti Foto Bus' : 'Foto Bus' }}
                    </label>
                    <input type="file" name="foto_bus" id="foto_bus" accept="image/*"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <p class="mt-1 text-sm text-gray-500">Format: JPG, PNG. Maksimal 2MB</p>
                    @error('foto_bus')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Supir dan No HP -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="supir" class="block text-sm font-medium text-gray-700">Nama Supir</label>
                        <input type="text" name="supir" id="supir" required
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            value="{{ old('supir', $armada->supir) }}">
                        @error('supir')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="no_hp_supir" class="block text-sm font-medium text-gray-700">No HP Supir</label>
                        <input type="text" name="no_hp_supir" id="no_hp_supir" required
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            value="{{ old('no_hp_supir', $armada->no_hp_supir) }}">
                        @error('no_hp_supir')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Fasilitas -->
                <div>
                    <label for="fasilitas" class="block text-sm font-medium text-gray-700">Fasilitas</label>
                    <textarea name="fasilitas" id="fasilitas" rows="3"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                        placeholder="AC, WiFi, Toilet, dll">{{ old('fasilitas', $armada->fasilitas) }}</textarea>
                    @error('fasilitas')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                    <select name="status" id="status" required
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Pilih Status</option>
                        <option value="aktif" {{ old('status', $armada->status) == 'aktif' ? 'selected' : '' }}>Aktif
                        </option>
                        <option value="maintenance"
                            {{ old('status', $armada->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        <option value="tidak_aktif"
                            {{ old('status', $armada->status) == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Buttons -->
                <div class="flex justify-end space-x-3 pt-6 border-t">
                    <a href="{{ route('admin.armada.index') }}"
                        class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                        Update Armada
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
