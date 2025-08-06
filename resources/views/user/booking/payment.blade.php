<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Kursi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-4">Pilih Kursi Perjalanan</h1>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div>
                    <span class="text-gray-600">Rute:</span>
                    <div class="font-semibold">{{ $jadwal->kota_asal }} → {{ $jadwal->kota_tujuan }}</div>
                </div>
                <div>
                    <span class="text-gray-600">Bus:</span>
                    <div class="font-semibold">{{ $jadwal->armada->nama_bus }}</div>
                </div>
                <div>
                    <span class="text-gray-600">Tanggal:</span>
                    <div class="font-semibold">{{ $jadwal->tanggal_keberangkatan->format('d M Y') }}</div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Layout Kursi -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold mb-4">Layout Kursi Bus</h3>

                    <!-- Legenda -->
                    <div class="flex justify-center space-x-6 mb-6 text-sm">
                        <div class="flex items-center">
                            <div class="w-6 h-6 bg-green-500 rounded mr-2"></div>
                            <span>Tersedia</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-6 h-6 bg-blue-500 rounded mr-2"></div>
                            <span>Dipilih</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-6 h-6 bg-red-500 rounded mr-2"></div>
                            <span>Terpesan</span>
                        </div>
                    </div>

                    <!-- Bus Layout -->
                    <div class="max-w-md mx-auto">
                        <!-- Driver Area -->
                        <div class="bg-gray-200 rounded-t-lg p-3 text-center text-sm font-medium mb-4">
                            🚗 Supir
                        </div>

                        <!-- Seats Grid -->
                        <div class="grid grid-cols-4 gap-2">
                            @for ($i = 1; $i <= $jadwal->armada->jumlah_kursi; $i++)
                                @if ($i % 4 == 3)
                                    <!-- Lorong setelah kursi ke-2 di setiap baris -->
                                    <div class="col-span-1"></div>
                                @endif

                                <button type="button" data-kursi="{{ $i }}"
                                    class="seat-btn aspect-square rounded text-sm font-medium transition-colors
                                        @if (in_array($i, $kursi_terpesan)) bg-red-500 text-white cursor-not-allowed
                                        @else
                                            bg-green-500 text-white hover:bg-green-600 cursor-pointer @endif"
                                    @if (in_array($i, $kursi_terpesan)) disabled @endif>
                                    {{ $i }}
                                </button>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Booking -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                    <h3 class="text-lg font-semibold mb-4">Detail Pemesanan</h3>

                    <form method="POST" action="{{ route('user.booking.store', $jadwal) }}" id="bookingForm">
                        @csrf

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kursi Dipilih</label>
                            <div id="selected-seats" class="text-sm text-gray-600">Belum ada kursi dipilih</div>
                        </div>

                        <div id="passenger-forms"></div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">No. HP</label>
                            <input type="tel" name="no_hp"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500"
                                required>
                        </div>

                        <div class="border-t pt-4 mb-4">
                            <div class="flex justify-between text-sm mb-2">
                                <span>Harga per tiket:</span>
                                <span>Rp {{ number_format($jadwal->harga_per_tiket, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm mb-2">
                                <span>Jumlah penumpang:</span>
                                <span id="passenger-count">0</span>
                            </div>
                            <div class="flex justify-between font-semibold text-lg">
                                <span>Total:</span>
                                <span id="total-price">Rp 0</span>
                            </div>
                        </div>

                        <button type="submit" id="submitBtn"
                            class="w-full bg-blue-600 text-white py-3 rounded-md hover:bg-blue-700 transition-colors font-medium disabled:bg-gray-400 disabled:cursor-not-allowed"
                            disabled>
                            Lanjut ke Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const selectedSeats = new Set();
        const pricePerTicket = {{ $jadwal->harga_per_tiket }};

        document.querySelectorAll('.seat-btn:not([disabled])').forEach(btn => {
            btn.addEventListener('click', function() {
                const seatNum = this.dataset.kursi;

                if (selectedSeats.has(seatNum)) {
                    selectedSeats.delete(seatNum);
                    this.classList.remove('bg-blue-500');
                    this.classList.add('bg-green-500', 'hover:bg-green-600');
                } else {
                    selectedSeats.add(seatNum);
                    this.classList.remove('bg-green-500', 'hover:bg-green-600');
                    this.classList.add('bg-blue-500');
                }

                updateBookingInfo();
            });
        });

        function updateBookingInfo() {
            const seatArray = Array.from(selectedSeats).sort((a, b) => a - b);
            const seatCount = seatArray.length;

            // Update selected seats display
            const seatDisplay = document.getElementById('selected-seats');
            seatDisplay.textContent = seatCount > 0 ? `Kursi: ${seatArray.join(', ')}` : 'Belum ada kursi dipilih';

            // Update passenger forms
            const passengerForms = document.getElementById('passenger-forms');
            passengerForms.innerHTML = '';

            seatArray.forEach((seat, index) => {
                const form = `
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Penumpang Kursi ${seat}</label>
                        <input type="text" name="nama_penumpang[]" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500" placeholder="Nama lengkap" required>
                        <input type="hidden" name="nomor_kursi[]" value="${seat}">
                    </div>
                `;
                passengerForms.innerHTML += form;
            });

            // Update price calculation
            document.getElementById('passenger-count').textContent = seatCount;
            document.getElementById('total-price').textContent =
                `Rp ${(seatCount * pricePerTicket).toLocaleString('id-ID')}`;

            // Enable/disable submit button
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = seatCount === 0;
        }
    </script>
</body>

</html>
