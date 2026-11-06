<?php

namespace Tests\Feature;

use App\Models\Distribusi;
use App\Models\JenisBantuan;
use App\Models\Kelompok;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Monolog\Handler\TestHandler;
use Monolog\LogRecord;
use Tests\TestCase;

class AuditTrailTest extends TestCase
{
    use RefreshDatabase;

    private const IP = '10.20.30.40';

    private const USER_AGENT = 'AuditTrailTest/1.0';

    private TestHandler $handler;

    private Kelompok $kelompok;

    private JenisBantuan $jenisBantuan;

    protected function setUp(): void
    {
        parent::setUp();

        // Arahkan channel 'audit' ke TestHandler in-memory agar record dapat diperiksa.
        config(['logging.channels.audit' => [
            'driver' => 'monolog',
            'handler' => TestHandler::class,
            'level' => 'info',
        ]]);

        $this->handler = Log::channel('audit')->getLogger()->getHandlers()[0];

        $this->kelompok = Kelompok::create([
            'no_register' => 'REG-001',
            'nama_kelompok' => 'Kelompok Bahari',
            'jenis_kelompok' => 'Nelayan',
            'status' => 'Aktif',
        ]);

        $this->jenisBantuan = JenisBantuan::create(['nama_bantuan' => 'Jaring Insang', 'satuan' => 'Unit']);

        $this->withServerVariables(['REMOTE_ADDR' => self::IP])
            ->withHeader('User-Agent', self::USER_AGENT);
    }

    private function user(string $role = 'petugas'): User
    {
        return User::factory()->create(['username' => "{$role}_audit", 'role' => $role]);
    }

    private function makeDistribusi(array $overrides = []): Distribusi
    {
        return Distribusi::create(array_merge([
            'kelompok_id' => $this->kelompok->id,
            'jenis_bantuan_id' => $this->jenisBantuan->id,
            'jumlah' => 5,
            'asal_bantuan' => 'Provinsi',
            'tanggal' => '2026-03-10',
            'tahun' => 2026,
            'keterangan' => 'Awal',
        ], $overrides));
    }

    /**
     * @return array<int, LogRecord>
     */
    private function auditRecords(): array
    {
        return $this->handler->getRecords();
    }

    private function assertCommonPayload(array $context, User $user, string $action, int $entityId): void
    {
        $this->assertSame($user->id, $context['user_id']);
        $this->assertSame($user->username, $context['username']);
        $this->assertSame($user->role, $context['role']);
        $this->assertSame($action, $context['action']);
        $this->assertSame('Distribusi', $context['entity']);
        $this->assertSame($entityId, $context['entity_id']);
        $this->assertSame(self::IP, $context['ip_address']);
        $this->assertSame(self::USER_AGENT, $context['user_agent']);
        $this->assertArrayHasKey('old', $context['changes']);
        $this->assertArrayHasKey('new', $context['changes']);
        $this->assertNotFalse(\DateTimeImmutable::createFromFormat(DATE_ATOM, $context['timestamp']));
    }

    public function test_audit_channel_is_configured_as_separate_daily_log(): void
    {
        $config = require config_path('logging.php');

        $this->assertSame('daily', $config['channels']['audit']['driver']);
        $this->assertSame(storage_path('logs/audit.log'), $config['channels']['audit']['path']);
        $this->assertSame('info', $config['channels']['audit']['level']);
        $this->assertSame(90, $config['channels']['audit']['days']);
    }

    public function test_store_writes_create_audit_log(): void
    {
        $user = $this->user();

        $this->actingAs($user)->post(route('distribusi.store'), [
            'kelompok_id' => $this->kelompok->id,
            'jenis_bantuan_id' => $this->jenisBantuan->id,
            'jumlah' => 7,
            'kelengkapan' => ['Pelampung', ''],
            'asal_bantuan' => 'Kementerian',
            'tanggal' => '2026-04-01',
            'keterangan' => 'Penyaluran tahap 1',
        ])->assertRedirect(route('distribusi.index'));

        $distribusi = Distribusi::sole();
        $records = $this->auditRecords();

        $this->assertCount(1, $records);
        $this->assertSame('info', strtolower($records[0]->level->getName()));

        $context = $records[0]->context;
        $this->assertCommonPayload($context, $user, 'CREATE', $distribusi->id);
        $this->assertSame([], $context['changes']['old']);
        $this->assertSame(7, $context['changes']['new']['jumlah']);
        $this->assertSame('Kementerian', $context['changes']['new']['asal_bantuan']);
        $this->assertSame(['Pelampung'], $context['changes']['new']['kelengkapan']);
        $this->assertSame(2026, $context['changes']['new']['tahun']);
    }

