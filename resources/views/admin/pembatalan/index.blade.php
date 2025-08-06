@extends('layouts.admin')

@section('title', 'Kelola Pembatalan & Refund')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Kelola Pembatalan & Refund</h1>
        <p class="text-gray-600 mt-2">Handle pengajuan pembatalan dan reschedule dari customer</p>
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

    <!-- Filter -->
    <div class="bg-white shadow-lg rounded-lg p-6 mb-6">
        <form method="GET" action="{{ route('admin.pembatalan.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Kode booking / Nama customer" class="w-full border border-gray-300 rounded-md px-3 py-2">
            </div>

            <!-- Status Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full border border-gray-300 rounded-md px-3 py-2">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <!-- Tanggal Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}"
                    class="w-full border border-gray-300 rounded-md px-3 py-2">
            </div>

            <!-- Button -->
            <div class="flex items-end space-x-2">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Filter
                </button>
                <a href="{{ route('admin.pembatalan.index') }}"
                    class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Tabel Pembatalan -->
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode Booking</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Armada</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rute</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Batal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Harga</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($pembatalans as $pembatalan)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $pembatalan->pemesanan->kode_booking }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $pembatalan->pemesanan->user->name }}
                                </div>
                                <div class="text-sm text-gray-500">{{ $pembatalan->pemesanan->user->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $pembatalan->pemesanan->armada->nama_bus }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $pembatalan->pemesanan->kota_asal }} - {{ $pembatalan->pemesanan->kota_tujuan }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $pembatalan->tanggal_pembatalan->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    Rp {{ number_format($pembatalan->pemesanan->total_harga, 0, ',', '.') }}
                                </div>
                                @if ($pembatalan->jumlah_refund > 0)
                                    <div class="text-sm text-green-600">
                                        Refund: Rp {{ number_format($pembatalan->jumlah_refund, 0, ',', '.') }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="px-2 py-1 text-xs rounded-full 
                                    @if ($pembatalan->status == 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($pembatalan->status == 'disetujui') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($pembatalan->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.pembatalan.show', $pembatalan) }}"
                                        class="text-indigo-600 hover:text-indigo-900">
                                        Detail
                                    </a>

                                    @if ($pembatalan->status == 'pending')
                                        <span class="text-gray-300">|</span>
                                        <button type="button" class="text-green-600 hover:text-green-900"
                                            onclick="openApprovalModal('{{ $pembatalan->id }}', '{{ $pembatalan->pemesanan->kode_booking }}', '{{ $pembatalan->pemesanan->total_harga }}')">
                                            Setujui
                                        </button>
                                        <span class="text-gray-300">|</span>
                                        <button type="button" class="text-red-600 hover:text-red-900"
                                            onclick="openRejectionModal('{{ $pembatalan->id }}', '{{ $pembatalan->pemesanan->kode_booking }}')">
                                            Tolak
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z">
                                        </path>
                                    </svg>
                                    <p>Tidak ada pengajuan pembatalan</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if ($pembatalans->hasPages())
        <div class="mt-6">
            {{ $pembatalans->links() }}
        </div>
    @endif

    <!-- Summary Stats -->
    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white shadow rounded-lg p-4">
            <div class="text-2xl font-bold text-yellow-600">{{ $pembatalans->where('status', 'pending')->count() }}</div>
            <div class="text-sm text-gray-600">Menunggu Review</div>
        </div>
        <div class="bg-white shadow rounded-lg p-4">
            <div class="text-2xl font-bold text-green-600">{{ $pembatalans->where('status', 'disetujui')->count() }}</div>
            <div class="text-sm text-gray-600">Disetujui</div>
        </div>
        <div class="bg-white shadow rounded-lg p-4">
            <div class="text-2xl font-bold text-red-600">{{ $pembatalans->where('status', 'ditolak')->count() }}</div>
            <div class="text-sm text-gray-600">Ditolak</div>
        </div>
    </div>

    <!-- Modal Setujui Pembatalan -->
    <div id="approvalModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Setujui Pembatalan</h3>
                    <button onclick="closeApprovalModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form id="approvalForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-2">Kode Booking: <span id="approvalBookingCode"
                                class="font-medium"></span></p>
                        <p class="text-sm text-gray-600 mb-4">Total Harga: <span id="approvalTotalPrice"
                                class="font-medium"></span></p>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Refund *</label>
                        <input type="number" name="jumlah_refund" id="approvalRefundAmount"
                            class="w-full border border-gray-300 rounded-md px-3 py-2" placeholder="0" min="0"
                            required>
                        <p class="text-xs text-gray-500 mt-1">Masukkan jumlah yang akan direfund ke customer</p>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Admin</label>
                        <textarea name="catatan_admin" class="w-full border border-gray-300 rounded-md px-3 py-2" rows="3"
                            placeholder="Catatan untuk customer (opsional)"></textarea>
                    </div>
                    <div class="flex space-x-3">
                        <button type="submit"
                            class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded flex-1">
                            Setujui Pembatalan
                        </button>
                        <button type="button" onclick="closeApprovalModal()"
                            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Tolak Pembatalan -->
    <div id="rejectionModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Tolak Pembatalan</h3>
                    <button onclick="closeRejectionModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form id="rejectionForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-4">Kode Booking: <span id="rejectionBookingCode"
                                class="font-medium"></span></p>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan *</label>
                        <textarea name="catatan_admin" class="w-full border border-gray-300 rounded-md px-3 py-2" rows="4"
                            placeholder="Jelaskan alasan mengapa pembatalan ditolak" required></textarea>
                    </div>
                    <div class="flex space-x-3">
                        <button type="submit"
                            class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded flex-1">
                            Tolak Pembatalan
                        </button>
                        <button type="button" onclick="closeRejectionModal()"
                            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openApprovalModal(id, bookingCode, totalPrice) {
            document.getElementById('approvalModal').classList.remove('hidden');
            document.getElementById('approvalBookingCode').textContent = bookingCode;
            document.getElementById('approvalTotalPrice').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(
                totalPrice);
            document.getElementById('approvalRefundAmount').max = totalPrice;
            document.getElementById('approvalForm').action = `/admin/pembatalan/${id}/approve`;
        }

        function closeApprovalModal() {
            document.getElementById('approvalModal').classList.add('hidden');
        }

        function openRejectionModal(id, bookingCode) {
            document.getElementById('rejectionModal').classList.remove('hidden');
            document.getElementById('rejectionBookingCode').textContent = bookingCode;
            document.getElementById('rejectionForm').action = `/admin/pembatalan/${id}/reject`;
        }

        function closeRejectionModal() {
            document.getElementById('rejectionModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const approvalModal = document.getElementById('approvalModal');
            const rejectionModal = document.getElementById('rejectionModal');

            if (event.target == approvalModal) {
                closeApprovalModal();
            }
            if (event.target == rejectionModal) {
                closeRejectionModal();
            }
        }
    </script>
@endsection
