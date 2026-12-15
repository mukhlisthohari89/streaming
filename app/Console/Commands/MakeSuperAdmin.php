<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeSuperAdmin extends Command
{
    protected $signature = 'tvkita:make-admin';

    protected $description = 'Create or promote a TVKITA Super Admin account';

    public function handle(): int
    {
        $name = $this->ask('Nama admin');
        $email = $this->ask('Email admin');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Format email tidak valid.');

            return self::FAILURE;
        }

        $password = $this->secret('Password (input tersembunyi)');
        $confirmation = $this->secret('Ulangi password');

        if (! is_string($password) || strlen($password) < 12 || $password !== $confirmation) {
            $this->error('Password harus cocok dan minimal 12 karakter.');

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $email]);
        $user->name = $name;
        $user->password = $password;
        $user->role = 'super_admin';
        $user->save();

        $this->info("Akun Super Admin siap: {$email}");

        return self::SUCCESS;
    }
}
