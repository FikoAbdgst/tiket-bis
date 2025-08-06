@extends('layouts.admin')

@section('title', 'Detail Pembatalan')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Detail Pembatalan</h1>
        <p class="text-gray-600 mt-2">Detail lengkap pengajuan pembatalan {{ $pembatalan->pemesanan->kode_booking }}</p>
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
        <!-- Detail Pembatalan -->
        <div class="bg-white shadow-lg rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z">
                    </path>
                </svg>
                Informasi Pembatalan
            </h3>
            <div class="space-y-3">
                <div class="border-b pb-2">
                    <p class="text-sm text-gray-600">Kode Booking</p>
                    <p class="font-semibold text-lg">{{ $pembatalan->pemesanan->kode_booking }}</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Pembatalan</p>
                        <p class="font-medium">{{ $pembatalan->tanggal_pembatalan->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Status</p>
                        <span
                            class="px-2 py-1 text-xs rounded-full 
                            @if ($pembatalan->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($pembatalan->status == 'disetujui') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($pembatalan->status) }}
                        </span>
                    </div>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Alasan Pembatalan</p>
                    <p class="font-medium bg-gray-50 p-3 rounded">{{ $pembatalan->alasan }}</p>
                </div>
                @if ($pembatalan->jumlah_refund > 0)
                    <div>
                        <p class="text-sm text-gray-600">Jumlah Refund</p>
                        <p class="font-bold text-xl text-green-600">Rp
                            {{ number_format($pembatalan->jumlah_refund, 0, ',', '.') }}</p>
                    </div>
                @endif
                @if ($pembatalan->catatan_admin)
                    <div class="bg-blue-50 p-3 rounded">
                        <p class="text-sm text-gray-600">Catatan Admin</p>
                        <p class="font-medium">{{ $pembatalan->catatan_admin }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Detail Pemesanan Terkait -->
        <div class="bg-white shadow-lg rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                Detail Pemesanan
            </h3>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-600">Customer</p>
                    <p class="font-medium">{{ $pembatalan->pemesanan->user->name }}</p>
                    <p class="text-sm text-gray-500">{{ $pembatalan->pemesanan->user->email }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Armada</p>
                    <p class="font-medium">{{ $pembatalan->pemesanan->armada->nama_bus }}</p>
                    <p class="text-sm text-gray-500">{{ $pembatalan->pemesanan->armada->kelas }}</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Kota Asal</p>
                        <p class="font-medium">{{ $pembatalan->pemesanan->kota_asal }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Kota Tujuan</p>
                        <p class="font-medium">{{ $pembatalan->pemesanan->kota_tujuan }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Keberangkatan</p>
                        <p class="font-medium">
                            {{ \Carbon\Carbon::parse($pembatalan->pemesanan->tanggal_keberangkatan)->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Jumlah Penumpang</p>
                        <p class="font-medium">{{ $pembatalan->pemesanan->jumlah_penumpang }} orang</p>
                    </div>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Kursi Dipilih</p>
                    <div class="flex flex-wrap gap-1 mt-1">
                        @if (is_array($pembatalan->pemesanan->kursi_dipilih))
                            @foreach ($pembatalan->pemesanan->kursi_dipilih as $kursi)
                                <span
                                    class="bg-blue-100 text-blue-800 px-2 py-1 text-xs rounded">{{ $kursi }}</span>
                            @endforeach
                        @else
                            <span
                                class="bg-blue-100 text-blue-800 px-2 py-1 text-xs rounded">{{ $pembatalan->pemesanan->kursi_dipilih }}</span>
                        @endif
                    </div>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Total Harga</p>
                    <p class="font-bold text-xl text-gray-900">Rp
                        {{ number_format($pembatalan->pemesanan->total_harga, 0, ',', '.') }}</p>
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
            @if ($pembatalan->pemesanan->pembayaran)
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Status Pembayaran</p>
                        <span
                            class="px-2 py-1 text-xs rounded-full 
                            @if ($pembatalan->pemesanan->pembayaran->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($pembatalan->pemesanan->pembayaran->status == 'dikonfirmasi') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($pembatalan->pemesanan->pembayaran->status) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Jumlah Dibayar</p>
                        <p class="font-bold text-lg">Rp
                            {{ number_format($pembatalan->pemesanan->pembayaran->jumlah_bayar, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Metode Pembayaran</p>
                        <p class="font-medium">{{ $pembatalan->pemesanan->pembayaran->metode_pembayaran }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Pembayaran</p>
                        <p class="font-medium">{{ $pembatalan->pemesanan->pembayaran->tanggal_bayar->format('d/m/Y H:i') }}
                        </p>
                    </div>
                </div>
            @else
                <p class="text-gray-500 italic">Belum ada pembayaran</p>
            @endif
        </div>

        <!-- Timeline Pembatalan -->
        <div class="bg-white shadow-lg rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Timeline
            </h3>
            <div class="space-y-4">
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-3 h-3 bg-blue-500 rounded-full mt-1.5"></div>
                    <div class="ml-3">
                        <p class="text-sm font-medium">Pemesanan Dibuat</p>
                        <p class="text-xs text-gray-500">{{ $pembatalan->pemesanan->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                @if ($pembatalan->pemesanan->pembayaran)
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-3 h-3 bg-green-500 rounded-full mt-1.5"></div>
                        <div class="ml-3">
                            <p class="text-sm font-medium">Pembayaran Dilakukan</p>
                            <p class="text-xs text-gray-500">
                                {{ $pembatalan->pemesanan->pembayaran->tanggal_bayar->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                @endif

                <div class="flex items-start">
                    <div class="flex-shrink-0 w-3 h-3 bg-red-500 rounded-full mt-1.5"></div>
                    <div class="ml-3">
                        <p class="text-sm font-medium">Pengajuan Pembatalan</p>
                        <p class="text-xs text-gray-500">{{ $pembatalan->tanggal_pembatalan->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                @if ($pembatalan->status != 'pending')
                    <div class="flex items-start">
                        <div
                            class="flex-shrink-0 w-3 h-3 
                            @if ($pembatalan->status == 'disetujui') bg-green-500 @else bg-red-500 @endif rounded-full mt-1.5">
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium">
                                Pembatalan {{ ucfirst($pembatalan->status) }}
                            </p>
                            <p class="text-xs text-gray-500">{{ $pembatalan->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Form Aksi Admin -->
    @if ($pembatalan->status == 'pending')
        <div class="mt-6 bg-white shadow-lg rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4">Tindakan Admin</h3>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Setujui Pembatalan -->
                <div class="border border-green-200 rounded-lg p-4">
                    <h4 class="font-medium text-green-600 mb-3 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        Setujui Pembatalan
                    </h4>
                    <form action="{{ route('admin.pembatalan.approve', $pembatalan) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Refund *</label>
                            <input type="number" name="jumlah_refund"
                                class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="0" min="0"
                                max="{{ $pembatalan->pemesanan->total_harga }}" required>
                            <p class="text-xs text-gray-500 mt-1">
                                Maksimal: Rp {{ number_format($pembatalan->pemesanan->total_harga, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Admin</label>
                            <textarea name="catatan_admin" class="w-full border border-gray-300 rounded-md px-3 py-2" rows="3"
                                placeholder="Catatan untuk customer (opsional)"></textarea>
                        </div>
                        <button type="submit"
                            class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded w-full"
                            onclick="return confirm('Yakin ingin menyetujui pembatalan ini?')">
                            Setujui Pembatalan
                        </button>
                    </form>
                </div>

                <!-- Tolak Pembatalan -->
                <div class="border border-red-200 rounded-lg p-4">
                    <h4 class="font-medium text-red-600 mb-3 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Tolak Pembatalan
                    </h4>
                    <form action="{{ route('admin.pembatalan.reject', $pembatalan) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan *</label>
                            <textarea name="catatan_admin" class="w-full border border-gray-300 rounded-md px-3 py-2" rows="4"
                                placeholder="Jelaskan alasan mengapa pembatalan ditolak" required></textarea>
                        </div>
                        <button type="submit"
                            class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded w-full"
                            onclick="return confirm('Yakin ingin menolak pembatalan ini?')">
                            Tolak Pembatalan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Navigation -->
    <div class="mt-6 flex space-x-4">
        <a href="{{ route('admin.pembatalan.index') }}"
            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Kembali ke Daftar
        </a>

        <a href="{{ route('admin.pemesanan.show', $pembatalan->pemesanan) }}"
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Lihat Detail Pemesanan
        </a>

        @if ($pembatalan->pemesanan->pembayaran)
            <a href="{{ route('admin.pembayaran.show', $pembatalan->pemesanan->pembayaran) }}"
                class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                Lihat Detail Pembayaran
            </a>
        @endif
    </div>
@endsection
