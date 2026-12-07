<?php

namespace Tests\Feature;

use App\Models\KodeKlasifikasi;
use App\Models\Pegawai;
use App\Models\Surat;
use App\Models\User;
use App\Models\WilayahKerja;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class SuratAccessScopeTest extends TestCase
{
    use RefreshDatabase;

    private WilayahKerja $wilker;
    private KodeKlasifikasi $klasifikasi;
    private Pegawai $pegawaiA;
    private Pegawai $pegawaiB;
    private User $admin;
    private User $petugasArsip;
    private User $userA;
    private User $userNoPegawai;
    private Surat $suratA1;
    private Surat $suratA2;
    private Surat $suratB;
    private Surat $suratEksternal;

    protected function setUp(): void
    {
        parent::setUp();

        $this->wilker = WilayahKerja::create([
            'nama' => 'INDUK',
            'kode' => 'IDK',
        ]);

        $this->klasifikasi = KodeKlasifikasi::create([
            'kode' => 'SR.04.02',
            'deskripsi' => 'Surat Tugas Pemeriksaan Kapal',
        ]);

        $this->pegawaiA = Pegawai::create([
            'nama' => 'Petugas A',
            'nip' => '199001012020011001',
            'jabatan' => 'Staf A',
            'wilayah_kerja_id' => $this->wilker->id,
        ]);

        $this->pegawaiB = Pegawai::create([
            'nama' => 'Petugas B',
            'nip' => '199001012020011002',
            'jabatan' => 'Staf B',
            'wilayah_kerja_id' => $this->wilker->id,
        ]);

        $this->admin = User::factory()->create([
            'name' => 'Administrator',
            'username' => 'admin_test',
            'role' => 'admin',
            'pegawai_id' => null,
        ]);

        $this->petugasArsip = User::factory()->create([
            'name' => 'Petugas Arsip',
            'username' => 'arsip_test',
            'role' => 'petugas_arsip',
            'pegawai_id' => null,
        ]);

        $this->userA = User::factory()->create([
            'name' => 'Petugas A',
            'username' => 'petugas_a',
            'role' => 'pegawai',
            'pegawai_id' => $this->pegawaiA->id,
        ]);

        $this->userNoPegawai = User::factory()->create([
            'name' => 'Pegawai Tanpa Relasi',
            'username' => 'pegawai_null',
            'role' => 'pegawai',
            'pegawai_id' => null,
        ]);

        $today = Carbon::now()->format('Y-m-d');

        $this->suratA1 = Surat::create([
            'no_berkas' => 1,
            'tanggal_surat' => $today,
            'wilayah_kerja_id' => $this->wilker->id,
            'pegawai_id' => $this->pegawaiA->id,
            'kode_klasifikasi_id' => $this->klasifikasi->id,
            'indeks_berkas' => 'Surat Milik Petugas A Pertama',
            'tingkat_perkembangan' => 'Asli',
            'jumlah_hal' => 3,
            'sifat_surat' => 'Biasa',
            'jenis_surat' => 'Masuk',
        ]);

        $this->suratB = Surat::create([
            'no_berkas' => 2,
            'tanggal_surat' => $today,
            'wilayah_kerja_id' => $this->wilker->id,
            'pegawai_id' => $this->pegawaiB->id,
            'kode_klasifikasi_id' => $this->klasifikasi->id,
            'indeks_berkas' => 'Surat Rahasia Milik Petugas B',
            'tingkat_perkembangan' => 'Asli',
            'jumlah_hal' => 5,
            'sifat_surat' => 'Rahasia',
            'jenis_surat' => 'Keluar',
        ]);

        $this->suratA2 = Surat::create([
            'no_berkas' => 3,
            'tanggal_surat' => $today,
            'wilayah_kerja_id' => $this->wilker->id,
            'pegawai_id' => $this->pegawaiA->id,
            'kode_klasifikasi_id' => $this->klasifikasi->id,
            'indeks_berkas' => 'Surat Milik Petugas A Kedua',
            'tingkat_perkembangan' => 'Copy',
            'jumlah_hal' => 2,
            'sifat_surat' => 'Terbatas',
            'jenis_surat' => 'Keluar',
        ]);

        $this->suratEksternal = Surat::create([
            'no_berkas' => 4,
            'tanggal_surat' => $today,
            'wilayah_kerja_id' => $this->wilker->id,
            'pegawai_id' => null,
            'kode_klasifikasi_id' => $this->klasifikasi->id,
            'indeks_berkas' => 'Surat Eksternal Tanpa Pegawai',
            'tingkat_perkembangan' => 'Salinan',
            'jumlah_hal' => 7,
            'sifat_surat' => 'Sangat Rahasia',
            'jenis_surat' => 'Masuk',
        ]);
    }

    public function test_admin_can_see_all_surats_on_dashboard_and_surat_pages(): void
    {
        $this->actingAs($this->admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('totalSurat', 4)
            ->assertViewHas('totalMasuk', 2)
            ->assertViewHas('totalKeluar', 2)
            ->assertViewHas('totalLembar', 17)
            ->assertSee('Surat Milik Petugas A Pertama')
            ->assertSee('Surat Rahasia Milik Petugas B')
            ->assertSee('Surat Eksternal Tanpa Pegawai');

        $this->actingAs($this->admin)
            ->get(route('surats.index'))
            ->assertOk()
            ->assertSee('Surat Milik Petugas A Pertama')
            ->assertSee('Surat Rahasia Milik Petugas B')
            ->assertSee('Surat Eksternal Tanpa Pegawai');

        $this->actingAs($this->admin)
            ->get(route('surats.rekap-klasifikasi'))
            ->assertOk()
            ->assertViewHas('grandTotalSurat', 4);

        $this->actingAs($this->admin)
            ->get(route('surats.cetak'))
            ->assertOk()
            ->assertSee('Surat Milik Petugas A Pertama')
            ->assertSee('Surat Rahasia Milik Petugas B');

        $this->actingAs($this->admin)
            ->get(route('surats.show', $this->suratB))
            ->assertOk();
    }

    public function test_petugas_arsip_can_see_all_surats_on_dashboard_and_surat_pages(): void
    {
        $this->actingAs($this->petugasArsip)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('totalSurat', 4)
            ->assertViewHas('totalMasuk', 2)
            ->assertViewHas('totalKeluar', 2)
            ->assertViewHas('totalLembar', 17)
            ->assertSee('Surat Milik Petugas A Pertama')
            ->assertSee('Surat Rahasia Milik Petugas B')
            ->assertSee('Surat Eksternal Tanpa Pegawai');

        $this->actingAs($this->petugasArsip)
            ->get(route('surats.index'))
            ->assertOk()
            ->assertSee('Surat Milik Petugas A Pertama')
            ->assertSee('Surat Rahasia Milik Petugas B')
            ->assertSee('Surat Eksternal Tanpa Pegawai');

        $this->actingAs($this->petugasArsip)
            ->get(route('surats.rekap-klasifikasi'))
            ->assertOk()
            ->assertViewHas('grandTotalSurat', 4);

        $this->actingAs($this->petugasArsip)
            ->get(route('surats.show', $this->suratB))
            ->assertOk();
    }

    public function test_pegawai_only_sees_own_surats_on_dashboard_index_rekap_cetak_and_search(): void
    {
        // Dashboard stats & recent surats (Cetak Agenda hidden for pegawai)
        $this->actingAs($this->userA)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('totalSurat', 2)
            ->assertViewHas('totalMasuk', 1)
            ->assertViewHas('totalKeluar', 1)
            ->assertViewHas('totalLembar', 5)
            ->assertSee('Surat Milik Petugas A Pertama')
            ->assertSee('Surat Milik Petugas A Kedua')
            ->assertDontSee('Surat Rahasia Milik Petugas B')
            ->assertDontSee('Surat Eksternal Tanpa Pegawai')
            ->assertDontSee('Cetak Buku Agenda')
            ->assertDontSee('Cetak Agenda');

        // Surat index
        $this->actingAs($this->userA)
            ->get(route('surats.index'))
            ->assertOk()
            ->assertSee('Surat Milik Petugas A Pertama')
            ->assertSee('Surat Milik Petugas A Kedua')
            ->assertDontSee('Surat Rahasia Milik Petugas B')
            ->assertDontSee('Surat Eksternal Tanpa Pegawai');

        // Rekap klasifikasi
        $this->actingAs($this->userA)
            ->get(route('surats.rekap-klasifikasi'))
            ->assertOk()
            ->assertViewHas('grandTotalSurat', 2)
            ->assertViewHas('grandTotalLembar', 5)
            ->assertSee('Surat Milik Petugas A Pertama')
            ->assertDontSee('Surat Rahasia Milik Petugas B');

        // Cetak buku agenda blocked for pegawai
        $this->actingAs($this->userA)
            ->get(route('surats.cetak'))
            ->assertRedirect(route('surats.index'))
            ->assertSessionHas('error');

        // Live search API
        $this->actingAs($this->userA)
            ->getJson(route('api.live-search', ['q' => 'Surat']))
            ->assertOk()
            ->assertJsonCount(2, 'surats')
            ->assertJsonMissing(['indeks' => 'Surat Rahasia Milik Petugas B']);

        // Kode klasifikasi count matches visible surats
        $response = $this->actingAs($this->userA)
            ->get(route('kode-klasifikasi.index'))
            ->assertOk();
        $this->assertEquals(2, $response->viewData('kodeKlasifikasis')->first()->surats_count);
    }

    public function test_pegawai_cannot_access_other_pegawai_surat_and_prev_next_stays_scoped(): void
    {
        // Can access own surat, and next skips suratB straight to suratA2
        $this->actingAs($this->userA)
            ->get(route('surats.show', $this->suratA1))
            ->assertOk()
            ->assertViewHas('prevSurat', null)
            ->assertViewHas('nextSurat', fn ($next) => $next && $next->id === $this->suratA2->id);

        // Cannot show, edit, update, delete, or cetakLembar another pegawai's surat
        $this->actingAs($this->userA)
            ->get(route('surats.show', $this->suratB))
            ->assertRedirect(route('surats.index'))
            ->assertSessionHas('error');

        $this->actingAs($this->userA)
            ->get(route('surats.edit', $this->suratB))
            ->assertRedirect(route('surats.index'))
            ->assertSessionHas('error');

        $this->actingAs($this->userA)
            ->put(route('surats.update', $this->suratB), [
                'tanggal_surat' => now()->format('Y-m-d'),
                'wilayah_kerja_id' => $this->wilker->id,
                'kode_klasifikasi_id' => $this->klasifikasi->id,
                'indeks_berkas' => 'Coba Ubah',
                'tingkat_perkembangan' => 'Asli',
                'jumlah_hal' => 1,
                'sifat_surat' => 'Biasa',
                'jenis_surat' => 'Masuk',
            ])
            ->assertRedirect(route('surats.index'))
            ->assertSessionHas('error');

        $this->actingAs($this->userA)
            ->get(route('surats.cetak-lembar', $this->suratB))
            ->assertRedirect(route('surats.index'))
            ->assertSessionHas('error');

        $this->actingAs($this->userA)
            ->delete(route('surats.destroy', $this->suratA1))
            ->assertRedirect(route('surats.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('surats', ['id' => $this->suratA1->id]);
    }

    public function test_pegawai_creating_surat_always_uses_own_pegawai_id(): void
    {
        $response = $this->actingAs($this->userA)
            ->post(route('surats.store'), [
                'tanggal_surat' => now()->format('Y-m-d'),
                'wilayah_kerja_id' => $this->wilker->id,
                'pegawai_id' => $this->pegawaiB->id, // tampered
                'kode_klasifikasi_id' => $this->klasifikasi->id,
                'indeks_berkas' => 'Surat Baru Dari Petugas A',
                'tingkat_perkembangan' => 'Asli',
                'jumlah_hal' => 1,
                'sifat_surat' => 'Biasa',
                'jenis_surat' => 'Masuk',
            ]);

        $created = Surat::where('indeks_berkas', 'Surat Baru Dari Petugas A')->first();
        $this->assertNotNull($created);
        $this->assertEquals($this->pegawaiA->id, $created->pegawai_id);

        $expectedNomorSurat = "{$this->klasifikasi->kode}/C.X.16/{$created->no_berkas}/" . now()->year;
        $this->assertEquals($expectedNomorSurat, $created->nomor_surat);

        $response
            ->assertRedirect(route('surats.show', $created))
            ->assertSessionHas('created_nomor_surat', $expectedNomorSurat);

        $this->actingAs($this->userA)
            ->withSession(['created_nomor_surat' => $expectedNomorSurat])
            ->get(route('surats.show', $created))
            ->assertOk()
            ->assertSee('nomorSuratAlertModal')
            ->assertSee($expectedNomorSurat);
    }

    public function test_pegawai_without_pegawai_id_sees_no_surats(): void
    {
        $this->actingAs($this->userNoPegawai)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('totalSurat', 0);

        $this->actingAs($this->userNoPegawai)
            ->get(route('surats.index'))
            ->assertOk()
            ->assertDontSee('Surat Eksternal Tanpa Pegawai')
            ->assertDontSee('Surat Milik Petugas A Pertama');
    }

    public function test_full_nomor_surat_search_works_on_index_and_live_search(): void
    {
        $fullNomor = $this->suratA2->nomor_surat; // e.g. SR.04.02/C.X.16/3/2026

        $this->actingAs($this->admin)
            ->get(route('surats.index', ['no_berkas' => $fullNomor]))
            ->assertOk()
            ->assertViewHas('surats', fn ($surats) => $surats->count() === 1 && $surats->first()->id === $this->suratA2->id)
            ->assertSee('Surat Milik Petugas A Kedua');

        $this->actingAs($this->admin)
            ->get(route('surats.index', ['search' => $fullNomor]))
            ->assertOk()
            ->assertViewHas('surats', fn ($surats) => $surats->count() === 1 && $surats->first()->id === $this->suratA2->id)
            ->assertSee('Surat Milik Petugas A Kedua');

        $this->actingAs($this->admin)
            ->getJson(route('api.live-search', ['q' => $fullNomor]))
            ->assertOk()
            ->assertJsonCount(1, 'surats')
            ->assertJsonPath('surats.0.nomor_surat', $fullNomor);
    }

    public function test_validation_errors_are_displayed_on_form_page(): void
    {
        $response = $this->actingAs($this->admin)
            ->from(route('surats.create'))
            ->post(route('surats.store'), [
                'jenis_surat' => 'Masuk',
                // missing required fields
            ]);

        $response->assertRedirect(route('surats.create'))
            ->assertSessionHasErrors(['tanggal_surat', 'wilayah_kerja_id', 'kode_klasifikasi_id', 'indeks_berkas']);

        $this->actingAs($this->admin)
            ->withSession(['errors' => session('errors')])
            ->followingRedirects()
            ->from(route('surats.create'))
            ->post(route('surats.store'), ['jenis_surat' => 'Masuk'])
            ->assertOk()
            ->assertSee('Mohon periksa kembali isian formulir:');
    }

    public function test_indonesian_locale_and_dynamic_print_signatures(): void
    {
        $this->suratA1->update(['tanggal_surat' => '2025-10-14']);

        $this->actingAs($this->admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('14/10/2025')
            ->assertSee('Petugas')
            ->assertDontSee('14 October 2025');

        $this->actingAs($this->admin)
            ->get(route('surats.index'))
            ->assertOk()
            ->assertSee('14 Oktober 2025');

        // Unified search box matches dates in DD/MM/YYYY, Indonesian text, and ISO formats
        foreach (['14/10/2025', '14 Oktober 2025', 'Oktober 2025', '2025-10-14'] as $dateQuery) {
            $this->actingAs($this->admin)
                ->get(route('surats.index', ['search' => $dateQuery]))
                ->assertOk()
                ->assertViewHas('surats', fn ($surats) => $surats->count() === 1 && $surats->first()->id === $this->suratA1->id);
        }

        $this->actingAs($this->admin)
            ->get(route('surats.cetak-lembar', $this->suratA1))
            ->assertOk()
            ->assertSee('14 Oktober 2025')
            ->assertSee('.................................... 2025');

        $this->actingAs($this->admin)
            ->get(route('surats.cetak-rekap-klasifikasi'))
            ->assertOk()
            ->assertSee('Administrator')
            ->assertDontSee('197405202002122001');
    }
}

