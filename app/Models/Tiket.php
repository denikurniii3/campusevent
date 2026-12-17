<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tiket extends Model
{
    protected $table = 'tiket';

    protected $fillable = [
        'event_id',
        'nama_tiket',
        'harga',
        'kuota_awal',
        'kuota_tersedia',
        'benefit',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'kuota_awal' => 'integer',
            'kuota_tersedia' => 'integer',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'tiket_id');
    }
}
