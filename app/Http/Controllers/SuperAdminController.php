<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\AuditLog;
use App\Models\BackupLog;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\DatabaseBackupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class SuperAdminController extends Controller
{
    /**
     * Defense-in-depth: rute sudah dilindungi `role:super_admin`.
     */
    private function ensureSuperAdmin(): void
    {
        if (! Auth::user()?->isSuperAdmin()) {
            abort(403, 'Akses ditolak: khusus Super Admin.');
        }
    }

    public function dashboard()
    {
        $this->ensureSuperAdmin();

        $roleCounts = User::query()->selectRaw('role, count(*) as total')->groupBy('role')->pluck('total', 'role');

        return view('super_admin.dashboard', [
            'roleCounts' => $roleCounts,
            'totalUsers' => $roleCounts->sum(),
            'totalAudit' => AuditLog::count(),
            'recentAudit' => AuditLog::latest()->latest('id')->take(8)->get(),
            'backups' => BackupLog::with('user:id,name')->latest()->latest('id')->take(8)->get(),
            'lastSuccess' => BackupLog::where('status', 'success')->latest()->first(),
            'recipient' => DatabaseBackupService::recipient(),
            'scheduledEnabled' => DatabaseBackupService::scheduledEnabled(),
            'mailer' => config('mail.default'),
            'mailerIsReal' => ! in_array(config('mail.default'), ['log', 'array'], true),
        ]);
    }

    public function runBackup(Request $request)
    {
        $this->ensureSuperAdmin();

        $lock = Cache::lock('backup-database-running', 600);
        if (! $lock->get()) {
            return back()->with('error', 'Proses backup lain sedang berjalan. Coba lagi beberapa saat.');
        }

        try {
            @set_time_limit((int) config('backup.timeout') + 30);
            $log = app(DatabaseBackupService::class)->run('manual', Auth::id());
        } finally {
            $lock->release();
        }

        return $log->isSuccess()
            ? back()->with('success', "Backup berhasil dibuat dan dikirim ke {$log->recipient}.".($log->attached ? '' : ' (File terlalu besar, tidak dilampirkan.)'))
            : back()->with('error', 'Backup gagal: '.($log->error_message ?: 'kesalahan tidak diketahui').' Detail tercatat di log.');
    }

    public function updateBackupSettings(Request $request)
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'recipient' => ['required', 'string', 'max:255', 'email:rfc'],
            'scheduled_enabled' => ['nullable', 'boolean'],
        ]);

        $old = [
            'recipient' => DatabaseBackupService::recipient(),
            'scheduled_enabled' => DatabaseBackupService::scheduledEnabled(),
        ];
        $new = [
            'recipient' => strtolower(trim($validated['recipient'])),
            'scheduled_enabled' => $request->boolean('scheduled_enabled'),
        ];

        AppSetting::put(DatabaseBackupService::SETTING_RECIPIENT, $new['recipient']);
        AppSetting::put(DatabaseBackupService::SETTING_ENABLED, $new['scheduled_enabled'] ? '1' : '0');

        if ($old !== $new) {
            AuditLogger::log('UPDATE', 'BackupSetting', 'backup', $old, $new);
        }

        return back()->with('success', 'Konfigurasi backup berhasil disimpan.');
    }
}
