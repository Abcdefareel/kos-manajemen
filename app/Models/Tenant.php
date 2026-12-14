<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    protected $fillable = [
        'kos_id',
        'name',
        'phone',
        'id_number',
        'id_photo_path',
        'sumber_foto',
        'entry_date',
        'exit_date',
    ];

    protected function casts(): array
    {
        return [
            'entry_date' => 'date',
            'exit_date' => 'date',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function kos(): BelongsTo
    {
        return $this->belongsTo(Kos::class);
    }
}
