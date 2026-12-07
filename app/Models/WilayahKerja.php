<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WilayahKerja extends Model
{
    protected $fillable = ['nama', 'kode'];

    public function surats(): HasMany
    {
        return $this->hasMany(Surat::class);
    }

    public function pegawais(): HasMany
    {
        return $this->hasMany(Pegawai::class);
    }
}
