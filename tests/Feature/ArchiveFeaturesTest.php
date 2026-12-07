<?php

namespace Tests\Feature;

use App\Models\KodeKlasifikasi;
use App\Models\Pegawai;
use App\Models\Surat;
use App\Models\User;
use App\Models\WilayahKerja;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArchiveFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private WilayahKerja $wilker;
    private KodeKlasifikasi $klasifikasi;
    private Pegawai $pegawaiA;
    private Pegawai $pegawaiB;
    private User $admin;
    private User $userA;
    private User $userB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->wilker = WilayahKerja::create(['nama' => 'INDUK', 'kode' => 'IDK']);
        $this->klasifikasi = KodeKlasifikasi::create(['kode' => 'SR.04.02', 'deskripsi' => 'Surat Tugas']);
        $this->pegawaiA = Pegawai::create(['nama' => 'Petugas A', 'wilayah_kerja_id' => $this->wilker->id]);
        $this->pegawaiB = Pegawai::create(['nama' => 'Petugas B', 'wilayah_kerja_id' => $this->wilker->id]);

        $this->admin = User::factory()->create(['name' => 'Admin Arsip', 'role' => 'admin', 'pegawai_id' => null]);
        $this->userA = User::factory()->create(['name' => 'Petugas A', 'role' => 'pegawai', 'pegawai_id' => $this->pegawaiA->id]);
        $this->userB = User::factory()->create(['name' => 'Petugas B', 'role' => 'pegawai', 'pegawai_id' => $this->pegawaiB->id]);
    }

    public function test_lampiran_upload_authorization_download_and_cleanup(): void
    {
        Storage::fake('local');

        $pdf = UploadedFile::fake()->create('surat-tugas.pdf', 120, 'application/pdf');

        $this->actingAs($this->userA)
            ->post(route('surats.store'), [
                'tanggal_surat' => '2026-05-10',
                'wilayah_kerja_id' => $this->wilker->id,
                'kode_klasifikasi_id' => $this->klasifikasi->id,
                'indeks_berkas' => 'Surat Dengan Lampiran PDF',
                'tingkat_perkembangan' => 'Asli',
                'jumlah_hal' => 2,
                'sifat_surat' => 'Biasa',
                'jenis_surat' => 'Masuk',
                'lampiran' => $pdf,
            ])
            ->assertRedirect();

        $surat = Surat::where('indeks_berkas', 'Surat Dengan Lampiran PDF')->first();
        $this->assertNotNull($surat);
        $this->assertNotNull($surat->file_path);
        $this->assertEquals('surat-tugas.pdf', $surat->file_original_name);
        Storage::disk('local')->assertExists($surat->file_path);

        // Owner & Admin can view/download
        $this->actingAs($this->userA)
            ->get(route('surats.lampiran', $surat))
            ->assertOk();

        $this->actingAs($this->admin)
            ->get(route('surats.lampiran', ['surat' => $surat, 'download' => 1]))
            ->assertDownload('surat-tugas.pdf');

        // Another pegawai is blocked
        $this->actingAs($this->userB)
            ->get(route('surats.lampiran', $surat))
            ->assertRedirect(route('surats.index'))
            ->assertSessionHas('error');

        // Remove lampiran via update
        $oldPath = $surat->file_path;
        $this->actingAs($this->admin)
            ->put(route('surats.update', $surat), [
                'tanggal_surat' => '2026-05-10',
                'wilayah_kerja_id' => $this->wilker->id,
                'pegawai_id' => $this->pegawaiA->id,
                'kode_klasifikasi_id' => $this->klasifikasi->id,
                'indeks_berkas' => 'Surat Dengan Lampiran PDF',
                'tingkat_perkembangan' => 'Asli',
                'jumlah_hal' => 2,
                'sifat_surat' => 'Biasa',
                'jenis_surat' => 'Masuk',
                'hapus_lampiran' => 1,
            ])
            ->assertRedirect(route('surats.show', $surat));

        Storage::disk('local')->assertMissing($oldPath);
        $this->assertNull($surat->fresh()->file_path);
    }

    public function test_persisted_nomor_surat_and_audit_trail_on_create_and_update(): void
    {
        $this->actingAs($this->userA)
            ->post(route('surats.store'), [
                'tanggal_surat' => '2026-03-15',
                'wilayah_kerja_id' => $this->wilker->id,
                'kode_klasifikasi_id' => $this->klasifikasi->id,
                'indeks_berkas' => 'Surat Audit Trail',
                'tingkat_perkembangan' => 'Asli',
                'jumlah_hal' => 1,
                'sifat_surat' => 'Biasa',
                'jenis_surat' => 'Keluar',
            ])
            ->assertRedirect();

        $surat = Surat::where('indeks_berkas', 'Surat Audit Trail')->first();
        $this->assertEquals('SR.04.02/C.X.16/1/2026', $surat->getRawOriginal('nomor_surat'));
        $this->assertEquals($this->userA->id, $surat->created_by);
        $this->assertEquals($this->userA->id, $surat->updated_by);

        // Even if KodeKlasifikasi code changes later, stored nomor_surat stays immutable
        $this->klasifikasi->update(['kode' => 'SR.99.99']);
        $this->assertEquals('SR.04.02/C.X.16/1/2026', $surat->fresh()->nomor_surat);

        // Admin edits surat -> updated_by changes to admin, created_by remains userA
        $this->actingAs($this->admin)
            ->put(route('surats.update', $surat), [
                'tanggal_surat' => '2026-03-15',
                'wilayah_kerja_id' => $this->wilker->id,
                'pegawai_id' => $this->pegawaiA->id,
                'kode_klasifikasi_id' => $this->klasifikasi->id,
                'indeks_berkas' => 'Surat Audit Trail Diperbarui',
                'tingkat_perkembangan' => 'Asli',
                'jumlah_hal' => 1,
                'sifat_surat' => 'Biasa',
                'jenis_surat' => 'Keluar',
            ])
            ->assertRedirect(route('surats.show', $surat));

        $surat->refresh();
        $this->assertEquals($this->userA->id, $surat->created_by);
        $this->assertEquals($this->admin->id, $surat->updated_by);

        $this->actingAs($this->admin)
            ->get(route('surats.show', $surat))
            ->assertOk()
            ->assertSee('Petugas A')
            ->assertSee('Admin Arsip');
    }

    public function test_dashboard_year_filter_scopes_metrics_and_recent_surats(): void
    {
        Surat::create([
            'no_berkas' => 1,
            'nomor_surat' => 'SR.04.02/C.X.16/1/2025',
            'tanggal_surat' => '2025-07-01',
            'wilayah_kerja_id' => $this->wilker->id,
            'pegawai_id' => $this->pegawaiA->id,
            'kode_klasifikasi_id' => $this->klasifikasi->id,
            'indeks_berkas' => 'Arsip Tahun 2025',
            'tingkat_perkembangan' => 'Asli',
            'jumlah_hal' => 4,
            'sifat_surat' => 'Biasa',
            'jenis_surat' => 'Masuk',
        ]);

        Surat::create([
            'no_berkas' => 1,
            'nomor_surat' => 'SR.04.02/C.X.16/1/2026',
            'tanggal_surat' => '2026-07-01',
            'wilayah_kerja_id' => $this->wilker->id,
            'pegawai_id' => $this->pegawaiA->id,
            'kode_klasifikasi_id' => $this->klasifikasi->id,
            'indeks_berkas' => 'Arsip Tahun 2026',
            'tingkat_perkembangan' => 'Asli',
            'jumlah_hal' => 6,
            'sifat_surat' => 'Biasa',
            'jenis_surat' => 'Keluar',
        ]);

        // All years
        $this->actingAs($this->admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('totalSurat', 2)
            ->assertSee('Arsip Tahun 2025')
            ->assertSee('Arsip Tahun 2026');

        // Filtered to 2025
        $this->actingAs($this->admin)
            ->get(route('dashboard', ['tahun' => 2025]))
            ->assertOk()
            ->assertViewHas('totalSurat', 1)
            ->assertViewHas('totalLembar', 4)
            ->assertViewHas('recentSurats', fn ($surats) => $surats->count() === 1 && $surats->first()->indeks_berkas === 'Arsip Tahun 2025')
            ->assertSee('Arsip Tahun 2025');
    }

    public function test_csv_export_respects_role_scope_and_filters(): void
    {
        Surat::create([
            'no_berkas' => 1,
            'nomor_surat' => 'SR.04.02/C.X.16/1/2026',
            'tanggal_surat' => '2026-08-10',
            'wilayah_kerja_id' => $this->wilker->id,
            'pegawai_id' => $this->pegawaiA->id,
            'kode_klasifikasi_id' => $this->klasifikasi->id,
            'indeks_berkas' => 'Ekspor Milik A',
            'tingkat_perkembangan' => 'Asli',
            'jumlah_hal' => 1,
            'sifat_surat' => 'Biasa',
            'jenis_surat' => 'Masuk',
        ]);

        Surat::create([
            'no_berkas' => 2,
            'nomor_surat' => 'SR.04.02/C.X.16/2/2026',
            'tanggal_surat' => '2026-08-11',
            'wilayah_kerja_id' => $this->wilker->id,
            'pegawai_id' => $this->pegawaiB->id,
            'kode_klasifikasi_id' => $this->klasifikasi->id,
            'indeks_berkas' => 'Ekspor Milik B',
            'tingkat_perkembangan' => 'Asli',
            'jumlah_hal' => 1,
            'sifat_surat' => 'Biasa',
            'jenis_surat' => 'Keluar',
        ]);

        // Pegawai A only exports their own surat
        $resA = $this->actingAs($this->userA)->get(route('surats.export'));
        $resA->assertOk();
        $csvA = $resA->streamedContent();
        $this->assertStringContainsString('Ekspor Milik A', $csvA);
        $this->assertStringContainsString('SR.04.02/C.X.16/1/2026', $csvA);
        $this->assertStringNotContainsString('Ekspor Milik B', $csvA);

        // Admin exporting with jenis_surat=Keluar only gets B
        $resAdmin = $this->actingAs($this->admin)->get(route('surats.export', ['jenis_surat' => 'Keluar']));
        $resAdmin->assertOk();
        $csvAdmin = $resAdmin->streamedContent();
        $this->assertStringContainsString('Ekspor Milik B', $csvAdmin);
        $this->assertStringNotContainsString('Ekspor Milik A', $csvAdmin);
    }
}
