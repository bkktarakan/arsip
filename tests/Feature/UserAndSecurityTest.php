<?php

namespace Tests\Feature;

use App\Models\Pegawai;
use App\Models\User;
use App\Models\WilayahKerja;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $petugasArsip;
    private User $pegawaiUser;
    private Pegawai $pegawai;

    protected function setUp(): void
    {
        parent::setUp();

        $wilker = WilayahKerja::create([
            'nama' => 'INDUK',
            'kode' => 'IDK',
        ]);

        $this->pegawai = Pegawai::create([
            'nama' => 'Budi Santoso',
            'nip' => '199001012020011009',
            'jabatan' => 'Staf Administrasi',
            'wilayah_kerja_id' => $wilker->id,
        ]);

        $this->admin = User::factory()->create([
            'name' => 'Admin Utama',
            'username' => 'admin_utama',
            'email' => 'admin.utama@bkk-tarakan.go.id',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'pegawai_id' => null,
        ]);

        $this->petugasArsip = User::factory()->create([
            'name' => 'Petugas Arsip',
            'username' => 'petugas_arsip',
            'email' => 'arsip@bkk-tarakan.go.id',
            'password' => Hash::make('secret123'),
            'role' => 'petugas_arsip',
            'pegawai_id' => null,
        ]);

        $this->pegawaiUser = User::factory()->create([
            'name' => 'Budi Santoso',
            'username' => 'budi',
            'email' => 'budi@bkk-tarakan.go.id',
            'password' => Hash::make('secret123'),
            'role' => 'pegawai',
            'pegawai_id' => $this->pegawai->id,
        ]);
    }

    public function test_admin_can_crud_users_with_self_protection(): void
    {
        // Index
        $this->actingAs($this->admin)
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee('Admin Utama')
            ->assertSee('Budi Santoso');

        // Create
        $this->actingAs($this->admin)
            ->post(route('users.store'), [
                'name' => 'Siti Rahma',
                'username' => 'siti_rahma',
                'email' => 'siti@bkk-tarakan.go.id',
                'password' => 'baru123',
                'password_confirmation' => 'baru123',
                'role' => 'pegawai',
                'pegawai_id' => $this->pegawai->id,
            ])
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success');

        $created = User::where('username', 'siti_rahma')->first();
        $this->assertNotNull($created);
        $this->assertTrue(Hash::check('baru123', $created->password));

        // Update without changing password
        $this->actingAs($this->admin)
            ->put(route('users.update', $created), [
                'name' => 'Siti Rahma, SKM',
                'username' => 'siti_rahma',
                'email' => 'siti@bkk-tarakan.go.id',
                'role' => 'petugas_arsip',
                'pegawai_id' => null,
            ])
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success');

        $created->refresh();
        $this->assertEquals('Siti Rahma, SKM', $created->name);
        $this->assertEquals('petugas_arsip', $created->role);
        $this->assertTrue(Hash::check('baru123', $created->password));

        // Cannot demote own admin role
        $this->actingAs($this->admin)
            ->put(route('users.update', $this->admin), [
                'name' => $this->admin->name,
                'username' => $this->admin->username,
                'email' => $this->admin->email,
                'role' => 'pegawai',
            ])
            ->assertSessionHas('error');
        $this->assertEquals('admin', $this->admin->fresh()->role);

        // Cannot delete self
        $this->actingAs($this->admin)
            ->delete(route('users.destroy', $this->admin))
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);

        // Can delete other user
        $this->actingAs($this->admin)
            ->delete(route('users.destroy', $created))
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }

    public function test_unified_pegawai_and_user_creation_and_sync(): void
    {
        $wilker = WilayahKerja::first();

        // Creating user with pegawai profile fields auto-creates linked Pegawai
        $this->actingAs($this->admin)
            ->post(route('users.store'), [
                'sync_pegawai' => 1,
                'name' => 'Andi Pratama, SKM',
                'nip' => '199205142020121004',
                'jabatan' => 'Sanitarian Ahli Pertama',
                'wilayah_kerja_id' => $wilker->id,
                'username' => 'andi_pratama',
                'email' => 'andi@bkk-tarakan.go.id',
                'password' => 'andi123',
                'password_confirmation' => 'andi123',
                'role' => 'pegawai',
            ])
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success');

        $andiUser = User::with('pegawai')->where('username', 'andi_pratama')->first();
        $this->assertNotNull($andiUser);
        $this->assertNotNull($andiUser->pegawai);
        $this->assertEquals('Andi Pratama, SKM', $andiUser->pegawai->nama);
        $this->assertEquals('199205142020121004', $andiUser->pegawai->nip);
        $this->assertEquals('Sanitarian Ahli Pertama', $andiUser->pegawai->jabatan);
        $this->assertEquals($wilker->id, $andiUser->pegawai->wilayah_kerja_id);

        // Updating via unified form syncs both User and Pegawai
        $this->actingAs($this->admin)
            ->put(route('users.update', $andiUser), [
                'sync_pegawai' => 1,
                'name' => 'Andi Pratama, M.Kes',
                'nip' => '199205142020121004',
                'jabatan' => 'Sanitarian Ahli Muda',
                'wilayah_kerja_id' => $wilker->id,
                'username' => 'andi_pratama',
                'email' => 'andi@bkk-tarakan.go.id',
                'role' => 'pegawai',
            ])
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success');

        $andiUser->refresh()->load('pegawai');
        $this->assertEquals('Andi Pratama, M.Kes', $andiUser->pegawai->nama);
        $this->assertEquals('Sanitarian Ahli Muda', $andiUser->pegawai->jabatan);

        // Legacy /pegawai route redirects cleanly to unified page
        $this->actingAs($this->admin)
            ->get(route('pegawai.index'))
            ->assertRedirect(route('users.index'));
    }

    public function test_non_admin_cannot_access_user_management(): void
    {
        foreach ([$this->pegawaiUser, $this->petugasArsip] as $nonAdmin) {
            $this->actingAs($nonAdmin)
                ->get(route('users.index'))
                ->assertRedirect(route('dashboard'))
                ->assertSessionHas('error');

            $this->actingAs($nonAdmin)
                ->post(route('users.store'), [
                    'name' => 'Unauthorized',
                    'username' => 'unauth_user',
                    'email' => 'unauth@bkk-tarakan.go.id',
                    'password' => 'secret123',
                    'password_confirmation' => 'secret123',
                    'role' => 'admin',
                ])
                ->assertRedirect(route('dashboard'))
                ->assertSessionHas('error');
        }
    }

    public function test_authenticated_user_can_change_own_password(): void
    {
        $this->actingAs($this->pegawaiUser)
            ->get(route('password.edit'))
            ->assertOk()
            ->assertSee('Ganti Password');

        // Wrong current password rejected
        $this->actingAs($this->pegawaiUser)
            ->put(route('password.update'), [
                'current_password' => 'wrongpass',
                'password' => 'newpass123',
                'password_confirmation' => 'newpass123',
            ])
            ->assertSessionHasErrors('current_password');

        // Valid password change succeeds
        $this->actingAs($this->pegawaiUser)
            ->put(route('password.update'), [
                'current_password' => 'secret123',
                'password' => 'newpass123',
                'password_confirmation' => 'newpass123',
            ])
            ->assertRedirect(route('password.edit'))
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('newpass123', $this->pegawaiUser->fresh()->password));
    }

    public function test_login_is_rate_limited_after_repeated_attempts(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $this->post(route('login.post'), [
                'username' => 'budi',
                'password' => 'salah_terus',
            ])->assertRedirect();
        }

        $this->post(route('login.post'), [
            'username' => 'budi',
            'password' => 'salah_terus',
        ])->assertStatus(429);
    }

    public function test_demo_accounts_are_hidden_outside_local_environment(): void
    {
        // In testing (non-local) environment, demo box must NOT appear
        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('Akses Cepat Demo')
            ->assertDontSee('Password default:');
    }

    public function test_live_search_only_returns_pegawais_for_admin(): void
    {
        $this->actingAs($this->pegawaiUser)
            ->getJson(route('api.live-search', ['q' => 'Budi']))
            ->assertOk()
            ->assertJsonCount(0, 'pegawais');

        $this->actingAs($this->petugasArsip)
            ->getJson(route('api.live-search', ['q' => 'Budi']))
            ->assertOk()
            ->assertJsonCount(0, 'pegawais');

        $this->actingAs($this->admin)
            ->getJson(route('api.live-search', ['q' => 'Budi']))
            ->assertOk()
            ->assertJsonCount(1, 'pegawais');
    }
}
