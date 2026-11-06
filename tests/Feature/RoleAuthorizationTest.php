<?php

namespace Tests\Feature;

use App\Models\Desa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function petugas(): User
    {
        return User::factory()->create(['username' => 'petugas_rbac', 'role' => 'petugas']);
    }

    private function admin(): User
    {
        return User::factory()->create(['username' => 'admin_rbac', 'role' => 'admin']);
    }

    public function test_role_is_not_mass_assignable(): void
    {
        $user = new User(['name' => 'X', 'username' => 'x', 'password' => 'secret', 'role' => 'admin']);

        $this->assertNull($user->role);
    }

    public function test_petugas_can_read_master_data(): void
    {
        $petugas = $this->petugas();

        $this->actingAs($petugas)->get(route('desa.index'))->assertOk();
        $this->actingAs($petugas)->get(route('jenis-bantuan.index'))->assertOk();
        $this->actingAs($petugas)->get(route('distribusi.index'))->assertOk();
    }

    public function test_petugas_cannot_mutate_master_data_or_delete_distribusi(): void
    {
        $petugas = $this->petugas();

        $this->actingAs($petugas)->post(route('desa.store'), [])->assertForbidden();
        $this->actingAs($petugas)->put(route('desa.update', 1), [])->assertForbidden();
        $this->actingAs($petugas)->delete(route('desa.destroy', 1))->assertForbidden();
        $this->actingAs($petugas)->post(route('jenis-bantuan.store'), [])->assertForbidden();
        $this->actingAs($petugas)->delete(route('jenis-bantuan.destroy', 1))->assertForbidden();
        $this->actingAs($petugas)->delete(route('distribusi.destroy', 1))->assertForbidden();
        $this->actingAs($petugas)->post(route('user.store'), [])->assertForbidden();
    }

    public function test_admin_can_create_user_with_explicit_role(): void
    {
        $this->actingAs($this->admin())->post(route('user.store'), [
            'name' => 'Admin Baru',
            'username' => 'admin_baru',
            'password' => 'secret123',
            'role' => 'admin',
        ])->assertRedirect(route('user.index'));

        $this->assertDatabaseHas('users', ['username' => 'admin_baru', 'role' => 'admin']);
    }

    public function test_admin_can_update_user_role(): void
    {
        $target = $this->petugas();

        $this->actingAs($this->admin())->put(route('user.update', $target), [
            'name' => $target->name,
            'username' => $target->username,
            'role' => 'admin',
        ])->assertRedirect(route('user.index'));

        $this->assertSame('admin', $target->fresh()->role);
    }

    public function test_petugas_does_not_see_admin_controls_in_master_data_views(): void
    {
        $desa = Desa::create(['nama_desa' => 'Kelapapati', 'kecamatan' => 'Bengkalis', 'kabupaten' => 'Bengkalis']);
        $petugas = $this->petugas();

        $this->actingAs($petugas)->get(route('desa.index'))
            ->assertOk()
            ->assertSee('Kelapapati')
            ->assertDontSee('modal-tambah-desa')
            ->assertDontSee(route('desa.destroy', $desa));

        $this->actingAs($petugas)->get(route('jenis-bantuan.index'))
            ->assertOk()
            ->assertDontSee('modal-tambah-bantuan');
    }

    public function test_admin_sees_admin_controls_in_master_data_views(): void
    {
        $desa = Desa::create(['nama_desa' => 'Kelapapati', 'kecamatan' => 'Bengkalis', 'kabupaten' => 'Bengkalis']);
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('desa.index'))
            ->assertOk()
            ->assertSee('modal-tambah-desa')
            ->assertSee(route('desa.destroy', $desa));

        $this->actingAs($admin)->get(route('jenis-bantuan.index'))
            ->assertOk()
            ->assertSee('modal-tambah-bantuan');
    }
}
