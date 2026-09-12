<?php

namespace App\Http\Controllers;

use App\Http\Requests\AjouterAuPanierRequest;
use App\Http\Requests\ModifierPanierRequest;
use App\Models\Produit;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

class PanierController extends Controller
{
    private const QUANTITE_MAXIMALE_PAR_PRODUIT = 99;

    private const NOMBRE_MAXIMAL_DE_PRODUITS = 50;

    public function index(): View
    {
        $panier = $this->panier();
        $produits = Produit::query()
            ->whereKey(array_keys($panier))
            ->get()
            ->keyBy('id');

        $lignes = collect($panier)
            ->map(function (int $quantite, int|string $produitId) use ($produits): ?array {
                $produit = $produits->get($produitId);

                if (! $produit instanceof Produit) {
                    return null;
                }

                $prixUnitaireEnCentimes = (int) round((float) $produit->prix * 100);

                return [
                    'produit' => $produit,
                    'quantite' => $quantite,
                    'total_en_centimes' => $prixUnitaireEnCentimes * $quantite,
                ];
            })
            ->filter()
            ->values();

        $panierValide = $lignes
            ->mapWithKeys(fn (array $ligne): array => [$ligne['produit']->id => $ligne['quantite']])
            ->all();

        if ($panierValide !== $panier) {
            session()->put('panier', $panierValide);
        }

        return view('panier.index', [
            'lignes' => $lignes,
            'totalEnCentimes' => $lignes->sum('total_en_centimes'),
        ]);
    }

    public function ajouter(AjouterAuPanierRequest $request, Produit $produit): RedirectResponse
    {
        $panier = $this->panier();

        if (! array_key_exists($produit->id, $panier) && count($panier) >= self::NOMBRE_MAXIMAL_DE_PRODUITS) {
            throw ValidationException::withMessages([
                'panier' => 'Votre panier ne peut pas contenir plus de '.self::NOMBRE_MAXIMAL_DE_PRODUITS.' produits différents.',
            ]);
        }

        $quantiteDemandee = $request->integer('quantite', 1);
        $panier[$produit->id] = min(
            ($panier[$produit->id] ?? 0) + $quantiteDemandee,
            self::QUANTITE_MAXIMALE_PAR_PRODUIT,
        );

        session()->put('panier', $panier);

        return redirect()
            ->route('panier.index')
            ->with('success', 'Produit ajouté au panier.');
    }

    public function modifier(ModifierPanierRequest $request, Produit $produit): RedirectResponse
    {
        $panier = $this->panier();

        if (! array_key_exists($produit->id, $panier)) {
            return redirect()
                ->route('panier.index')
                ->with('error', 'Ce produit ne fait plus partie de votre panier.');
        }

        $panier[$produit->id] = $request->integer('quantite');
        session()->put('panier', $panier);

        return redirect()
            ->route('panier.index')
            ->with('success', 'Quantité mise à jour.');
    }

    public function supprimer(Produit $produit): RedirectResponse
    {
        $panier = $this->panier();
        unset($panier[$produit->id]);
        session()->put('panier', $panier);

        return redirect()
            ->route('panier.index')
            ->with('success', 'Produit retiré du panier.');
    }

    public function vider(): RedirectResponse
    {
        session()->forget('panier');

        return redirect()
            ->route('panier.index')
            ->with('success', 'Panier vidé.');
    }

    /**
     * @return array<int, int>
     */
    private function panier(): array
    {
        return collect(session()->get('panier', []))
            ->filter(fn (mixed $quantite, int|string $produitId): bool => filter_var($produitId, FILTER_VALIDATE_INT) !== false
                && filter_var($quantite, FILTER_VALIDATE_INT) !== false
                && (int) $quantite >= 1
                && (int) $quantite <= self::QUANTITE_MAXIMALE_PAR_PRODUIT)
            ->mapWithKeys(fn (mixed $quantite, int|string $produitId): array => [(int) $produitId => (int) $quantite])
            ->all();
    }
}
