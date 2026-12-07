<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KodeKlasifikasi extends Model
{
    protected $fillable = [
        'kode',
        'kode_pokok',
        'pokok_masalah',
        'kode_sub',
        'sub_masalah',
        'kode_sub_sub',
        'sub_sub_masalah',
        'deskripsi',
    ];

    public function surats(): HasMany
    {
        return $this->hasMany(Surat::class);
    }

    /**
     * Normalisasi kode sub-sub masalah (mis. sub "01" + sub-sub "01" => "01.01";
     * jika user sudah mengetik "01.01" tetap menjadi "01.01").
     */
    public static function normalizeSubSubKode(?string $kodeSub, ?string $kodeSubSub): ?string
    {
        $sub = trim((string) $kodeSub, " .\t\n\r");
        $subSub = trim((string) $kodeSubSub, " .\t\n\r");

        if ($subSub === '') {
            return null;
        }

        if ($sub !== '' && !str_contains($subSub, '.')) {
            return "{$sub}.{$subSub}";
        }

        return $subSub;
    }

    /**
     * Rangkai kode klasifikasi lengkap dari 3 tingkat:
     * Pokok Masalah (KP) + Sub Masalah (01) + Sub-sub Masalah (01.01) => KP.01.01
     */
    public static function composeFullKode(string $kodePokok, ?string $kodeSub = null, ?string $kodeSubSub = null): string
    {
        $pokok = strtoupper(trim($kodePokok, " .\t\n\r"));
        $sub = trim((string) $kodeSub, " .\t\n\r");
        $normalizedSubSub = static::normalizeSubSubKode($sub, $kodeSubSub);

        if ($normalizedSubSub !== null) {
            return "{$pokok}.{$normalizedSubSub}";
        }

        if ($sub !== '') {
            return "{$pokok}.{$sub}";
        }

        return $pokok;
    }
}
