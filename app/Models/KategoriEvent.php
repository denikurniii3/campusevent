<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriEvent extends Model
{
    protected $table = 'kategori_event';

    protected $fillable = [
        'nama_kategori',
        'slug',
        'deskripsi',
    ];

    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'kategori_id');
    }
}
