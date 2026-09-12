<?php

namespace Tests\Feature;

use App\Models\Categorie;
use App\Models\Etiquette;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ProduitRoutesTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_product_pages_render_products_with_and_without_a_category(): void
    {
        $categorie = Categorie::create(['nom' => 'Informatique']);
        Produit::create([
            'nom' => 'Souris',
            'prix' => 10000,
            'categorie_id' => $categorie->id,
        ]);
        Produit::create([
            'nom' => 'Clavier',
            'prix' => 15000,
        ]);

        $this->get(route('produits.index'))
            ->assertViewIs('produits.index')
            ->assertSeeText('Informatique')
            ->assertSeeText('Sans catégorie');

        $etiquette = Etiquette::create(['nom' => 'Promotion']);

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('produits.create'))
            ->assertViewIs('produits.create')
            ->assertViewHas('etiquettes', function ($etiquettes) use ($etiquette): bool {
                return $etiquettes->contains($etiquette);
            });
    }

    public function test_product_submission_creates_the_product_and_redirects_to_the_index(): void
    {
        $etiquette = Etiquette::create(['nom' => 'Promotion']);

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('produits.store'), [
                'nom' => 'Clavier',
                'prix' => 15000,
                'etiquettes' => [$etiquette->id],
            ])
            ->assertRedirectToRoute('produits.index');

        $this->assertDatabaseHas('produits', [
            'nom' => 'Clavier',
            'prix' => 15000,
        ]);
        $this->assertDatabaseHas('etiquette_produit', [
            'etiquette_id' => $etiquette->id,
        ]);
    }

    public function test_product_prices_keep_decimal_precision_and_the_image_field_uses_the_expected_name(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('produits.create'))
            ->assertSee('name="image"', false);

        Produit::create([
            'nom' => 'Clavier mécanique',
            'prix' => 15000.5,
        ]);

        $this->assertDatabaseHas('produits', [
            'nom' => 'Clavier mécanique',
            'prix' => '15000.50',
        ]);

        $produit = Produit::first();
        $this->assertSame('15 000,50 FCFA', $produit->prix_formate);
    }

    public function test_product_show_page_uses_the_product_route_binding(): void
    {
        $produit = Produit::create([
            'nom' => 'Clavier',
            'prix' => 15000,
        ]);

        $this->get(route('produits.show', $produit))
            ->assertViewIs('produits.show')
            ->assertViewHas('produit', $produit)
            ->assertSeeText('Clavier')
            ->assertSeeText('Sans catégorie');
    }

    public function test_product_update_redirects_to_the_products_index(): void
    {
        $produit = Produit::create([
            'nom' => 'Clavier',
            'prix' => 15000,
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('produits.update', $produit), [
                'nom' => 'Clavier mécanique',
                'prix' => 25000,
            ])
            ->assertRedirectToRoute('produits.index');

        $this->assertDatabaseHas('produits', [
            'id' => $produit->id,
            'nom' => 'Clavier mécanique',
            'prix' => '25000.00',
        ]);
    }

    public function test_only_an_admin_sees_product_management_actions(): void
    {
        $produit = Produit::create([
            'nom' => 'Clavier',
            'prix' => 15000,
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('produits.index'))
            ->assertDontSee(route('produits.create'))
            ->assertDontSee(route('produits.edit', $produit));

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('produits.index'))
            ->assertSee(route('produits.create'))
            ->assertSee(route('produits.edit', $produit));
    }

    public function test_product_deletion_redirects_to_the_products_index(): void
    {
        $produit = Produit::create([
            'nom' => 'Clavier',
            'prix' => 15000,
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->delete(route('produits.destroy', $produit))
            ->assertRedirectToRoute('produits.index');
    }

    public function test_unauthenticated_product_deletion_redirects_to_login(): void
    {
        $produit = Produit::create([
            'nom' => 'Clavier',
            'prix' => 15000,
        ]);

        $this->delete(route('produits.destroy', $produit))
            ->assertRedirectToRoute('login');
    }

    public function test_unauthenticated_product_creation_redirects_to_login(): void
    {
        $this->get(route('produits.create'))
            ->assertRedirectToRoute('login');

        $this->post(route('produits.store'), [
            'nom' => 'Produit non autorisé',
            'prix' => 1000,
        ])->assertRedirectToRoute('login');

        $this->assertDatabaseMissing('produits', [
            'nom' => 'Produit non autorisé',
        ]);
    }

    public function test_standard_user_cannot_manage_products(): void
    {
        $produit = Produit::create([
            'nom' => 'Clavier',
            'prix' => 15000,
        ]);

        $this->actingAs(User::factory()->create())
            ->post(route('produits.store'), [
                'nom' => 'Produit non autorisé',
                'prix' => 1000,
            ])
            ->assertForbidden();

        $this->actingAs(User::factory()->create())
            ->put(route('produits.update', $produit), [
                'nom' => 'Produit modifié',
                'prix' => 1000,
            ])
            ->assertForbidden();

        $this->actingAs(User::factory()->create())
            ->delete(route('produits.destroy', $produit))
            ->assertForbidden();
    }
}
