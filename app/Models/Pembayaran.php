<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'pendaftaran_id',
        'metode_pembayaran',
        'jumlah_bayar',
        'bukti_bayar',
        'status_bayar',
        'tanggal_bayar',
        'catatan_admin',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_bayar' => 'integer',
            'tanggal_bayar' => 'datetime',
        ];
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }
}
