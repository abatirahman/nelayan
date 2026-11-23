<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeSuperAdmin extends Command
{
    protected $signature = 'user:make-super-admin {username : Username akun yang sudah ada}';

    protected $description = 'Promosikan akun yang sudah ada menjadi Super Admin (hanya via CLI server)';

    public function handle(): int
    {
        $user = User::where('username', $this->argument('username'))->first();

        if (! $user) {
            $this->error('User tidak ditemukan.');

            return self::FAILURE;
        }

        $user->role = User::ROLE_SUPER_ADMIN;
        $user->save();

        $this->info("{$user->username} sekarang Super Admin.");

        return self::SUCCESS;
    }
}
