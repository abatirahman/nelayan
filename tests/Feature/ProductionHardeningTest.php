<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Kelompok;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use LogicException;
use Tests\TestCase;

class ProductionHardeningTest extends TestCase
{
    use RefreshDatabase;

    private function makeLog(string $createdAt): AuditLog
    {
        $log = AuditLog::create([
            'action' => 'CREATE', 'entity' => 'X', 'entity_id' => '1', 'description' => 'd',
        ]);
        AuditLog::query()->whereKey($log->id)->toBase()->update(['created_at' => $createdAt]);

        return $log;
    }

    public function test_audit_log_cannot_be_updated_or_deleted(): void
    {
        $log = $this->makeLog(now());

        try {
            $log->update(['description' => 'tamper']);
            $this->fail('update harus ditolak');
        } catch (LogicException) {
        }

        $this->expectException(LogicException::class);
        $log->delete();
    }

    public function test_archive_command_exports_and_purges_old_logs_only(): void
    {
        $old = $this->makeLog(now()->subDays(400));
        $new = $this->makeLog(now()->subDays(10));

        $this->artisan('audit:archive', ['--days' => 365])->assertSuccessful();

        $this->assertDatabaseMissing('audit_logs', ['id' => $old->id]);
        $this->assertDatabaseHas('audit_logs', ['id' => $new->id]);
        $this->assertNotEmpty(glob(storage_path('app/private/audit-archives/*.jsonl.gz')));

        File::deleteDirectory(storage_path('app/private/audit-archives'));
    }

    public function test_petugas_cannot_delete_kelompok(): void
    {
        $petugas = User::factory()->create(['username' => 'petugas_h', 'role' => 'petugas']);
        $kelompok = Kelompok::create([
            'no_register' => 'R1', 'nama_kelompok' => 'K', 'jenis_kelompok' => 'Nelayan', 'status' => 'Aktif',
        ]);

        $this->actingAs($petugas)->delete(route('kelompok.destroy', $kelompok))->assertForbidden();
        $this->assertDatabaseHas('kelompoks', ['id' => $kelompok->id]);
    }

    public function test_security_headers_present(): void
    {
        $this->get('/login')
            ->assertHeader('X-Frame-Options')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy');
    }
}
