<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KodeKlasifikasi extends Model
{
    protected $fillable = ['kode', 'deskripsi'];

    public function surats(): HasMany
    {
        return $this->hasMany(Surat::class);
    }
}
