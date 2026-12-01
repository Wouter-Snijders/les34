<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateFilamentUser extends Command
{
    protected $signature = 'app:create-user';

    protected $description = 'Create an App or Admin user';

    public function handle(): int
    {
        $panel = $this->choice(
            'Which panel should this user access?',
            ['app', 'admin']
        );

        $name = $this->ask('Name');
        $email = $this->ask('Email');
        $password = $this->secret('Password');

        if (User::where('email', $email)->exists()) {
            $this->error('This email address is already registered.');

            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'is_admin' => $panel === 'admin',
        ]);

        $this->info(ucfirst($panel) . ' user created successfully!');

        return self::SUCCESS;
    }
}
