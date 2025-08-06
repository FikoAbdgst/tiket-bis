{{-- resources/views/layouts/admin.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - ForTravel Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-800 shadow-lg">
            <div class="flex items-center justify-center h-16 bg-gray-900">
                <span class="text-white text-xl font-bold">ForTravel Admin</span>
            </div>

            <nav class="mt-5">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center mt-4 py-2 px-6 text-gray-300 hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-tachometer-alt mr-3"></i>
                    Dashboard
                </a>

                <a href="{{ route('admin.armada.index') }}"
                    class="flex items-center mt-4 py-2 px-6 text-gray-300 hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.armada.*') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-bus mr-3"></i>
                    Manajemen Armada
                </a>

                <a href="{{ route('admin.jadwal.index') }}"
                    class="flex items-center mt-4 py-2 px-6 text-gray-300 hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.jadwal.*') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-calendar-alt mr-3"></i>
                    Manajemen Jadwal
                </a>

                <a href="{{ route('admin.pemesanan.index') }}"
                    class="flex items-center mt-4 py-2 px-6 text-gray-300 hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.pemesanan.*') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-ticket-alt mr-3"></i>
                    Kelola Pemesanan
                </a>

                <a href="{{ route('admin.pembayaran.index') }}"
                    class="flex items-center mt-4 py-2 px-6 text-gray-300 hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.pembayaran.*') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-credit-card mr-3"></i>
                    Verifikasi Pembayaran
                    @if (App\Models\Pembayaran::where('status', 'pending')->count() > 0)
                        <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1">
                            {{ App\Models\Pembayaran::where('status', 'pending')->count() }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('admin.pembatalan.index') }}"
                    class="flex items-center mt-4 py-2 px-6 text-gray-300 hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.pembatalan.*') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-times-circle mr-3"></i>
                    Kelola Pembatalan
                    @if (App\Models\Pembatalan::where('status', 'pending')->count() > 0)
                        <span class="ml-auto bg-yellow-500 text-white text-xs rounded-full px-2 py-1">
                            {{ App\Models\Pembatalan::where('status', 'pending')->count() }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('admin.laporan.index') }}"
                    class="flex items-center mt-4 py-2 px-6 text-gray-300 hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.laporan.*') ? 'bg-gray-700 text-white' : '' }}">
                    <i class="fas fa-chart-bar mr-3"></i>
                    Laporan Penjualan
                </a>

                <div class="border-t border-gray-700 mt-5 pt-5">
                    <a href="{{ route('profile.edit') }}"
                        class="flex items-center mt-4 py-2 px-6 text-gray-300 hover:bg-gray-700 hover:text-white">
                        <i class="fas fa-user mr-3"></i>
                        Profile
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="mt-4">
                        @csrf
                        <button type="submit"
                            class="flex items-center w-full py-2 px-6 text-gray-300 hover:bg-gray-700 hover:text-white">
                            <i class="fas fa-sign-out-alt mr-3"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Navigation -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center">
                        <h1 class="text-2xl font-semibold text-gray-900">@yield('title')</h1>
                        <div class="flex items-center space-x-4">
                            <span class="text-sm text-gray-500">Welcome, {{ Auth::user()->name }}</span>
                            <img class="h-8 w-8 rounded-full"
                                src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}" alt="Avatar">
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>

</html>
