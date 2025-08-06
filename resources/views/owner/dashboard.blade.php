@extends('layouts.owner')

@section('title', 'Dashboard Owner')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <!-- Revenue Card -->
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 overflow-hidden shadow-lg rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1">
                            </path>
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-purple-100 truncate">Revenue Bulan Ini</dt>
                            <dd class="text-2xl font-bold text-white">Rp
                                {{ number_format($stats['revenue_bulan_ini'], 0, ',', '.') }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Armada -->
        <div class="bg-white overflow-hidden shadow-lg rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-indigo-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4M5 21h14a2 2 0 002-2v-9a2 2 0 00-2-2H5a2 2 0 00-2 2v9a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Armada</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $stats['total_armada'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white overflow-hidden shadow-lg rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Revenue</dt>
                            <dd class="text-lg font-medium text-gray-900">Rp
                                {{ number_format($stats['revenue_total'], 0, ',', '.') }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue Chart -->
    <div class="bg-white shadow-lg rounded-lg p-6 mb-8">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Revenue 6 Bulan Terakhir</h3>
        <div class="h-64 flex items-end justify-between space-x-2">
            @foreach ($monthly_revenue as $data)
                <div class="flex flex-col items-center flex-1">
                    <div class="w-full bg-purple-200 rounded-t flex flex-col justify-end" style="height: 200px;">
                        @php
                            $maxRevenue = collect($monthly_revenue)->max('revenue');
                            $height = $maxRevenue > 0 ? ($data['revenue'] / $maxRevenue) * 180 : 0;
                        @endphp
                        <div class="bg-purple-500 rounded-t transition-all duration-500"
                            style="height: {{ $height }}px;"></div>
                    </div>
                    <div class="mt-2 text-xs text-center">
                        <div class="text-gray-600">{{ $data['month'] }}</div>
                        <div class="font-semibold">{{ number_format($data['revenue'] / 1000, 0) }}K</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white shadow-lg rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Statistik Pemesanan</h3>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">Total Pemesanan:</span>
                    <span class="font-semibold">{{ $stats['total_pemesanan'] }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Pemesanan Bulan Ini:</span>
                    <span class="font-semibold">{{ $stats['pemesanan_bulan_ini'] }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white shadow-lg rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Aksi Cepat</h3>
            <div class="space-y-3">
                <a href="{{ route('owner.laporan.index') }}"
                    class="block w-full bg-purple-600 text-white text-center py-2 px-4 rounded-lg hover:bg-purple-700 transition-colors">
                    Lihat Laporan Detail
                </a>
                <a href="{{ route('owner.laporan.export') }}"
                    class="block w-full bg-gray-600 text-white text-center py-2 px-4 rounded-lg hover:bg-gray-700 transition-colors">
                    Export Laporan
                </a>
            </div>
        </div>
    </div>
@endsection
