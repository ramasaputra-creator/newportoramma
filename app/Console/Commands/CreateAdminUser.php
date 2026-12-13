<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

#[Signature('portfolio:create-admin', aliases: ['admin:create'])]
#[Description('Create a portfolio administrator account')]
class CreateAdminUser extends Command
{
    public function handle(): int
    {
        $email = Str::lower(trim((string) $this->ask('Administrator email')));
        $existingUser = User::query()->where('email', $email)->first();

        if ($existingUser) {
            if ($existingUser->is_admin) {
                $this->error('This account is already an administrator.');

                return self::FAILURE;
            }

            if (! $this->confirm('Promote this existing account to administrator?', false)) {
                return self::SUCCESS;
            }

            $existingUser->forceFill(['is_admin' => true])->save();
            $this->info('Administrator access granted.');

            return self::SUCCESS;
        }

        $attributes = [
            'name' => trim((string) $this->ask('Administrator name')),
            'email' => $email,
            'password' => $this->secret('Password (minimum 12 characters)'),
        ];
        $validator = Validator::make($attributes, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::create([
            'name' => $attributes['name'],
            'email' => $attributes['email'],
            'password' => $attributes['password'],
        ]);
        $user->forceFill(['is_admin' => true])->save();

        $this->info('Administrator account created.');

        return self::SUCCESS;
    }
}
