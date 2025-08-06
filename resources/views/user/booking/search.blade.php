<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Tiket Bus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg p-6 mb-8">
            <h1 class="text-3xl font-bold text-white text-center">Cari Tiket Bus</h1>
            <p class="text-blue-100 text-center mt-2">Temukan jadwal perjalanan terbaik</p>
        </div>

        <!-- Form Pencarian -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kota Asal</label>
                    <select name="kota_asal"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500"
                        required>
                        <option value="">Pilih Kota</option>
                        <option value="Jakarta" {{ request('kota_asal') == 'Jakarta' ? 'selected' : '' }}>Jakarta
                        </option>
                        <option value="Bandung" {{ request('kota_asal') == 'Bandung' ? 'selected' : '' }}>Bandung
                        </option>
                        <option value="Surabaya" {{ request('kota_asal') == 'Surabaya' ? 'selected' : '' }}>Surabaya
                        </option>
                        <option value="Yogyakarta" {{ request('kota_asal') == 'Yogyakarta' ? 'selected' : '' }}>
                            Yogyakarta</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kota Tujuan</label>
                    <select name="kota_tujuan"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500"
                        required>
                        <option value="">Pilih Kota</option>
                        <option value="Jakarta" {{ request('kota_tujuan') == 'Jakarta' ? 'selected' : '' }}>Jakarta
                        </option>
                        <option value="Bandung" {{ request('kota_tujuan') == 'Bandung' ? 'selected' : '' }}>Bandung
                        </option>
                        <option value="Surabaya" {{ request('kota_tujuan') == 'Surabaya' ? 'selected' : '' }}>Surabaya
                        </option>
                        <option value="Yogyakarta" {{ request('kota_tujuan') == 'Yogyakarta' ? 'selected' : '' }}>
                            Yogyakarta</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Keberangkatan</label>
                    <input type="date" name="tanggal_keberangkatan" value="{{ request('tanggal_keberangkatan') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <div class="md:col-span-2 flex items-end">
                    <button type="submit"
                        class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition-colors font-medium">
                        🔍 Cari Jadwal
                    </button>
                </div>
            </form>
        </div>

        <!-- Hasil Pencarian -->
        @if ($jadwals->count() > 0)
            <div class="space-y-4">
                <h3 class="text-xl font-semibold text-gray-800">Jadwal Tersedia</h3>
                @foreach ($jadwals as $jadwal)
                    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center space-x-4 mb-3">
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-gray-800">
                                            {{ $jadwal->jam_keberangkatan->format('H:i') }}
                                        </div>
                                        <div class="text-sm text-gray-600">{{ $jadwal->kota_asal }}</div>
                                    </div>
                                    <div class="flex-1 relative">
                                        <div class="border-t-2 border-gray-300"></div>
                                        <div
                                            class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-blue-100 rounded-full p-1">
                                            🚌
                                        </div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-sm text-gray-600">{{ $jadwal->kota_tujuan }}</div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-600">Bus:</span>
                                        <div class="font-medium">{{ $jadwal->armada->nama_bus }}</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Kelas:</span>
                                        <div class="font-medium">{{ $jadwal->armada->kelas }}</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Kursi Tersedia:</span>
                                        <div class="font-medium text-green-600">
                                            {{ $jadwal->armada->jumlah_kursi - count($jadwal->kursi_terpesan) }}
                                        </div>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Harga:</span>
                                        <div class="text-2xl font-bold text-blue-600">
                                            Rp {{ number_format($jadwal->harga_per_tiket, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="ml-6">
                                <a href="{{ route('user.booking.select-seat', $jadwal) }}"
                                    class="bg-green-600 text-white px-6 py-3 rounded-md hover:bg-green-700 transition-colors font-medium">
                                    Pilih Kursi
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @elseif(request()->filled(['kota_asal', 'kota_tujuan', 'tanggal_keberangkatan']))
            <div class="text-center py-8">
                <div class="text-gray-400 text-6xl mb-4">🚌</div>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">Tidak ada jadwal tersedia</h3>
                <p class="text-gray-500">Coba ubah tanggal atau rute perjalanan</p>
            </div>
        @endif
    </div>
</body>

</html>
