<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingAttendanceController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'details.ruangan'])
            ->whereIn('status', ['dikonfirmasi', 'sedang_digunakan', 'selesai'])
            ->latest()
            ->paginate(10);

        return view('admin.attendance.index', compact('bookings'));
    }

    /**
     * Dipanggil saat Customer scan QR Code dari layar Petugas.
     * Middleware 'auth' otomatis mengarahkan ke halaman Login terlebih dahulu,
     * lalu setelah Customer login akan kembali ke method ini.
     */
    public function customerQrCheckIn(string $token)
    {
        $booking = Booking::where('qr_token', $token)
            ->orWhere('kode_booking', $token)
            ->firstOrFail();

        $user = auth()->user();

        if (! $user->hasRole('customer')) {
            if ($user->hasRole('petugas')) {
                return redirect()
                    ->route('petugas.attendance.index')
                    ->with('error', 'QR Check-in ini khusus untuk akun Customer. Silakan minta Customer scan dengan akunnya atau gunakan Check-in Manual.');
            }

            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'QR Check-in hanya dapat digunakan oleh akun Customer.');
        }

        if ((int) $booking->user_id !== (int) $user->id) {
            return redirect()
                ->route('customer.booking.index')
                ->with('error', 'Akun ini tidak sesuai dengan akun yang digunakan untuk memesan ruangan tersebut.');
        }

        if ($booking->status !== 'dikonfirmasi') {
            return redirect()
                ->route('customer.booking.show', $booking->id)
                ->with('warning', 'Booking belum dikonfirmasi atau sudah selesai.');
        }

        if ($booking->checked_in_at !== null) {
            return redirect()
                ->route('customer.booking.show', $booking->id)
                ->with('info', "Anda sudah melakukan check-in pada {$booking->checked_in_at->format('d-m-Y H:i')}.");
        }

        DB::transaction(function () use ($booking) {
            $bookingTerkunci = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($bookingTerkunci->checked_in_at === null) {
                $bookingTerkunci->forceFill([
                    'checked_in_at' => now(),
                ])->save();
            }
        });

        return redirect()
            ->route('customer.booking.show', $booking->id)
            ->with('success', "Check-in berhasil! Selamat datang untuk booking {$booking->kode_booking}.");
    }

    public function processManual(Request $request)
    {
        $request->validate([
            'kode_booking' => 'required|string',
        ]);

        $input = trim($request->kode_booking);

        $booking = Booking::where('kode_booking', $input)
            ->orWhere('qr_token', $input)
            ->first();

        if (! $booking) {
            throw ValidationException::withMessages([
                'kode_booking' => "Kode booking '{$input}' tidak ditemukan.",
            ]);
        }

        if ($booking->status !== 'dikonfirmasi') {
            throw ValidationException::withMessages([
                'kode_booking' => 'Booking belum dikonfirmasi atau sudah selesai.',
            ]);
        }

        if ($booking->checked_in_at === null) {
            return $this->checkIn($booking);
        }

        if ($booking->checked_out_at === null) {
            return $this->checkOut($booking);
        }

        throw ValidationException::withMessages([
            'kode_booking' => "Booking {$booking->kode_booking} sudah menyelesaikan check-out.",
        ]);
    }

    public function checkIn(Booking $booking)
    {
        DB::transaction(function () use ($booking) {
            $bookingTerkunci = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($bookingTerkunci->status !== 'dikonfirmasi') {
                throw ValidationException::withMessages([
                    'booking' => 'Booking belum dikonfirmasi atau sudah selesai.',
                ]);
            }

            if ($bookingTerkunci->checked_in_at !== null) {
                throw ValidationException::withMessages([
                    'booking' => 'Customer sudah melakukan check-in.',
                ]);
            }

            $bookingTerkunci->forceFill([
                'checked_in_at' => now(),
            ])->save();
        });

        return redirect()
            ->back()
            ->with('success', 'Check-in berhasil dicatat.');
    }

    public function checkOut(Booking $booking)
    {
        DB::transaction(function () use ($booking) {
            $bookingTerkunci = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($bookingTerkunci->status !== 'dikonfirmasi') {
                throw ValidationException::withMessages([
                    'booking' => 'Booking tidak dapat melakukan check-out.',
                ]);
            }

            if ($bookingTerkunci->checked_in_at === null) {
                throw ValidationException::withMessages([
                    'booking' => 'Customer harus melakukan check-in terlebih dahulu.',
                ]);
            }

            if ($bookingTerkunci->checked_out_at !== null) {
                throw ValidationException::withMessages([
                    'booking' => 'Customer sudah melakukan check-out.',
                ]);
            }

            $bookingTerkunci->forceFill([
                'checked_out_at' => now(),
                'status' => 'selesai',
            ])->save();
        });

        return redirect()
            ->back()
            ->with('success', 'Check-out berhasil dicatat. Booking selesai.');
    }

    public function showQr(string $token)
    {
        $booking = Booking::with(['user', 'details.ruangan'])
            ->where('qr_token', $token)
            ->firstOrFail();

        if (auth()->user()->hasRole('customer')) {
            return $this->customerQrCheckIn($token);
        }

        if (!auth()->user()->hasRole('petugas')) {
            return redirect()
                ->route('dashboard')
                ->with('info', 'QR Code hanya dapat divalidasi oleh petugas.');
        }

        if ($booking->status !== 'dikonfirmasi') {
            abort(403, 'Booking belum dikonfirmasi.');
        }

        return view('admin.attendance.qr', compact('booking'));
    }

    public function checkInByQr(string $token)
    {
        $booking = Booking::where('qr_token', $token)
            ->firstOrFail();

        return $this->checkIn($booking);
    }
}