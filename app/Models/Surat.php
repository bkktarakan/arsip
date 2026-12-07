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
     * Cari tanggal surat dengan berbagai format umum:
     * - ISO: "2026-11-24" atau "2026-11"
     * - DD/MM/YYYY atau DD-MM-YYYY: "24/11/2026", "1/1/2026"
     * - Bulan Indonesia: "01 November 2026", "1 Nov 2026", "November 2026", "November"
     * - Tahun 4 digit: "2026"
     */
    public function scopeWhereTanggalLike(Builder $query, string $term): Builder
    {
        $term = trim(preg_replace('/\s+/', ' ', $term));
        if ($term === '') {
            return $query;
        }

        $monthsMap = [
            'januari' => 1, 'jan' => 1,
            'februari' => 2, 'feb' => 2, 'pebruari' => 2,
            'maret' => 3, 'mar' => 3,
            'april' => 4, 'apr' => 4,
            'mei' => 5,
            'juni' => 6, 'jun' => 6,
            'juli' => 7, 'jul' => 7,
            'agustus' => 8, 'agu' => 8, 'agt' => 8,
            'september' => 9, 'sep' => 9,
            'oktober' => 10, 'okt' => 10,
            'november' => 11, 'nov' => 11,
            'desember' => 12, 'des' => 12,
        ];

        $lower = mb_strtolower($term);

        return $query->where(function (Builder $q) use ($term, $lower, $monthsMap) {
            $q->where('tanggal_surat', 'like', "%{$term}%");

            // 1. DD/MM/YYYY atau DD-MM-YYYY
            if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/', $term, $m)) {
                $day = (int) $m[1];
                $month = (int) $m[2];
                $year = (int) $m[3];
                if (checkdate($month, $day, $year)) {
                    $q->orWhereDate('tanggal_surat', sprintf('%04d-%02d-%02d', $year, $month, $day));
                }
                return;
            }

            // 2. DD/MM atau MM/YYYY
            if (preg_match('/^(\d{1,2})[\/\-](\d{4})$/', $term, $m)) {
                $month = (int) $m[1];
                $year = (int) $m[2];
                if ($month >= 1 && $month <= 12) {
                    $q->orWhere(function (Builder $mq) use ($month, $year) {
                        $mq->whereMonth('tanggal_surat', $month)->whereYear('tanggal_surat', $year);
                    });
                }
                return;
            }

            // 3. YYYY-MM-DD
            if (preg_match('/^(\d{4})[\/\-](\d{1,2})[\/\-](\d{1,2})$/', $term, $m)) {
                $year = (int) $m[1];
                $month = (int) $m[2];
                $day = (int) $m[3];
                if (checkdate($month, $day, $year)) {
                    $q->orWhereDate('tanggal_surat', sprintf('%04d-%02d-%02d', $year, $month, $day));
                }
                return;
            }

            // 4. Tahun 4 digit saja (1900-2099)
            if (preg_match('/^(19|20)\d{2}$/', $term)) {
                $q->orWhereYear('tanggal_surat', (int) $term);
                return;
            }

            // 5. "01 November 2026" atau "1 Nov 2026"
            if (preg_match('/^(\d{1,2})\s+([a-z]+)\s+(\d{4})$/', $lower, $m) && isset($monthsMap[$m[2]])) {
                $day = (int) $m[1];
                $month = $monthsMap[$m[2]];
                $year = (int) $m[3];
                if (checkdate($month, $day, $year)) {
                    $q->orWhereDate('tanggal_surat', sprintf('%04d-%02d-%02d', $year, $month, $day));
                }
                return;
            }

            // 6. "01 November" atau "1 Nov"
            if (preg_match('/^(\d{1,2})\s+([a-z]+)$/', $lower, $m) && isset($monthsMap[$m[2]])) {
                $day = (int) $m[1];
                $month = $monthsMap[$m[2]];
                if ($day >= 1 && $day <= 31) {
                    $q->orWhere(function (Builder $mq) use ($day, $month) {
                        $mq->whereDay('tanggal_surat', $day)->whereMonth('tanggal_surat', $month);
                    });
                }
                return;
            }

            // 7. "November 2026" atau "Nov 2026"
            if (preg_match('/^([a-z]+)\s+(\d{4})$/', $lower, $m) && isset($monthsMap[$m[1]])) {
                $month = $monthsMap[$m[1]];
                $year = (int) $m[2];
                $q->orWhere(function (Builder $mq) use ($month, $year) {
                    $mq->whereMonth('tanggal_surat', $month)->whereYear('tanggal_surat', $year);
                });
                return;
            }

            // 8. Nama bulan saja ("November", "Januari", "Okt")
            if (isset($monthsMap[$lower])) {
                $q->orWhereMonth('tanggal_surat', $monthsMap[$lower]);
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
