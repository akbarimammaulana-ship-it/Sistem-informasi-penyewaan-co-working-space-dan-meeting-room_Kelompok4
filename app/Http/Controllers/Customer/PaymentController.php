<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function create(Booking $booking)
    {
        $booking = Booking::where('user_id', auth()->id())
            ->findOrFail($booking->id);

        if (!in_array($booking->status, [
            'menunggu_pembayaran',
        ])) {
            abort(403, 'Booking ini tidak dapat dibayar.');
        }

        $payment = Payment::where('booking_id', $booking->id)
            ->latest()
            ->first();

        if ($payment && in_array($payment->status, ['berhasil', 'diproses'])) {
            abort(403, 'Pembayaran sudah diproses atau berhasil.');
        }

        return view('customer.payment.create', compact('booking', 'payment'));
    }

    public function store(Request $request, Booking $booking)
    {
        $booking = Booking::where('user_id', auth()->id())
            ->findOrFail($booking->id);

        $validated = $request->validate([
            'bukti_transfer' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],
        ], [
            'bukti_transfer.required' => 'Bukti transfer wajib diunggah.',
            'bukti_transfer.mimes' => 'Bukti harus berupa JPG, PNG, atau PDF.',
            'bukti_transfer.max' => 'Ukuran bukti maksimal 5 MB.',
        ]);

        $path = $request->file('bukti_transfer')
            ->store('bukti-pembayaran', 'public');

        try {
            DB::transaction(function () use ($booking, $path) {
                $bookingTerkunci = Booking::whereKey($booking->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($bookingTerkunci->status !== 'menunggu_pembayaran') {
                    throw ValidationException::withMessages([
                        'bukti_transfer' => 'Status booking tidak memungkinkan pembayaran.',
                    ]);
                }

                $payment = Payment::where('booking_id', $bookingTerkunci->id)
                    ->latest()
                    ->first();

                if ($payment && in_array($payment->status, ['berhasil', 'diproses'])) {
                    throw ValidationException::withMessages([
                        'bukti_transfer' => 'Pembayaran sudah dikirim atau berhasil.',
                    ]);
                }

                if (!$payment) {
                    $payment = new Payment();
                    $payment->kode_pembayaran = 'PAY-' .
                        now()->format('YmdHis') . '-' .
                        Str::upper(Str::random(5));
                }

                $payment->forceFill([
                    'booking_id' => $bookingTerkunci->id,
                    'metode' => 'transfer_manual',
                    'jumlah' => $bookingTerkunci->total_harga,
                    'status' => 'diproses',
                    'bukti_transfer' => $path,
                    'catatan' => null,
                ])->save();

                
                $bookingTerkunci->forceFill([
                    'status' => 'menunggu_verifikasi',
                    ])->save();
            });
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($path);
            throw $e;
        }

        return redirect()
            ->route('customer.booking.show', $booking->id)
            ->with('success', 'Bukti pembayaran berhasil dikirim dan menunggu verifikasi.');
    }
}
