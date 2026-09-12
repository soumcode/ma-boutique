<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DefaultAdminSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DefaultAdminSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_seeder_creates_an_administrator_with_the_configured_credentials(): void
    {
        config()->set('default_admin.name', 'Administrateur');
        config()->set('default_admin.email', 'admin@example.test');
        config()->set('default_admin.password', 'MotDePasseSecurise123!');

        $this->seed(DefaultAdminSeeder::class);

        $admin = User::query()->where('email', 'admin@example.test')->firstOrFail();

        $this->assertSame('Administrateur', $admin->name);
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('MotDePasseSecurise123!', $admin->password));
    }

    public function test_user_role_cannot_be_set_through_mass_assignment(): void
    {
        $user = User::create([
            'name' => 'Utilisateur standard',
            'email' => 'user@example.test',
            'password' => 'MotDePasseSecurise123!',
            'role' => 'admin',
        ]);

        $this->assertSame('user', $user->role);
    }

    public function test_administrator_is_allowed_for_every_gate_ability(): void
    {
        $admin = User::factory()->admin()->create();

        $this->assertTrue(Gate::forUser($admin)->allows('unregistered-ability'));
    }

    public function test_standard_user_is_not_allowed_for_an_admin_ability(): void
    {
        $user = User::factory()->create();

        $this->assertFalse(Gate::forUser($user)->allows('manage-products'));
    }
}
