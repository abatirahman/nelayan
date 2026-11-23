<?php

namespace Tests\Feature;

use App\Mail\DatabaseBackupMail;
use App\Models\BackupLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SuperAdminTest extends TestCase
{
    use RefreshDatabase;

    private function make(string $role, ?string $username = null): User
    {
        $u = User::factory()->make(['username' => $username ?? $role.'_t']);
        $u->role = $role;
        $u->save();

        return $u;
    }

    public function test_enum_supports_super_admin_and_helpers(): void
    {
        $sa = $this->make('super_admin');
        $this->assertTrue($sa->isSuperAdmin());
        $this->assertTrue($sa->hasAdminAccess());
        $this->assertFalse($sa->isAdmin());
        $this->assertFalse($this->make('admin')->isSuperAdmin());
        $this->assertSame('petugas', User::factory()->create(['username' => 'dflt'])->fresh()->role);
    }

    public function test_only_super_admin_can_access_dashboard_and_backup(): void
    {
        foreach (['admin', 'petugas'] as $role) {
            $u = $this->make($role);
            $this->actingAs($u)->get(route('super-admin.dashboard'))->assertForbidden();
            $this->actingAs($u)->post(route('super-admin.backup'))->assertForbidden();
            $this->actingAs($u)->put(route('super-admin.backup-settings'), ['recipient' => 'a@b.co'])->assertForbidden();
        }

        $this->actingAs($this->make('super_admin'))->get(route('super-admin.dashboard'))->assertOk()->assertSee('Dashboard Super Admin');
    }

    public function test_super_admin_dashboard_link_hidden_from_admin_and_petugas(): void
    {
        foreach (['admin', 'petugas'] as $role) {
            $this->actingAs($this->make($role))->get(route('dashboard'))->assertOk()->assertDontSee('super-admin/dashboard');
        }
    }

    public function test_super_admin_is_redirected_to_own_dashboard(): void
    {
        $this->actingAs($this->make('super_admin'))->get(route('dashboard'))->assertRedirect(route('super-admin.dashboard'));
    }

    public function test_super_admin_can_use_admin_features(): void
    {
        $sa = $this->make('super_admin');
        $this->actingAs($sa)->get(route('user.index'))->assertOk();
        $this->actingAs($sa)->get(route('audit-logs.index'))->assertOk();
    }

    public function test_admin_cannot_manage_or_see_super_admin_nor_assign_role(): void
    {
        $admin = $this->make('admin');
        $sa = $this->make('super_admin');

        $this->actingAs($admin)->get(route('user.index'))->assertOk()->assertDontSee($sa->username);
        $this->actingAs($admin)->get(route('user.edit', $sa))->assertForbidden();
        $this->actingAs($admin)->delete(route('user.destroy', $sa))->assertForbidden();
        $this->actingAs($admin)->put(route('user.update', $sa), [
            'name' => 'x', 'username' => $sa->username, 'role' => 'petugas',
        ])->assertForbidden();

        $this->actingAs($admin)->post(route('user.store'), [
            'name' => 'Evil', 'username' => 'evil', 'password' => 'secret123', 'role' => 'super_admin',
        ])->assertSessionHasErrors('role');
        $this->assertDatabaseMissing('users', ['username' => 'evil']);
    }

    public function test_super_admin_can_create_admin_and_delete_admin_but_not_self_role_change(): void
    {
        $sa = $this->make('super_admin');

        $this->actingAs($sa)->post(route('user.store'), [
            'name' => 'Adm', 'username' => 'adm_new', 'password' => 'secret123', 'role' => 'admin',
        ])->assertRedirect(route('user.index'));
        $this->assertDatabaseHas('users', ['username' => 'adm_new', 'role' => 'admin']);

        $this->actingAs($sa)->put(route('user.update', $sa), [
            'name' => $sa->name, 'username' => $sa->username, 'role' => 'admin',
        ])->assertSessionHas('error');
        $this->assertSame('super_admin', $sa->fresh()->role);

        $this->actingAs($sa)->delete(route('user.destroy', User::where('username', 'adm_new')->first()))->assertRedirect();
        $this->assertDatabaseMissing('users', ['username' => 'adm_new']);
    }

    public function test_backup_settings_validated_and_saved(): void
    {
        $sa = $this->make('super_admin');

        $this->actingAs($sa)->put(route('super-admin.backup-settings'), ['recipient' => 'bukan-email'])->assertSessionHasErrors('recipient');
        $this->actingAs($sa)->put(route('super-admin.backup-settings'), ['recipient' => 'Tujuan@Example.com', 'scheduled_enabled' => '0'])->assertSessionHas('success');

        $this->assertDatabaseHas('app_settings', ['key' => 'backup.recipient', 'value' => 'tujuan@example.com']);
        $this->assertDatabaseHas('app_settings', ['key' => 'backup.scheduled_enabled', 'value' => '0']);
    }

    public function test_backup_command_dumps_zips_and_emails_sqlite(): void
    {
        Mail::fake();
        $db = storage_path('framework/testing/bk-src.sqlite');
        File::ensureDirectoryExists(dirname($db));
        @unlink($db);
        $pdo = new \PDO('sqlite:'.$db);
        $pdo->exec('create table t(id integer); insert into t values (1);');
        unset($pdo);

        config(['database.connections.bk' => ['driver' => 'sqlite', 'database' => $db, 'prefix' => '', 'foreign_key_constraints' => false], 'backup.connection' => 'bk']);

        $this->artisan('backup:database-email', ['--trigger' => 'manual'])->assertSuccessful();

        Mail::assertSent(DatabaseBackupMail::class, fn ($m) => $m->hasTo('simnelayan@gmail.com') && $m->attachmentPath !== null);
        $this->assertDatabaseHas('backup_logs', ['status' => 'success', 'recipient' => 'simnelayan@gmail.com', 'attached' => true]);

        File::deleteDirectory(storage_path('app/private/backups'));
        @unlink($db);
    }

    public function test_backup_failure_is_logged_without_throwing(): void
    {
        Mail::fake();
        config(['database.connections.bk' => ['driver' => 'sqlite', 'database' => '/nonexistent/x.sqlite'], 'backup.connection' => 'bk']);

        $this->artisan('backup:database-email')->assertFailed();

        Mail::assertNothingSent();
        $this->assertSame(1, BackupLog::where('status', 'failed')->count());
    }

    public function test_manual_backup_button_reports_failure_gracefully(): void
    {
        config(['database.connections.bk' => ['driver' => 'sqlite', 'database' => '/nonexistent/x.sqlite'], 'backup.connection' => 'bk']);

        $this->actingAs($this->make('super_admin'))->post(route('super-admin.backup'))->assertSessionHas('error');
    }

    public function test_backup_is_scheduled_biweekly(): void
    {
        $events = collect(app(\Illuminate\Console\Scheduling\Schedule::class)->events())
            ->filter(fn ($e) => str_contains($e->command, 'backup:database-email'));

        $this->assertCount(1, $events);
        $this->assertSame('0 1 * * 1', $events->first()->expression);
        $this->assertTrue(BackupLog::scheduledDue());
    }
}
