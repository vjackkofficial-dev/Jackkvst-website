<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class MakeAdmin extends Command
{
    protected $signature = 'app:make-admin {email} {--name=Admin} {--password= : Only for a new account; omit to be asked}';
    protected $description = 'Give an existing user admin access, or create a new admin account.';

    public function handle(): int
    {
        $email = strtolower(trim($this->argument('email')));
        $user = User::where('email', $email)->first();

        if (! $user) {
            $password = $this->option('password') ?: $this->secret('Password for the new admin (8+ characters)');
            if (strlen((string) $password) < 8) {
                $this->error('Password must be at least 8 characters.');

                return self::FAILURE;
            }
            $user = User::create(['name' => $this->option('name'), 'email' => $email, 'password' => $password]);
            $this->info("Created account {$email}.");
        }

        $user->forceFill(['is_admin' => true])->save();
        $this->info("{$email} is now an admin.");

        return self::SUCCESS;
    }
}
