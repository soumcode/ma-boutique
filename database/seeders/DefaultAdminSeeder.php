<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DefaultAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = (string) config('default_admin.email');
        $password = config('default_admin.password');
        $admin = User::firstOrNew(['email' => $email]);
        $isNewAdmin = ! $admin->exists;

        $admin->forceFill([
            'name' => (string) config('default_admin.name'),
            'role' => 'admin',
        ]);

        if ($isNewAdmin) {
            $plainTextPassword = is_string($password) && $password !== ''
                ? $password
                : Str::password(32);

            $admin->forceFill([
                'password' => Hash::make($plainTextPassword),
            ]);
        }

        $admin->save();

        if ($isNewAdmin && (! is_string($password) || $password === '')) {
            $this->command?->warn('Administrateur créé pour '.$email.'. Mot de passe temporaire : '.$plainTextPassword);
        }
    }
}
