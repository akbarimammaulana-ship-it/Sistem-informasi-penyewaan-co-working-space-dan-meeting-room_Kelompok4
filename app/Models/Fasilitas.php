<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';

    protected $fillable = [
        'nama',
        'deskripsi',
        'icon',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function ruangans(): BelongsToMany
    {
        return $this->belongsToMany(
            Ruangan::class,
            'fasilitas_ruangan',
            'fasilitas_id',
            'ruangan_id'
        )->withTimestamps();
    }
}