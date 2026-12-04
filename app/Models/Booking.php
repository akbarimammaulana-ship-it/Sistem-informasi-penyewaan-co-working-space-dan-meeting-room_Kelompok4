<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Booking extends Model
{
    protected $fillable = [
        'kode_booking',
        'user_id',
        'promo_id',
        'tanggal_booking',
        'total_harga',
        'diskon',
        'status',
        'tipe_booking',
        'nama_tamu_walkin',
        'rating',
        'ulasan',
        'alasan_batal',
        'catatan',
        'qr_token',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_booking' => 'date',
            'total_harga' => 'decimal:2',
            'diskon' => 'decimal:2',
            'checked_in_at' => 'datetime',
            'checked_out_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Booking $booking) {
            if (empty($booking->qr_token)) {
                $booking->qr_token = Str::random(64);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function promo(): BelongsTo
    {
        return $this->belongsTo(Promo::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(BookingDetail::class);
    }

    public function bookingBarangs(): HasMany
    {
        return $this->hasMany(BookingBarang::class);
    }

    public function dendas(): HasMany
    {
        return $this->hasMany(Denda::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}