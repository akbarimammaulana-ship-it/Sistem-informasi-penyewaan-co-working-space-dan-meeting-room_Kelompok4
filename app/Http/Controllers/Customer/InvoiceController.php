<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function download(Booking $booking)
    {
        $booking = Booking::where('user_id', auth()->id())
            ->findOrFail($booking->id);

        $payment = Payment::where('booking_id', $booking->id)
            ->where('status', 'berhasil')
            ->latest()
            ->firstOrFail();

        $booking->load('details.ruangan');

        $customer = User::findOrFail($booking->user_id);

        $nomorInvoice = 'INV-' . $booking->kode_booking;

        $pdf = Pdf::loadView('customer.booking.invoice', [
            'booking' => $booking,
            'payment' => $payment,
            'customer' => $customer,
            'nomorInvoice' => $nomorInvoice,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('Invoice-' . $booking->kode_booking . '.pdf');
    }
}
