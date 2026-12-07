<?php

namespace Tests\Feature;

use App\Models\KodeKlasifikasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KodeKlasifikasiHierarchyTest extends TestCase
{
    use RefreshDatabase;

    private User $petugasArsip;

    protected function setUp(): void
    {
        parent::setUp();

        $this->petugasArsip = User::factory()->create([
            'name' => 'Petugas Arsip BKK',
            'role' => 'petugas_arsip',
        ]);
    }

    public function test_can_create_multiple_sub_sub_masalah_under_pokok_and_sub_masalah(): void
    {
        $this->actingAs($this->petugasArsip)
            ->get(route('kode-klasifikasi.create'))
            ->assertOk()
            ->assertSee('Pokok Masalah')
            ->assertSee('Sub Masalah')
            ->assertSee('Sub-sub Masalah');

        $this->actingAs($this->petugasArsip)
            ->post(route('kode-klasifikasi.store'), [
                'kode_pokok' => 'kp',
                'pokok_masalah' => 'Kepegawaian',
                'kode_sub' => '01',
                'sub_masalah' => 'Pengadaan Pegawai',
                'sub_subs' => [
                    [
                        'kode_sub_sub' => '01.01',
                        'sub_sub_masalah' => 'Penyusunan Formasi dan Kebutuhan Pegawai',
                    ],
                    [
                        'kode_sub_sub' => '02', // short form auto-normalizes to 01.02
                        'sub_sub_masalah' => 'Pengangkatan Pegawai Negeri Sipil',
                    ],
                ],
            ])
            ->assertRedirect(route('kode-klasifikasi.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('kode_klasifikasis', [
            'kode' => 'KP.01.01',
            'kode_pokok' => 'KP',
            'pokok_masalah' => 'Kepegawaian',
            'kode_sub' => '01',
            'sub_masalah' => 'Pengadaan Pegawai',
            'kode_sub_sub' => '01.01',
            'sub_sub_masalah' => 'Penyusunan Formasi dan Kebutuhan Pegawai',
            'deskripsi' => 'Penyusunan Formasi dan Kebutuhan Pegawai',
        ]);

        $this->assertDatabaseHas('kode_klasifikasis', [
            'kode' => 'KP.01.02',
            'kode_pokok' => 'KP',
            'kode_sub' => '01',
            'kode_sub_sub' => '01.02',
            'sub_sub_masalah' => 'Pengangkatan Pegawai Negeri Sipil',
        ]);

        // Index displays 3-level hierarchy and filters by kode_pokok & search
        $this->actingAs($this->petugasArsip)
            ->get(route('kode-klasifikasi.index', ['kode_pokok' => 'KP']))
            ->assertOk()
            ->assertSee('Kepegawaian')
            ->assertSee('Pengadaan Pegawai')
            ->assertSee('Penyusunan Formasi dan Kebutuhan Pegawai')
            ->assertSee('KP.01.01')
            ->assertSee('KP.01.02');
    }

    public function test_can_edit_and_reject_duplicate_hierarchy_kode(): void
    {
        $first = KodeKlasifikasi::create([
            'kode' => 'KP.02.01',
            'kode_pokok' => 'KP',
            'pokok_masalah' => 'Kepegawaian',
            'kode_sub' => '02',
            'sub_masalah' => 'Mutasi Pegawai',
            'kode_sub_sub' => '02.01',
            'sub_sub_masalah' => 'Kenaikan Pangkat',
            'deskripsi' => 'Kenaikan Pangkat',
        ]);

        // Duplicate store rejected
        $this->actingAs($this->petugasArsip)
            ->from(route('kode-klasifikasi.create'))
            ->post(route('kode-klasifikasi.store'), [
                'kode_pokok' => 'KP',
                'pokok_masalah' => 'Kepegawaian',
                'kode_sub' => '02',
                'sub_masalah' => 'Mutasi Pegawai',
                'sub_subs' => [
                    ['kode_sub_sub' => '02.01', 'sub_sub_masalah' => 'Duplikat'],
                ],
            ])
            ->assertRedirect(route('kode-klasifikasi.create'))
            ->assertSessionHasErrors(['sub_subs.0.kode_sub_sub']);

        // Edit updates hierarchy & composed kode cleanly
        $this->actingAs($this->petugasArsip)
            ->put(route('kode-klasifikasi.update', $first), [
                'kode_pokok' => 'KP',
                'pokok_masalah' => 'Kepegawaian',
                'kode_sub' => '02',
                'sub_masalah' => 'Mutasi Pegawai',
                'kode_sub_sub' => '02.02',
                'sub_sub_masalah' => 'Kenaikan Gaji Berkala (KGB)',
            ])
            ->assertRedirect(route('kode-klasifikasi.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('kode_klasifikasis', [
            'id' => $first->id,
            'kode' => 'KP.02.02',
            'kode_sub_sub' => '02.02',
            'sub_sub_masalah' => 'Kenaikan Gaji Berkala (KGB)',
            'deskripsi' => 'Kenaikan Gaji Berkala (KGB)',
        ]);
    }
}
