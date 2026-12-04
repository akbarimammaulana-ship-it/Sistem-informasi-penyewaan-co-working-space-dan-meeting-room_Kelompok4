<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentVerificationController extends Controller
{
    public function index()
    {
        $payments = Payment::with('booking')
            ->where('status', 'diproses')
            ->latest()
            ->paginate(10);

        return view('admin.payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        $payment->load('booking');

        return view('admin.payments.show', compact('payment'));
    }

    public function approve(Payment $payment)
    {
        DB::transaction(function () use ($payment) {
            $paymentTerkunci = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($paymentTerkunci->status !== 'diproses') {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran ini sudah diproses sebelumnya.',
                ]);
            }

            $booking = Booking::whereKey($paymentTerkunci->booking_id)
                ->lockForUpdate()
                ->firstOrFail();

            $paymentTerkunci->forceFill([
                'status' => 'berhasil',
                'dibayar_pada' => now(),
                'catatan' => null,
            ])->save();

            $booking->forceFill([
                'status' => 'dikonfirmasi',
            ])->save();
        });

        return redirect()
            ->route('petugas.payments.index')
            ->with('success', 'Pembayaran berhasil disetujui.');
    }

    public function reject(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'catatan' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'catatan.required' => 'Alasan penolakan wajib diisi.',
            'catatan.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        DB::transaction(function () use ($payment, $validated) {
            $paymentTerkunci = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($paymentTerkunci->status !== 'diproses') {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran ini sudah diproses sebelumnya.',
                ]);
            }

            $booking = Booking::whereKey($paymentTerkunci->booking_id)
                ->lockForUpdate()
                ->firstOrFail();

            $paymentTerkunci->forceFill([
                'status' => 'ditolak',
                'catatan' => $validated['catatan'],
            ])->save();

            $booking->forceFill([
                'status' => 'menunggu_pembayaran',
            ])->save();
        });

        return redirect()
            ->route('petugas.payments.index')
            ->with('success', 'Pembayaran berhasil ditolak.');
    }
}