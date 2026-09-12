<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use Tests\TestCase;

class ProduitTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_page_produits_fonctionne(): void
    {
        $response = $this->get('/produits');

        $response->assertStatus(200);
    }

    public function test_creation_produit(): void
    {
        $response = $this->actingAs(User::factory()->admin()->create())
            ->post('/produits', [
                'nom' => 'Ordinateur',
                'prix' => 500000,
            ]);

        $response->assertRedirectToRoute('produits.index');

        $this->assertDatabaseHas('produits', [
            'nom' => 'Ordinateur',
            'prix' => 500000,
        ]);
    }

    public function test_utilisateur_est_connect(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = $this->get('/profile');

        $response->assertStatus(200);
    }

    public function test_paiment_reussi(): void
    {
        $mock = $this->mock(PaymentService::class, function (MockInterface $mock): void {
            $mock->shouldReceive('pay')
                ->once()
                ->with(50000)
                ->andReturn(true);
        });

        $resultat = $mock->pay(50000);

        $this->assertTrue($resultat);
    }
}
