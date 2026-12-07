<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\Admin\OperatingHourController;
use App\Http\Controllers\Admin\RoomBlockController;
use App\Http\Controllers\Admin\PaymentVerificationController;
use App\Http\Controllers\Admin\BookingAttendanceController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\SystemSettingController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\RuanganController;

use App\Http\Controllers\Petugas\WalkInBookingController;
use App\Http\Controllers\Petugas\BarangHandoverController;
use App\Http\Controllers\Petugas\DendaController;
use App\Http\Controllers\Petugas\RuanganStatusController;

use App\Http\Controllers\Customer\RuanganController as CustomerRuanganController;
use App\Http\Controllers\Customer\BookingController;
use App\Http\Controllers\Customer\PaymentController;
use App\Http\Controllers\Customer\InvoiceController;

use App\Models\Ruangan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $ruangans = Ruangan::with('kategori')
        ->where('status', 'tersedia')
        ->latest()
        ->take(6)
        ->get();

    return view('welcome', compact('ruangans'));
})->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::get('/jam-operasional', [OperatingHourController::class, 'index'])
            ->name('operating-hours.index');

        Route::put('/jam-operasional', [OperatingHourController::class, 'update'])
            ->name('operating-hours.update');

        Route::resource('ruangan', RuanganController::class);

        Route::resource('kategori', \App\Http\Controllers\Admin\KategoriController::class)
            ->except(['show']);

        Route::resource('room-blocks', RoomBlockController::class)
            ->except(['show']);

        Route::resource('users', UserController::class)
            ->except(['show', 'destroy']);

        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
            ->name('users.toggle-status');

        Route::resource('promos', PromoController::class)
            ->except(['show']);

        Route::get('/settings', [SystemSettingController::class, 'index'])
            ->name('settings.index');

        Route::put('/settings', [SystemSettingController::class, 'update'])
            ->name('settings.update');

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/cetak-pdf', [LaporanController::class, 'cetakPdf'])
            ->name('laporan.cetak-pdf');

    });

Route::middleware(['auth', 'verified', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('petugas.dashboard');
        })->name('dashboard');

        Route::get('/pembayaran', [PaymentVerificationController::class, 'index'])
            ->name('payments.index');

        Route::get('/pembayaran/{payment}', [PaymentVerificationController::class, 'show'])
            ->name('payments.show');

        Route::patch('/pembayaran/{payment}/terima', [PaymentVerificationController::class, 'approve'])
            ->name('payments.approve');

        Route::patch('/pembayaran/{payment}/tolak', [PaymentVerificationController::class, 'reject'])
            ->name('payments.reject');

        Route::get('/check-in-out', [BookingAttendanceController::class, 'index'])
            ->name('attendance.index');

        Route::post('/check-in-out/manual', [BookingAttendanceController::class, 'processManual'])
            ->name('attendance.manual');

        Route::patch('/check-in-out/{booking}/check-in', [BookingAttendanceController::class, 'checkIn'])
            ->name('attendance.check-in');

        Route::patch('/check-in-out/{booking}/check-out', [BookingAttendanceController::class, 'checkOut'])
            ->name('attendance.check-out');

        Route::get('/walk-in/create', [WalkInBookingController::class, 'create'])
            ->name('walk-in.create');

        Route::post('/walk-in', [WalkInBookingController::class, 'store'])
            ->name('walk-in.store');

        Route::get('/barang-handover', [BarangHandoverController::class, 'index'])
            ->name('barang-handover.index');

        Route::patch('/barang-handover/{bookingBarang}', [BarangHandoverController::class, 'update'])
            ->name('barang-handover.update');

        Route::get('/denda', [DendaController::class, 'index'])
            ->name('denda.index');

        Route::post('/denda', [DendaController::class, 'store'])
            ->name('denda.store');

        Route::patch('/denda/{denda}/lunas', [DendaController::class, 'markPaid'])
            ->name('denda.mark-paid');

        Route::get('/status-ruangan', [RuanganStatusController::class, 'index'])
            ->name('ruangan-status.index');

        Route::patch('/status-ruangan/{ruangan}', [RuanganStatusController::class, 'update'])
            ->name('ruangan-status.update');

    });

Route::middleware(['auth', 'verified', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('customer.dashboard');
        })->name('dashboard');

        Route::get('/ruangan', [CustomerRuanganController::class, 'index'])
            ->name('ruangan.index');

        Route::get('/ruangan/{ruangan}', [CustomerRuanganController::class, 'show'])
            ->name('ruangan.show');

        Route::get('/ruangan/{ruangan}/booking', [BookingController::class, 'create'])
            ->name('booking.create');

        Route::post('/ruangan/{ruangan}/booking', [BookingController::class, 'store'])
            ->name('booking.store');

        Route::get('/booking', [BookingController::class, 'index'])
            ->name('booking.index');

        Route::get('/booking/{booking}', [BookingController::class, 'show'])
            ->name('booking.show');

        Route::patch('/booking/{booking}/reschedule', [BookingController::class, 'reschedule'])
            ->name('booking.reschedule');

        Route::patch('/booking/{booking}/cancel', [BookingController::class, 'cancel'])
            ->name('booking.cancel');

        Route::post('/booking/{booking}/review', [BookingController::class, 'review'])
            ->name('booking.review');

        Route::get('/booking/{booking}/pembayaran', [PaymentController::class, 'create'])
            ->name('payment.create');

        Route::post('/booking/{booking}/pembayaran', [PaymentController::class, 'store'])
            ->name('payment.store');

        Route::get('/booking/{booking}/invoice', [InvoiceController::class, 'download'])
            ->name('booking.invoice');

    });


Route::get('/check-in/qr/{token}', [BookingAttendanceController::class, 'customerQrCheckIn'])
    ->middleware(['auth'])
    ->name('customer.qr.check-in');

Route::get('/booking/qr/{token}', [BookingAttendanceController::class, 'showQr'])
    ->middleware(['auth'])
    ->name('attendance.qr.show');

Route::middleware(['auth', 'verified', 'role:petugas'])
    ->group(function () {

        Route::post('/booking/qr/{token}/check-in', [BookingAttendanceController::class, 'checkInByQr'])
            ->name('attendance.qr.check-in');

    });

require __DIR__.'/auth.php';