<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        return $user->hasAnyRole(['admin', 'petugas']) || $booking->user_id === $user->id;
    }

    public function update(User $user, Booking $booking): bool
    {
        return $booking->user_id === $user->id
            && in_array($booking->status, ['menunggu_pembayaran', 'menunggu_verifikasi', 'dikonfirmasi'])
            && is_null($booking->checked_in_at);
    }

    public function cancel(User $user, Booking $booking): bool
    {
        return $booking->user_id === $user->id
            && in_array($booking->status, ['menunggu_pembayaran', 'menunggu_verifikasi', 'dikonfirmasi'])
            && is_null($booking->checked_in_at);
    }

    public function review(User $user, Booking $booking): bool
    {
        return $booking->user_id === $user->id
            && ($booking->status === 'selesai' || ! is_null($booking->checked_out_at))
            && is_null($booking->rating);
    }
}