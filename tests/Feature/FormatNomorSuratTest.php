<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\KodeKlasifikasi;
use App\Models\Pegawai;
use App\Models\Surat;
use App\Models\User;
use App\Models\WilayahKerja;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormatNomorSuratTest extends TestCase
{
    use RefreshDatabase;

    private WilayahKerja $wilker;
    private KodeKlasifikasi $klasifikasi;
    private Pegawai $pegawai;
    private User $petugasArsip;
    private User $pegawaiUser;

    protected function setUp(): void
    {
        parent::setUp();
        AppSetting::clearMemoryCache();

        $this->wilker = WilayahKerja::create(['nama' => 'Kantor Induk', 'kode' => 'IDK']);
        $this->klasifikasi = KodeKlasifikasi::create(['kode' => 'SR.04.02', 'deskripsi' => 'Kekarantinaan Kapal']);
        $this->pegawai = Pegawai::create(['nama' => 'Salim Akhmadi', 'wilayah_kerja_id' => $this->wilker->id]);

        $this->petugasArsip = User::factory()->create([
            'name' => 'Petugas Arsip BKK',
            'role' => 'petugas_arsip',
            'pegawai_id' => null,
        ]);

        $this->pegawaiUser = User::factory()->create([
            'name' => 'Salim Akhmadi',
            'role' => 'pegawai',
            'pegawai_id' => $this->pegawai->id,
        ]);
    }

    public function test_petugas_arsip_can_update_format_and_new_surat_uses_it(): void
    {
        $this->actingAs($this->petugasArsip)
            ->get(route('format-nomor.edit'))
            ->assertOk()
            ->assertSee('Pengaturan Format Nomor Surat')
            ->assertSee('{kode}/C.X.16/{no}/{tahun}');

        $this->actingAs($this->petugasArsip)
            ->put(route('format-nomor.update'), [
                'format_nomor_surat' => '{no3}/{kode}/BKK.TRK/{bulan_romawi}/{tahun}',
            ])
            ->assertRedirect(route('format-nomor.edit'))
            ->assertSessionHas('success');

        $this->assertEquals(
            '{no3}/{kode}/BKK.TRK/{bulan_romawi}/{tahun}',
            AppSetting::getNomorSuratFormat()
        );

        // Creating a new surat uses the updated dynamic format
        $this->actingAs($this->pegawaiUser)
            ->post(route('surats.store'), [
                'tanggal_surat' => '2026-12-05',
                'wilayah_kerja_id' => $this->wilker->id,
                'kode_klasifikasi_id' => $this->klasifikasi->id,
                'indeks_berkas' => 'Uji Format Dinamis',
                'tingkat_perkembangan' => 'Asli',
                'jumlah_hal' => 2,
                'sifat_surat' => 'Biasa',
                'jenis_surat' => 'Keluar',
            ])
            ->assertSessionHas('created_nomor_surat', '001/SR.04.02/BKK.TRK/XII/2026');

        $surat = Surat::where('indeks_berkas', 'Uji Format Dinamis')->first();
        $this->assertNotNull($surat);
        $this->assertEquals('001/SR.04.02/BKK.TRK/XII/2026', $surat->nomor_surat);

        // Reset back to default
        $this->actingAs($this->petugasArsip)
            ->put(route('format-nomor.update'), ['reset_default' => 1])
            ->assertRedirect(route('format-nomor.edit'))
            ->assertSessionHas('success');

        $this->assertEquals(AppSetting::DEFAULT_NOMOR_SURAT_FORMAT, AppSetting::getNomorSuratFormat());
    }

    public function test_format_validation_requires_sequence_placeholder(): void
    {
        $this->actingAs($this->petugasArsip)
            ->from(route('format-nomor.edit'))
            ->put(route('format-nomor.update'), [
                'format_nomor_surat' => '{kode}/C.X.16/{tahun}',
            ])
            ->assertRedirect(route('format-nomor.edit'))
            ->assertSessionHasErrors(['format_nomor_surat']);
    }

    public function test_pegawai_cannot_access_or_modify_format_nomor_surat(): void
    {
        $this->actingAs($this->pegawaiUser)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Format Nomor Surat');

        $this->actingAs($this->pegawaiUser)
            ->get(route('format-nomor.edit'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('error');

        $this->actingAs($this->pegawaiUser)
            ->put(route('format-nomor.update'), [
                'format_nomor_surat' => '{no}/{kode}/{tahun}',
            ])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('error');

        $this->assertEquals(AppSetting::DEFAULT_NOMOR_SURAT_FORMAT, AppSetting::getNomorSuratFormat());
    }
}
