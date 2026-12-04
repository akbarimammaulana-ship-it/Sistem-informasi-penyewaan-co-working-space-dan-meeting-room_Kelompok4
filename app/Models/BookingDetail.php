<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingDetail extends Model
{
    protected $fillable = [
        'booking_id',
        'ruangan_id',
        'tanggal_sewa',
        'jam_mulai',
        'jam_selesai',
        'harga',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_sewa' => 'date',
            'harga' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class);
    }
}