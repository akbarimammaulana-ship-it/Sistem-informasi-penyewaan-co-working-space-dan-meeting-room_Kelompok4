<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Denda extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'jenis',
        'jumlah',
        'keterangan',
        'status_bayar',
        'dicatat_oleh',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function pencatat()
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }
}