<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

class AppSetting extends Model
{
    public const KEY_NOMOR_SURAT_FORMAT = 'format_nomor_surat';
    public const DEFAULT_NOMOR_SURAT_FORMAT = '{kode}/C.X.16/{no}/{tahun}';

    protected $fillable = [
        'key',
        'value',
        'updated_by',
    ];

    protected static array $memoryCache = [];

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function clearMemoryCache(): void
    {
        static::$memoryCache = [];
    }

    public static function getValue(string $key, ?string $default = null): ?string
    {
        if (array_key_exists($key, static::$memoryCache)) {
            return static::$memoryCache[$key] ?? $default;
        }

        if (!Schema::hasTable('app_settings')) {
            return $default;
        }

        $value = static::where('key', $key)->value('value');
        static::$memoryCache[$key] = $value;

        return ($value !== null && $value !== '') ? $value : $default;
    }

    public static function setValue(string $key, ?string $value, ?int $userId = null): self
    {
        $setting = static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'updated_by' => $userId,
            ]
        );

        static::$memoryCache[$key] = $value;

        return $setting;
    }

    public static function getNomorSuratFormat(): string
    {
        return static::getValue(self::KEY_NOMOR_SURAT_FORMAT, self::DEFAULT_NOMOR_SURAT_FORMAT)
            ?: self::DEFAULT_NOMOR_SURAT_FORMAT;
    }

    public static function formatNomorSurat(
        string $kode,
        int|string $no,
        Carbon|string|int|null $tanggal = null,
        ?string $template = null
    ): string {
        $template = $template ?: static::getNomorSuratFormat();

        if ($tanggal instanceof Carbon) {
            $date = $tanggal;
        } elseif (is_int($tanggal)) {
            $date = Carbon::create($tanggal, now()->month, 1);
        } elseif (is_string($tanggal) && $tanggal !== '') {
            $date = Carbon::parse($tanggal);
        } else {
            $date = now();
        }

        $romanMonths = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
            5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
            9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ];

        $noStr = (string) $no;
        $no3Str = ctype_digit($noStr) ? str_pad($noStr, 3, '0', STR_PAD_LEFT) : $noStr;

        $replacements = [
            '{kode}' => $kode !== '' ? $kode : '-',
            '{no}' => $noStr,
            '{no3}' => $no3Str,
            '{tahun}' => (string) $date->year,
            '{bulan}' => str_pad((string) $date->month, 2, '0', STR_PAD_LEFT),
            '{bulan_romawi}' => $romanMonths[$date->month] ?? 'I',
        ];

        return strtr($template, $replacements);
    }
}
