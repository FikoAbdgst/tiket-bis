@extends('layouts.admin')

@section('title', 'Detail Pembayaran')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Detail Pembayaran</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Detail Pembayaran -->
        <div class="bg-white shadow-lg rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4">Informasi Pembayaran</h3>
            <div class="space-y-2">
                <p><strong>Kode Booking:</strong> {{ $pembayaran->pemesanan->kode_booking }}</p>
                <p><strong>Customer:</strong> {{ $pembayaran->pemesanan->user->name }}</p>
                <p><strong>Email:</strong> {{ $pembayaran->pemesanan->user->email }}</p>
                <p><strong>Armada:</strong> {{ $pembayaran->pemesanan->armada->nama_bus }}</p>
                <p><strong>Rute:</strong> {{ $pembayaran->pemesanan->kota_asal }} -
                    {{ $pembayaran->pemesanan->kota_tujuan }}</p>
                <p><strong>Tanggal Bayar:</strong> {{ $pembayaran->tanggal_bayar->format('d/m/Y H:i') }}</p>
                <p><strong>Jumlah Bayar:</strong> Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</p>
                <p><strong>Metode:</strong> {{ $pembayaran->metode_pembayaran }}</p>
                <p><strong>Status:</strong>
                    <span
                        class="px-2 py-1 text-xs rounded-full 
                    @if ($pembayaran->status == 'pending') bg-yellow-100 text-yellow-800
                    @elseif($pembayaran->status == 'dikonfirmasi') bg-green-100 text-green-800
                    @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst($pembayaran->status) }}
                    </span>
                </p>
                @if ($pembayaran->catatan_admin)
                    <p><strong>Catatan Admin:</strong> {{ $pembayaran->catatan_admin }}</p>
                @endif
            </div>
        </div>

        <!-- Bukti Transfer -->
        <div class="bg-white shadow-lg rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4">Bukti Transfer</h3>
            @if ($pembayaran->bukti_transfer)
                <img src="{{ asset('storage/' . $pembayaran->bukti_transfer) }}" alt="Bukti Transfer"
                    class="w-full h-auto max-h-96 object-contain border rounded">
            @else
                <p class="text-gray-500 italic">Tidak ada bukti transfer</p>
            @endif
        </div>
    </div>

    @if ($pembayaran->status == 'pending')
        <!-- Form Konfirmasi/Tolak -->
        <div class="mt-6 bg-white shadow-lg rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4">Aksi Verifikasi</h3>
            <div class="flex space-x-4">
                <!-- Konfirmasi -->
                <form action="{{ route('admin.pembayaran.konfirmasi', $pembayaran) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Catatan (Opsional)</label>
                        <textarea name="catatan_admin" class="w-full border border-gray-300 rounded-md px-3 py-2" rows="3"></textarea>
                    </div>
                    <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded"
                        onclick="return confirm('Yakin ingin mengkonfirmasi pembayaran ini?')">
                        Konfirmasi
                    </button>
                </form>

                <!-- Tolak -->
                <form action="{{ route('admin.pembayaran.tolak', $pembayaran) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan</label>
                        <textarea name="catatan_admin" class="w-full border border-gray-300 rounded-md px-3 py-2" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                        onclick="return confirm('Yakin ingin menolak pembayaran ini?')">
                        Tolak
                    </button>
                </form>
            </div>
        </div>
    @endif

    <div class="mt-6">
        <a href="{{ route('admin.pembayaran.index') }}"
            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Kembali
        </a>
    </div>
@endsection
