<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use Throwable;

class AuditLogger
{
    public const CHANNEL = 'audit';

    public const ACTIONS = ['CREATE', 'UPDATE', 'DELETE'];

    /**
     * Kunci yang tidak boleh pernah tercatat di audit log (credential / secret).
     * Pencocokan bersifat case-insensitive dan berlaku rekursif.
     */
    private const SENSITIVE_KEYS = [
        'password',
        'password_confirmation',
        'current_password',
        'remember_token',
        'token',
        'api_token',
        'access_token',
        'refresh_token',
        'secret',
        'api_key',
        'two_factor_secret',
        'two_factor_recovery_codes',
        '_token',
    ];

    /**
     * Catat event mutasi data ke channel log 'audit'.
     *
     * @param  array<string, mixed>  $oldValues
     * @param  array<string, mixed>  $newValues
     */
    public static function log(
        string $action,
        string $entity,
        int|string $entityId,
        array $oldValues = [],
        array $newValues = [],
    ): void {
        $action = strtoupper($action);

        if (! in_array($action, self::ACTIONS, true)) {
            throw new InvalidArgumentException("Aksi audit tidak valid: {$action}");
        }

        $user = Auth::user();
        $request = request();

        $payload = [
            'user_id' => $user?->getAuthIdentifier(),
            'username' => $user?->username,
            'role' => $user?->role,
            'action' => $action,
            'entity' => $entity,
            'entity_id' => $entityId,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'changes' => [
                'old' => self::sanitize($oldValues),
                'new' => self::sanitize($newValues),
            ],
            'timestamp' => now()->toIso8601String(),
        ];

        try {
            Log::channel(self::CHANNEL)->info("audit.{$action}.{$entity}", $payload);
        } catch (Throwable $e) {
            // Kegagalan menulis audit log tidak boleh menggagalkan transaksi yang
            // sudah ter-commit, tetapi harus tetap terlihat di log aplikasi utama.
            report($e);
        }
    }

    /**
     * Hapus kunci sensitif secara rekursif.
     *
     * @param  array<array-key, mixed>  $values
     * @return array<array-key, mixed>
     */
    private static function sanitize(array $values): array
    {
        $sanitized = [];

        foreach ($values as $key => $value) {
            if (is_string($key) && in_array(strtolower($key), self::SENSITIVE_KEYS, true)) {
                continue;
            }

            $sanitized[$key] = is_array($value) ? self::sanitize($value) : $value;
        }

        return $sanitized;
    }
}
