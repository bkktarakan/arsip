<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Surat extends Model
{
    protected $fillable = [
        'no_berkas',
        'nomor_surat',
        'tanggal_surat',
        'wilayah_kerja_id',
        'pegawai_id',
        'kode_klasifikasi_id',
        'indeks_berkas',
        'isi_ringkas',
        'tanggal_surat_diterima',
        'tingkat_perkembangan',
        'jumlah_hal',
        'no_filing_cabinet',
        'no_laci',
        'no_folder',
        'sifat_surat',
        'jenis_surat',
        'keterangan',
        'file_path',
        'file_original_name',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
        'tanggal_surat_diterima' => 'date',
    ];

    public function wilayahKerja(): BelongsTo
    {
        return $this->belongsTo(WilayahKerja::class);
    }

    public function kodeKlasifikasi(): BelongsTo
    {
        return $this->belongsTo(KodeKlasifikasi::class);
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Format otomatis nomor surat: kode klasifikasi/C.X.16/nomor surat/tahun berjalan.
     * Memakai kolom nomor_surat yang tersimpan permanen bila ada agar riwayat tetap terjaga.
     */
    public function getNomorSuratAttribute(?string $value = null): string
    {
        if (!empty($value)) {
            return $value;
        }

        return $this->buildFormattedNomorSurat();
    }

    public function buildFormattedNomorSurat(): string
    {
        $kode = $this->kodeKlasifikasi?->kode ?? '-';
        $nomor = $this->no_berkas ?? 0;

        return AppSetting::formatNomorSurat($kode, $nomor, $this->tanggal_surat ?? now());
    }

    /**
     * Cari berdasarkan no_berkas, nomor_surat tersimpan, kode klasifikasi, maupun format nomor surat lengkap
     * (contoh: "KU.02.01/C.X.16/11/2026").
     */
    public function scopeWhereNomorSuratLike(Builder $query, string $term): Builder
    {
        $term = trim($term);
        $normalized = ltrim($term, '#');

        return $query->where(function (Builder $q) use ($term, $normalized) {
            $q->where('no_berkas', 'like', "%{$normalized}%")
              ->orWhere('nomor_surat', 'like', "%{$term}%")
              ->orWhereHas('kodeKlasifikasi', function (Builder $kq) use ($term) {
                  $kq->where('kode', 'like', "%{$term}%");
              });

            if (str_contains($term, '/')) {
                $parts = array_values(array_filter(
                    array_map('trim', explode('/', $term)),
                    fn (string $part) => $part !== ''
                ));

                $meaningfulParts = array_values(array_filter(
                    $parts,
                    fn (string $part) => strcasecmp($part, 'C.X.16') !== 0 && stripos('C.X.16', $part) === false
                ));

                if (!empty($meaningfulParts)) {
                    $q->orWhere(function (Builder $fullQ) use ($meaningfulParts) {
                        foreach ($meaningfulParts as $part) {
                            $cleanPart = ltrim($part, '#');
                            if (ctype_digit($cleanPart)) {
                                if (strlen($cleanPart) === 4) {
                                    $fullQ->where(function (Builder $numOrYear) use ($cleanPart) {
                                        $numOrYear->whereYear('tanggal_surat', (int) $cleanPart)
                                                  ->orWhere('no_berkas', (int) $cleanPart);
                                    });
                                } else {
                                    $fullQ->where('no_berkas', (int) $cleanPart);
                                }
                            } else {
                                $fullQ->whereHas('kodeKlasifikasi', function (Builder $kq) use ($cleanPart) {
                                    $kq->where('kode', 'like', "%{$cleanPart}%");
                                });
                            }
                        }
                    });
                }
            }
        });
    }

    /**
     * Batasi query surat berdasarkan user yang login.
     * Admin dan Petugas Arsip melihat semua surat; role lain hanya melihat surat miliknya.
     */
    public function scopeVisibleTo(Builder $query, ?User $user): Builder
    {
        if ($user && $user->canViewAllSurats()) {
            return $query;
        }

        if (!$user || $user->pegawai_id === null) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where('pegawai_id', $user->pegawai_id);
    }
}
