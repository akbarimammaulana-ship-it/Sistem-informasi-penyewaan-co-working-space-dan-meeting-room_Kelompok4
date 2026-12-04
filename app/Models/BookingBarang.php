<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingBarang extends Model
{
    protected $fillable = [
        'booking_id',
        'barang_sewa_id',
        'qty',
        'harga_satuan',
        'subtotal',
        'kondisi_keluar',
        'kondisi_kembali',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'harga_satuan' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function barangSewa(): BelongsTo
    {
        return $this->belongsTo(BarangSewa::class);
    }
}