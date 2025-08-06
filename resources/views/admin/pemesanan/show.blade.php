@extends('layouts.admin')

@section('title', 'Detail Pemesanan')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Detail Pemesanan</h1>
        <p class="text-gray-600 mt-2">Detail lengkap pemesanan {{ $pemesanan->kode_booking }}</p>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Detail Pemesanan -->
        <div class="bg-white shadow-lg rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                Informasi Pemesanan
            </h3>
            <div class="space-y-3">
                <div class="border-b pb-2">
                    <p class="text-sm text-gray-600">Kode Booking</p>
                    <p class="font-semibold text-lg">{{ $pemesanan->kode_booking }}</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Pemesanan</p>
                        <p class="font-medium">{{ $pemesanan->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Status</p>
                        <span
                            class="px-2 py-1 text-xs rounded-full 
                            @if ($pemesanan->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($pemesanan->status == 'dikonfirmasi') bg-green-100 text-green-800
                            @elseif($pemesanan->status == 'selesai') bg-blue-100 text-blue-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($pemesanan->status) }}
                        </span>
                    </div>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Total Harga</p>
                    <p class="font-bold text-xl text-green-600">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}
                    </p>
                </div>
                @if ($pemesanan->catatan_admin)
                    <div class="bg-gray-50 p-3 rounded">
                        <p class="text-sm text-gray-600">Catatan Admin</p>
                        <p class="font-medium">{{ $pemesanan->catatan_admin }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Detail Customer -->
        <div class="bg-white shadow-lg rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Informasi Customer
            </h3>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-600">Nama Lengkap</p>
                    <p class="font-medium">{{ $pemesanan->user->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Email</p>
                    <p class="font-medium">{{ $pemesanan->user->email }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">No. Telepon</p>
                    <p class="font-medium">{{ $pemesanan->no_telepon ?? 'Tidak tersedia' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Jumlah Penumpang</p>
                    <p class="font-medium">{{ $pemesanan->jumlah_penumpang }} orang</p>
                </div>
            </div>
        </div>

        <!-- Detail Perjalanan -->
        <div class="bg-white shadow-lg rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 0h6M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V9a2 2 0 00-2-2h-2">
                    </path>
                </svg>
                Informasi Perjalanan
            </h3>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-600">Armada</p>
                    <p class="font-medium">{{ $pemesanan->armada->nama_bus }}</p>
                    <p class="text-sm text-gray-500">{{ $pemesanan->armada->kelas }} • {{ $pemesanan->armada->kapasitas }}
                        kursi</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Kota Asal</p>
                        <p class="font-medium">{{ $pemesanan->kota_asal }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Kota Tujuan</p>
                        <p class="font-medium">{{ $pemesanan->kota_tujuan }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Keberangkatan</p>
                        <p class="font-medium">
                            {{ \Carbon\Carbon::parse($pemesanan->tanggal_keberangkatan)->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Waktu Berangkat</p>
                        <p class="font-medium">{{ $pemesanan->jadwal ? $pemesanan->jadwal->waktu_berangkat : '-' }}</p>
                    </div>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Kursi Dipilih</p>
                    <div class="flex flex-wrap gap-1 mt-1">
                        @if (is_array($pemesanan->kursi_dipilih))
                            @foreach ($pemesanan->kursi_dipilih as $kursi)
                                <span
                                    class="bg-blue-100 text-blue-800 px-2 py-1 text-xs rounded">{{ $kursi }}</span>
                            @endforeach
                        @else
                            <span
                                class="bg-blue-100 text-blue-800 px-2 py-1 text-xs rounded">{{ $pemesanan->kursi_dipilih }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Pembayaran -->
        <div class="bg-white shadow-lg rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                    </path>
                </svg>
                Status Pembayaran
            </h3>
            @if ($pemesanan->pembayaran)
                <div class="space-y-3">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Status Pembayaran</p>
                            <span
                                class="px-2 py-1 text-xs rounded-full 
                                @if ($pemesanan->pembayaran->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($pemesanan->pembayaran->status == 'dikonfirmasi') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst($pemesanan->pembayaran->status) }}
                            </span>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Metode Pembayaran</p>
                            <p class="font-medium">{{ $pemesanan->pembayaran->metode_pembayaran }}</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Jumlah Bayar</p>
                        <p class="font-bold text-lg">Rp
                            {{ number_format($pemesanan->pembayaran->jumlah_bayar, 0, ',', '.') }}</p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.pembayaran.show', $pemesanan->pembayaran) }}"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                            Lihat Detail Pembayaran
                        </a>
                    </div>
                </div>
            @else
                <p class="text-gray-500 italic">Belum ada pembayaran</p>
            @endif
        </div>
    </div>

    <!-- Status Pembatalan -->
    @if ($pemesanan->pembatalan)
        <div class="mt-6 bg-white shadow-lg rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z">
                    </path>
                </svg>
                Informasi Pembatalan
            </h3>
            <div class="space-y-3">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Status Pembatalan</p>
                        <span
                            class="px-2 py-1 text-xs rounded-full 
                            @if ($pemesanan->pembatalan->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($pemesanan->pembatalan->status == 'disetujui') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($pemesanan->pembatalan->status) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Pembatalan</p>
                        <p class="font-medium">{{ $pemesanan->pembatalan->tanggal_pembatalan->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Alasan Pembatalan</p>
                    <p class="font-medium">{{ $pemesanan->pembatalan->alasan }}</p>
                </div>
                @if ($pemesanan->pembatalan->jumlah_refund > 0)
                    <div>
                        <p class="text-sm text-gray-600">Jumlah Refund</p>
                        <p class="font-bold text-green-600">Rp
                            {{ number_format($pemesanan->pembatalan->jumlah_refund, 0, ',', '.') }}</p>
                    </div>
                @endif
                @if ($pemesanan->pembatalan->catatan_admin)
                    <div class="bg-gray-50 p-3 rounded">
                        <p class="text-sm text-gray-600">Catatan Admin</p>
                        <p class="font-medium">{{ $pemesanan->pembatalan->catatan_admin }}</p>
                    </div>
                @endif
                <div class="flex space-x-2">
                    <a href="{{ route('admin.pembatalan.show', $pemesanan->pembatalan) }}"
                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm">
                        Kelola Pembatalan
                    </a>
                </div>
            </div>
        </div>
    @endif

    <!-- Form Aksi Admin -->
    @if ($pemesanan->status != 'dibatalkan' && $pemesanan->status != 'selesai')
        <div class="mt-6 bg-white shadow-lg rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4">Aksi Admin</h3>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @if ($pemesanan->status == 'pending')
                    <!-- Konfirmasi Pemesanan -->
                    <div class="border rounded-lg p-4">
                        <h4 class="font-medium text-green-600 mb-3">Konfirmasi Pemesanan</h4>
                        <form action="{{ route('admin.pemesanan.konfirmasi', $pemesanan) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Catatan (Opsional)</label>
                                <textarea name="catatan_admin" class="w-full border border-gray-300 rounded-md px-3 py-2" rows="2"
                                    placeholder="Tambahkan catatan jika diperlukan"></textarea>
                            </div>
                            <button type="submit"
                                class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded w-full"
                                onclick="return confirm('Yakin ingin mengkonfirmasi pemesanan ini?')">
                                Konfirmasi Pemesanan
                            </button>
                        </form>
                    </div>
                @endif

                <!-- Batalkan Pemesanan Manual -->
                <div class="border rounded-lg p-4">
                    <h4 class="font-medium text-red-600 mb-3">Batalkan Pemesanan</h4>
                    <form action="{{ route('admin.pemesanan.batalkan', $pemesanan) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Pembatalan *</label>
                            <textarea name="alasan_pembatalan" class="w-full border border-gray-300 rounded-md px-3 py-2" rows="2"
                                placeholder="Jelaskan alasan pembatalan" required></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Refund</label>
                            <input type="number" name="jumlah_refund"
                                class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="0" min="0"
                                max="{{ $pemesanan->total_harga }}">
                            <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ada refund</p>
                        </div>
                        <button type="submit"
                            class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded w-full"
                            onclick="return confirm('Yakin ingin membatalkan pemesanan ini?')">
                            Batalkan Pemesanan
                        </button>
                    </form>
                </div>

                <!-- Reschedule Pemesanan -->
                @if ($pemesanan->status == 'dikonfirmasi')
                    <div class="border rounded-lg p-4 lg:col-span-2">
                        <h4 class="font-medium text-blue-600 mb-3">Reschedule Pemesanan</h4>
                        <form action="{{ route('admin.pemesanan.reschedule', $pemesanan) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Jadwal Baru *</label>
                                    <select name="jadwal_id" class="w-full border border-gray-300 rounded-md px-3 py-2"
                                        required>
                                        <option value="">Pilih Jadwal Baru</option>
                                        <!-- Options akan diisi dari controller atau AJAX -->
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Admin</label>
                                    <textarea name="catatan_admin" class="w-full border border-gray-300 rounded-md px-3 py-2" rows="1"
                                        placeholder="Catatan reschedule"></textarea>
                                </div>
                            </div>
                            <div class="mt-4">
                                <button type="submit"
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                                    onclick="return confirm('Yakin ingin reschedule pemesanan ini?')">
                                    Reschedule Pemesanan
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Navigation -->
    <div class="mt-6 flex space-x-4">
        <a href="{{ route('admin.pemesanan.index') }}"
            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Kembali ke Daftar
        </a>

        @if ($pemesanan->pembayaran)
            <a href="{{ route('admin.pembayaran.show', $pemesanan->pembayaran) }}"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Kelola Pembayaran
            </a>
        @endif

        @if ($pemesanan->pembatalan)
            <a href="{{ route('admin.pembatalan.show', $pemesanan->pembatalan) }}"
                class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                Kelola Pembatalan
            </a>
        @endif
    </div>
@endsection
