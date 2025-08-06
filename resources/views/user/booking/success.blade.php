<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-4">Konfirmasi Pembayaran</h1>
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex items-center">
                    <span class="text-yellow-600 mr-2">⚠️</span>
                    <div>
                        <p class="text-sm text-yellow-800 font-medium">Selesaikan pembayaran dalam 30 menit</p>
                        <p class="text-xs text-yellow-700">Kursi akan otomatis dibatalkan jika tidak ada konfirmasi</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Detail Pemesanan -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Detail Pemesanan</h3>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Kode Booking:</span>
                        <span class="font-semibold text-blue-600">{{ $pemesanan->kode_booking }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Rute:</span>
                        <span class="font-semibold">{{ $pemesanan->kota_asal }} → {{ $pemesanan->kota_tujuan }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Bus:</span>
                        <span class="font-semibold">{{ $pemesanan->armada->nama_bus }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tanggal:</span>
                        <span class="font-semibold">{{ $pemesanan->tanggal_keberangkatan->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Jam:</span>
                        <span class="font-semibold">{{ $pemesanan->jam_keberangkatan->format('H:i') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Kursi:</span>
                        <span class="font-semibold">{{ implode(', ', $pemesanan->nomor_kursi) }}</span>
                    </div>
                </div>

                <hr class="my-4">

                <div class="space-y-2">
                    <h4 class="font-semibold">Penumpang:</h4>
                    @foreach ($pemesanan->nama_penumpang as $index => $nama)
                        <div class="text-sm flex justify-between">
                            <span>{{ $index + 1 }}. {{ $nama }}</span>
                            <span class="text-gray-600">Kursi {{ $pemesanan->nomor_kursi[$index] }}</span>
                        </div>
                    @endforeach
                </div>

                <hr class="my-4">

                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span>Harga per tiket:</span>
                        <span>Rp
                            {{ number_format($pemesanan->total_harga / $pemesanan->jumlah_penumpang, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Jumlah penumpang:</span>
                        <span>{{ $pemesanan->jumlah_penumpang }} orang</span>
                    </div>
                    <div class="flex justify-between font-semibold text-lg border-t pt-2">
                        <span>Total Pembayaran:</span>
                        <span class="text-blue-600">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Form Pembayaran -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Informasi Pembayaran</h3>

                <!-- Rekening Tujuan -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <h4 class="font-semibold text-blue-800 mb-3">Transfer ke Rekening:</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center bg-white p-3 rounded">
                            <div>
                                <p class="font-semibold">BCA - 1234567890</p>
                                <p class="text-sm text-gray-600">PT. Bus Travel</p>
                            </div>
                            <button onclick="copyText('1234567890')"
                                class="text-blue-600 text-sm hover:underline">Copy</button>
                        </div>
                        <div class="flex justify-between items-center bg-white p-3 rounded">
                            <div>
                                <p class="font-semibold">Mandiri - 0987654321</p>
                                <p class="text-sm text-gray-600">PT. Bus Travel</p>
                            </div>
                            <button onclick="copyText('0987654321')"
                                class="text-blue-600 text-sm hover:underline">Copy</button>
                        </div>
                    </div>
                </div>

                <!-- Form Upload Bukti -->
                <form method="POST" action="{{ route('user.booking.upload-payment', $pemesanan) }}"
                    enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran</label>
                        <select name="metode_pembayaran"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500"
                            required>
                            <option value="">Pilih Bank</option>
                            <option value="BCA">Transfer BCA</option>
                            <option value="Mandiri">Transfer Mandiri</option>
                            <option value="BRI">Transfer BRI</option>
                            <option value="BNI">Transfer BNI</option>
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Upload Bukti Pembayaran</label>
                        <div
                            class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-400 transition-colors">
                            <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" accept="image/*"
                                class="hidden" required onchange="previewImage(this)">
                            <label for="bukti_pembayaran" class="cursor-pointer">
                                <div id="upload-area">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none"
                                        viewBox="0 0 48 48">
                                        <path
                                            d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <p class="mt-2 text-sm text-gray-600">
                                        <span class="font-medium text-blue-600">Klik untuk upload</span> atau drag &
                                        drop
                                    </p>
                                    <p class="text-xs text-gray-500">PNG, JPG maksimal 2MB</p>
                                </div>
                                <div id="preview-area" class="hidden">
                                    <img id="preview-image" class="mx-auto max-h-32 rounded">
                                    <p class="mt-2 text-sm text-green-600">Gambar berhasil dipilih</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="mb-6">
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h5 class="font-semibold text-yellow-800 mb-2">Petunjuk Pembayaran:</h5>
                            <ul class="text-sm text-yellow-700 space-y-1 list-disc list-inside">
                                <li>Transfer sesuai nominal yang tertera</li>
                                <li>Upload bukti transfer yang jelas</li>
                                <li>Tunggu konfirmasi dari admin (maks 24 jam)</li>
                                <li>Tiket akan aktif setelah pembayaran dikonfirmasi</li>
                            </ul>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-green-600 text-white py-3 rounded-md hover:bg-green-700 transition-colors font-medium">
                        Konfirmasi Pembayaran
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function copyText(text) {
            navigator.clipboard.writeText(text).then(function() {
                alert('Nomor rekening berhasil disalin!');
            });
        }

        function previewImage(input) {
            const uploadArea = document.getElementById('upload-area');
            const previewArea = document.getElementById('preview-area');
            const previewImage = document.getElementById('preview-image');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    uploadArea.classList.add('hidden');
                    previewArea.classList.remove('hidden');
                };

                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>

</html>
