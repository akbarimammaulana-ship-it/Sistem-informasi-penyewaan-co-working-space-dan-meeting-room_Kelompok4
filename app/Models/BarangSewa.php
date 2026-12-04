<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BarangSewa extends Model
{
    protected $fillable = [
        'nama',
        'deskripsi',
        'harga_sewa',
        'stok',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'harga_sewa' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function bookingBarangs(): HasMany
    {
        return $this->hasMany(BookingBarang::class);
    }
}