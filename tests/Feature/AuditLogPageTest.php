<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLogPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_logs_newest_first(): void
    {
        $admin = User::factory()->create(['username' => 'adm', 'role' => 'admin']);
        AuditLog::create(['action' => 'CREATE', 'entity' => 'Kelompok', 'entity_id' => '1', 'description' => 'Log lama', 'created_at' => now()->subDay()]);
        AuditLog::create(['action' => 'UPDATE', 'entity' => 'Kelompok', 'entity_id' => '1', 'description' => 'Log baru', 'new_values' => ['status' => 'Aktif']]);

        $this->actingAs($admin)->get(route('audit-logs.index'))
            ->assertOk()
            ->assertSeeInOrder(['Log baru', 'Log lama']);
    }

    public function test_petugas_and_guest_are_blocked(): void
    {
        $this->actingAs(User::factory()->create(['username' => 'ptg', 'role' => 'petugas']))
            ->get(route('audit-logs.index'))->assertForbidden();

        auth()->logout();
        $this->get(route('audit-logs.index'))->assertRedirect(route('login'));
    }
}
