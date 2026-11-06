<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test redirect to login for guests.
     */
    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/');
        $response->assertRedirect(route('login'));
    }

    /**
     * Test authenticated user can access dashboard.
     */
    public function test_authenticated_user_can_access_dashboard(): void
    {
        $user = User::factory()->create(['username' => 'admin_test', 'role' => 'admin']);
        $response = $this->actingAs($user)->get('/');
        $response->assertStatus(200);
    }

    /**
     * Test admin can access user management.
     */
    public function test_admin_can_access_user_management(): void
    {
        $admin = User::factory()->create(['username' => 'admin_user', 'role' => 'admin']);
        $response = $this->actingAs($admin)->get('/user');
        $response->assertStatus(200);
    }

    /**
     * Test non-admin (petugas) is forbidden from user management.
     */
    public function test_petugas_cannot_access_user_management(): void
    {
        $petugas = User::factory()->create(['username' => 'petugas_user', 'role' => 'petugas']);
        $response = $this->actingAs($petugas)->get('/user');
        $response->assertStatus(403);
    }
}
