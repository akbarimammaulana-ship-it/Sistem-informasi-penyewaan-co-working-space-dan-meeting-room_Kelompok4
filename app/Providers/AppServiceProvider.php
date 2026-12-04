<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use App\Models\Booking;
use App\Models\Denda;
use App\Models\Kategori;
use App\Models\Payment;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.navigation', function ($view): void {
            $sidebarUsers = collect();
            $sidebarExtraUsersCount = 0;

            try {
                $totalUsers = User::count();
                $sidebarUsers = User::latest()->take(4)->get(['id', 'name']);
                $sidebarExtraUsersCount = max(0, $totalUsers - $sidebarUsers->count());
            } catch (Throwable) {
                // Ignore when database tables are not yet migrated
            }

            $view->with([
                'sidebarUsers' => $sidebarUsers,
                'sidebarExtraUsersCount' => $sidebarExtraUsersCount,
            ]);
        });

        View::composer('admin.dashboard', function ($view): void {
            $stats = [
                'totalRuangan' => 0,
                'ruanganTersedia' => 0,
                'pendingPayments' => 0,
                'bookingHariIni' => 0,
                'totalUsers' => 0,
                'pendapatanBulanIni' => 0,
                'recentBookings' => collect(),
            ];

            try {
                $stats['totalRuangan'] = Ruangan::count();
                $stats['ruanganTersedia'] = Ruangan::where('status', 'tersedia')->count();
                $stats['pendingPayments'] = Payment::where('status', 'diproses')->count();
                $stats['bookingHariIni'] = Booking::whereDate('tanggal_booking', today())->count();
                $stats['totalUsers'] = User::count();
                $stats['pendapatanBulanIni'] = (float) Booking::whereBetween('tanggal_booking', [
                    now()->startOfMonth()->toDateString(),
                    now()->endOfMonth()->toDateString(),
                ])
                    ->whereIn('status', ['dikonfirmasi', 'selesai'])
                    ->sum(DB::raw('total_harga - COALESCE(diskon, 0)'));
                $stats['recentBookings'] = Booking::with(['user', 'details.ruangan'])
                    ->latest()
                    ->take(4)
                    ->get();
            } catch (Throwable) {
                // Ignore when database tables are not yet migrated
            }

            $view->with('stats', $stats);
        });

        View::composer('petugas.dashboard', function ($view): void {
            $stats = [
                'siapCheckIn' => 0,
                'sedangBerlangsung' => 0,
                'pendingPayments' => 0,
                'dendaBelumLunas' => 0,
                'ruanganTersedia' => 0,
                'totalRuangan' => 0,
                'activeBookings' => collect(),
            ];

            try {
                $stats['siapCheckIn'] = Booking::where('status', 'dikonfirmasi')
                    ->whereNull('checked_in_at')
                    ->count();
                $stats['sedangBerlangsung'] = Booking::where('status', 'dikonfirmasi')
                    ->whereNotNull('checked_in_at')
                    ->whereNull('checked_out_at')
                    ->count();
                $stats['pendingPayments'] = Payment::where('status', 'diproses')->count();
                $stats['dendaBelumLunas'] = Denda::where('status_bayar', 'belum_lunas')->count();
                $stats['totalRuangan'] = Ruangan::count();
                $stats['ruanganTersedia'] = Ruangan::where('status', 'tersedia')->count();
                $stats['activeBookings'] = Booking::with(['user', 'details.ruangan'])
                    ->whereIn('status', ['dikonfirmasi', 'menunggu_pembayaran'])
                    ->latest()
                    ->take(4)
                    ->get();
            } catch (Throwable) {
                // Ignore when database tables are not yet migrated
            }

            $view->with('stats', $stats);
        });

        View::composer('customer.dashboard', function ($view): void {
            $stats = [
                'totalBooking' => 0,
                'bookingAktif' => 0,
                'menungguBayar' => 0,
                'ruanganTersedia' => 0,
                'kategoris' => collect(),
                'featuredRooms' => collect(),
                'myBookings' => collect(),
            ];

            try {
                $userId = Auth::id();
                if ($userId) {
                    $stats['totalBooking'] = Booking::where('user_id', $userId)->count();
                    $stats['bookingAktif'] = Booking::where('user_id', $userId)
                        ->where('status', 'dikonfirmasi')
                        ->count();
                    $stats['menungguBayar'] = Booking::where('user_id', $userId)
                        ->where('status', 'menunggu_pembayaran')
                        ->count();
                    $stats['myBookings'] = Booking::with('details.ruangan')
                        ->where('user_id', $userId)
                        ->latest()
                        ->take(3)
                        ->get();
                }

                $stats['ruanganTersedia'] = Ruangan::where('status', 'tersedia')->count();
                $stats['kategoris'] = Kategori::where('is_active', true)->orderBy('nama')->get();
                $stats['featuredRooms'] = Ruangan::with('kategori')
                    ->where('status', 'tersedia')
                    ->latest()
                    ->take(4)
                    ->get();
            } catch (Throwable) {
                // Ignore when database tables are not yet migrated
            }

            $view->with('stats', $stats);
        });
    }
}
