<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'role',
        'pegawai_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPetugasArsip(): bool
    {
        return $this->role === 'petugas_arsip';
    }

    public function isPegawai(): bool
    {
        return $this->role === 'pegawai';
    }

    /**
     * Admin and Petugas Arsip can manage physical archive location (Lemari, Laci, Folder, Catatan).
     * Pegawai does not need this section.
     */
    public function canManageLokasiFisik(): bool
    {
        return in_array($this->role, ['admin', 'petugas_arsip'], true);
    }

    /**
     * Admin dan Petugas Arsip dapat melihat seluruh data surat & statistik dashboard.
     * Pegawai hanya dapat melihat data surat yang terkait dengan dirinya sendiri.
     */
    public function canViewAllSurats(): bool
    {
        return in_array($this->role, ['admin', 'petugas_arsip'], true);
    }

    /**
     * Cek apakah user yang login boleh mengakses data surat tertentu.
     */
    public function canAccessSurat(Surat $surat): bool
    {
        if ($this->canViewAllSurats()) {
            return true;
        }

        return $this->pegawai_id !== null && (int) $surat->pegawai_id === (int) $this->pegawai_id;
    }

    /**
     * Master Data (Wilayah Kerja & Pegawai) hanya dapat dikelola oleh Administrator.
     */
    public function canManageMasterData(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Kode Klasifikasi dapat dikelola (tambah, edit, hapus) oleh Admin dan Petugas Arsip.
     * Pegawai hanya bisa melihat daftar kode klasifikasi (read-only).
     */
    public function canManageKodeKlasifikasi(): bool
    {
        return in_array($this->role, ['admin', 'petugas_arsip']);
    }

    /**
     * Format nomor surat otomatis dapat diatur oleh Petugas Arsip dan Administrator.
     */
    public function canManageFormatNomorSurat(): bool
    {
        return in_array($this->role, ['admin', 'petugas_arsip'], true);
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'admin' => 'Administrator',
            'petugas_arsip' => 'Petugas Arsip',
            'pegawai' => 'Pegawai',
            default => ucfirst($this->role ?? 'Pegawai'),
        };
    }
}
