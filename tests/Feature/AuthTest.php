<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_utilisateur_est_authentifie(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $this->assertAuthenticated();
    }

    public function test_utilisateur_est_un_invite(): void
    {
        $this->assertGuest();
    }

    public function test_utilisateur_connecte_peut_acceder_au_profil(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = $this->get('/profil');

        $response->assertStatus(200);
    }

    public function test_utilisateur_non_connecte_est_redirige(): void
    {
        $response = $this->get('/profil');

        $response->assertRedirect('/login');
    }

    public function test_bon_utilisateur_est_authentifie(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $this->assertAuthenticatedAs($user);
    }
}
