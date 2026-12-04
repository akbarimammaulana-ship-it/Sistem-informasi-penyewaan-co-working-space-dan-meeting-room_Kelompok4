<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ruangan extends Model
{
    protected $table = 'ruangans';

    protected $fillable = [
        'kategori_id',
        'nama',
        'slug',
        'deskripsi',
        'kapasitas',
        'harga_per_jam',
        'harga_per_hari',
        'lokasi',
        'foto',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'kapasitas' => 'integer',
            'harga_per_jam' => 'decimal:2',
            'harga_per_hari' => 'decimal:2',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function fasilitas(): BelongsToMany
    {
        return $this->belongsToMany(
            Fasilitas::class,
            'fasilitas_ruangan',
            'ruangan_id',
            'fasilitas_id'
        )->withTimestamps();
    }

    public function roomBlocks(): HasMany
    {
        return $this->hasMany(RoomBlock::class, 'ruangan_id');
    }

    public function bookingDetails(): HasMany
    {
        return $this->hasMany(BookingDetail::class, 'ruangan_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'ruangan_id');
    }
}