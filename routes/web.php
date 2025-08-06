<?php
// routes/web.php
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\Admin\ArmadaController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\PemesananController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\PembatalanController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\User\BookingController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'owner') {
        return redirect()->route('owner.dashboard');
    } elseif ($user->role === 'user') {
        return redirect()->route('user.dashboard');
    }

    Auth::logout(); // fallback kalau gak punya role yang valid
    return redirect()->route('login')->withErrors(['message' => 'Role tidak dikenali.']);
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Armada Management
    Route::resource('armada', ArmadaController::class);

    // Jadwal Management
    Route::resource('jadwal', JadwalController::class);

    Route::resource('pemesanan', PemesananController::class);

    // Tambahan route khusus untuk aksi admin pada pemesanan
    Route::patch('pemesanan/{pemesanan}/konfirmasi', [PemesananController::class, 'konfirmasi'])->name('pemesanan.konfirmasi');
    Route::patch('pemesanan/{pemesanan}/batalkan', [PemesananController::class, 'batalkan'])->name('pemesanan.batalkan');
    Route::patch('pemesanan/{pemesanan}/reschedule', [PemesananController::class, 'reschedule'])->name('pemesanan.reschedule');

    // Pembayaran Management
    Route::get('pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('pembayaran/{pembayaran}', [PembayaranController::class, 'show'])->name('pembayaran.show');
    Route::patch('pembayaran/{pembayaran}/konfirmasi', [PembayaranController::class, 'konfirmasi'])->name('pembayaran.konfirmasi');
    Route::patch('pembayaran/{pembayaran}/tolak', [PembayaranController::class, 'tolak'])->name('pembayaran.tolak');

    // Pembatalan Management
    Route::get('pembatalan', [PembatalanController::class, 'index'])->name('pembatalan.index');
    Route::get('pembatalan/{pembatalan}', [PembatalanController::class, 'show'])->name('pembatalan.show');
    Route::patch('pembatalan/{pembatalan}/approve', [PembatalanController::class, 'approve'])->name('pembatalan.approve');
    Route::patch('pembatalan/{pembatalan}/reject', [PembatalanController::class, 'reject'])->name('pembatalan.reject');

    // Laporan
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
});

// Owner Routes
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');

    // View Only Access
    Route::get('armada', [ArmadaController::class, 'index'])->name('armada.index');
    Route::get('jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
    Route::get('pemesanan', [PemesananController::class, 'index'])->name('pemesanan.index');
    Route::get('pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
});

// User Routes
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    // Booking Routes
    Route::get('/booking/search', [BookingController::class, 'search'])->name('booking.search');
    Route::get('/booking/select-seat/{jadwal}', [BookingController::class, 'selectSeat'])->name('booking.select-seat');
    Route::post('/booking/store/{jadwal}', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/payment/{pemesanan}', [BookingController::class, 'payment'])->name('booking.payment');
    Route::post('/booking/upload-payment/{pemesanan}', [BookingController::class, 'uploadPayment'])->name('booking.upload-payment');
    Route::get('/booking/success/{pemesanan}', [BookingController::class, 'success'])->name('booking.success');
    Route::get('/booking/history', [BookingController::class, 'history'])->name('booking.history');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
