<?php

namespace Tests\Feature;

use App\Models\Produit;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PanierControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_product_is_added_to_the_cart_without_accepting_a_client_price(): void
    {
        $produit = Produit::factory()->create(['nom' => 'Clavier', 'prix' => 15000]);

        $this->post(route('panier.ajouter', $produit), [
            'quantite' => 2,
            'prix' => 1,
        ])->assertRedirectToRoute('panier.index');

        $this->get(route('panier.index'))
            ->assertSeeText('30 000,00 FCFA')
            ->assertSessionHas('panier', [$produit->id => 2]);
    }

    public function test_cart_recalculates_the_total_using_the_current_catalogue_price(): void
    {
        $produit = Produit::factory()->create(['nom' => 'Écran', 'prix' => 10000]);

        $this->withSession(['panier' => [$produit->id => 2]]);
        $produit->update(['prix' => 12500]);

        $this->get(route('panier.index'))
            ->assertSeeText('25 000,00 FCFA');
    }

    public function test_cart_rejects_quantities_outside_the_allowed_range(): void
    {
        $produit = Produit::factory()->create();

        $this->post(route('panier.ajouter', $produit), ['quantite' => 100])
            ->assertSessionHasErrors(['quantite']);
    }

    public function test_cart_removes_a_product_that_is_no_longer_available(): void
    {
        $produit = Produit::factory()->create();
        $produit->delete();

        $this->withSession(['panier' => [$produit->id => 1]])
            ->get(route('panier.index'))
            ->assertSeeText('Votre panier est vide.')
            ->assertSessionHas('panier', []);
    }
}
