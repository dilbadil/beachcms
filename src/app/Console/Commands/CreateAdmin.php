<?php

namespace App\Console\Commands;

use App\Models\User;
use App\UserRole;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

#[Signature('beachcms:admin {email} {--name=}')]
#[Description('Create the initial Admin account using a hidden password prompt')]
class CreateAdmin extends Command
{
    public function handle(): int
    {
        if (User::query()->where('role', UserRole::Admin->value)->exists()) {
            $this->error('An Admin already exists. Use user management to create another.');

            return self::FAILURE;
        }

        $name = $this->option('name') ?: $this->ask('Name');
        $email = mb_strtolower(trim((string) $this->argument('email')));
        $password = $this->secret('Password (at least 12 characters)', false);
        $confirmation = $this->secret('Confirm password', false);
        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password, 'password_confirmation' => $confirmation],
            ['name' => ['required', 'string', 'max:255'], 'email' => ['required', 'email', 'max:255', 'unique:users,email'], 'password' => ['required', 'string', 'min:12', 'confirmed']],
        );

        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        $created = DB::transaction(function () use ($name, $email, $password): bool {
            if (User::query()->where('role', UserRole::Admin->value)->lockForUpdate()->exists()) {
                return false;
            }

            User::create(['name' => $name, 'email' => $email, 'password' => $password, 'role' => UserRole::Admin]);

            return true;
        }, 3);

        if (! $created) {
            $this->error('An Admin already exists.');

            return self::FAILURE;
        }

        $this->info('Initial Admin created.');

        return self::SUCCESS;
    }
}