    public function test_update_writes_update_audit_log_with_diff_only(): void
    {
        $user = $this->user();
        $distribusi = $this->makeDistribusi();

        $this->actingAs($user)->put(route('distribusi.update', $distribusi), [
            'kelompok_id' => $this->kelompok->id,
            'jenis_bantuan_id' => $this->jenisBantuan->id,
            'jumlah' => 12,
            'asal_bantuan' => 'Provinsi',
            'tanggal' => '2026-03-10',
            'keterangan' => 'Revisi',
        ])->assertRedirect(route('distribusi.index'));

        $records = $this->auditRecords();
        $this->assertCount(1, $records);

        $context = $records[0]->context;
        $this->assertCommonPayload($context, $user, 'UPDATE', $distribusi->id);
        $this->assertSame(['jumlah' => 5, 'keterangan' => 'Awal'], $context['changes']['old']);
        $this->assertSame(['jumlah' => 12, 'keterangan' => 'Revisi'], $context['changes']['new']);
        $this->assertArrayNotHasKey('updated_at', $context['changes']['new']);
    }

    public function test_update_without_changes_does_not_write_audit_log(): void
    {
        $distribusi = $this->makeDistribusi();

        $this->actingAs($this->user())->put(route('distribusi.update', $distribusi), [
            'kelompok_id' => $this->kelompok->id,
            'jenis_bantuan_id' => $this->jenisBantuan->id,
            'jumlah' => 5,
            'asal_bantuan' => 'Provinsi',
            'tanggal' => '2026-03-10',
            'keterangan' => 'Awal',
        ])->assertRedirect(route('distribusi.index'));

        $this->assertCount(0, $this->auditRecords());
    }

    public function test_destroy_writes_delete_audit_log_with_snapshot(): void
    {
        $admin = $this->user('admin');
        $distribusi = $this->makeDistribusi();

        $this->actingAs($admin)->delete(route('distribusi.destroy', $distribusi))
            ->assertRedirect(route('distribusi.index'));

        $this->assertDatabaseMissing('distribusis', ['id' => $distribusi->id]);

        $records = $this->auditRecords();
        $this->assertCount(1, $records);

        $context = $records[0]->context;
        $this->assertCommonPayload($context, $admin, 'DELETE', $distribusi->id);
        $this->assertSame([], $context['changes']['new']);
        $this->assertSame($distribusi->id, $context['changes']['old']['id']);
        $this->assertSame(5, $context['changes']['old']['jumlah']);
        $this->assertSame('Awal', $context['changes']['old']['keterangan']);
    }

    public function test_failed_validation_does_not_write_audit_log(): void
    {
        $this->actingAs($this->user())->post(route('distribusi.store'), [])
            ->assertSessionHasErrors(['kelompok_id', 'jenis_bantuan_id', 'jumlah']);

        $this->assertCount(0, $this->auditRecords());
    }

    public function test_audit_logger_strips_credentials_recursively(): void
    {
        $this->actingAs($this->user());

        AuditLogger::log('update', 'User', 1, [
            'name' => 'Lama',
            'password' => 'secret-old',
            'remember_token' => 'abc',
        ], [
            'name' => 'Baru',
            'Password' => 'secret-new',
            'meta' => ['api_token' => 'xyz', 'note' => 'ok'],
        ]);

        $context = $this->auditRecords()[0]->context;

        $this->assertSame('UPDATE', $context['action']);
        $this->assertSame(['name' => 'Lama'], $context['changes']['old']);
        $this->assertSame(['name' => 'Baru', 'meta' => ['note' => 'ok']], $context['changes']['new']);
        $this->assertStringNotContainsString('secret', json_encode($context));
    }

    public function test_audit_logger_rejects_unknown_action(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        AuditLogger::log('PURGE', 'Distribusi', 1);
    }
}
