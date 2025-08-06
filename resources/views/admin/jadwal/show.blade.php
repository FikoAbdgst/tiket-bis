@extends('layouts.admin')

@section('title', 'Detail Jadwal')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Detail Jadwal</h1>
    </div>

    <div class="bg-white shadow-lg rounded-lg p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-lg font-semibold mb-4">Informasi Jadwal</h3>
                <div class="space-y-2">
                    <p><strong>Armada:</strong> {{ $jadwal->armada->nama_bus }}</p>
                    <p><strong>Kelas:</strong> {{ ucfirst($jadwal->armada->kelas) }}</p>
                    <p><strong>Rute:</strong> {{ $jadwal->kota_asal }} - {{ $jadwal->kota_tujuan }}</p>
                    <p><strong>Tanggal:</strong> {{ $jadwal->tanggal_keberangkatan->format('d F Y') }}</p>
                    <p><strong>Jam:</strong> {{ date('H:i', strtotime($jadwal->jam_keberangkatan)) }}</p>
                    <p><strong>Harga:</strong> Rp {{ number_format($jadwal->harga_per_tiket, 0, ',', '.') }}</p>
                    <p><strong>Status:</strong>
                        <span
                            class="px-2 py-1 text-xs rounded-full {{ $jadwal->status == 'aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ ucfirst($jadwal->status) }}
                        </span>
                    </p>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-semibold mb-4">Statistik</h3>
                <div class="space-y-2">
                    <p><strong>Total Pemesanan:</strong> {{ $jadwal->pemesanans->count() }}</p>
                    <p><strong>Kursi Tersedia:</strong> {{ $jadwal->armada->jumlah_kursi }}</p>
                    <p><strong>Kursi Terpesan:</strong> {{ count($jadwal->kursi_terpesan) }}</p>
                    <p><strong>Kursi Kosong:</strong> {{ $jadwal->armada->jumlah_kursi - count($jadwal->kursi_terpesan) }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    @if ($jadwal->pemesanans->count() > 0)
        <div class="bg-white shadow-lg rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Daftar Pemesanan</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode Booking</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kursi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($jadwal->pemesanans as $pemesanan)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $pemesanan->kode_booking }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $pemesanan->user->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ implode(', ', json_decode($pemesanan->nomor_kursi)) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="px-2 py-1 text-xs rounded-full 
                            @if ($pemesanan->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($pemesanan->status == 'dikonfirmasi') bg-green-100 text-green-800
                            @elseif($pemesanan->status == 'dibatalkan') bg-red-100 text-red-800
                            @else bg-blue-100 text-blue-800 @endif">
                                        {{ ucfirst($pemesanan->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="mt-6">
        <a href="{{ route('admin.jadwal.index') }}"
            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Kembali
        </a>
    </div>
@endsection
