<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Promo extends Model
{
    protected $fillable = [
        'kode_promo',
        'nama_promo',
        'tipe_diskon',
        'nilai_diskon',
        'min_transaksi',
        'kuota',
        'mulai_berlaku',
        'berakhir_pada',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'nilai_diskon' => 'decimal:2',
            'min_transaksi' => 'decimal:2',
            'mulai_berlaku' => 'date',
            'berakhir_pada' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}