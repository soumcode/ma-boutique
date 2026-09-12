<?php

namespace App\Http\Controllers;

use App\Events\ProductCreated;
use App\Http\Requests\StoreProduitRequest;
use App\Http\Requests\UpdateProduitRequest;
use App\Jobs\TestJob;
use App\Models\Categorie;
use App\Models\Etiquette;
use App\Models\Produit;
use App\Notifications\ProductCreatedNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProduitController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Categorie::all();

        $produits = Produit::query()
            ->with('categorie', 'etiquettes')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('nom', 'like', '%'.$request->string('search')->toString().'%');
            })
            ->when($request->filled('categorie_id'), function ($query) use ($request) {
                $query->where('categorie_id', $request->integer('categorie_id'));
            })
            ->paginate(10)
            ->withQueryString();

        return view('produits.index', compact('produits', 'categories'));
    }

    public function create(): View
    {
        $categories = Categorie::all();

        $etiquettes = Etiquette::all();

        return view('produits.create', [
            'categories' => $categories,
            'etiquettes' => $etiquettes,
        ]);
    }

    public function store(StoreProduitRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $etiquettes = $validated['etiquettes'] ?? [];

        unset($validated['etiquettes']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request
                ->file('image')
                ->store('images/produits', 'public');
        }

        $produit = Produit::create($validated);

        $produit->etiquettes()->sync($etiquettes);

        $user = auth()->user();

        if ($user) {
            $user->notify(
                new ProductCreatedNotification($produit)
            );
        }

        ProductCreated::dispatch($produit, $user);

        return redirect()
            ->route('produits.index')
            ->with('success', 'Produit ajouté avec succès');
    }

    public function show(Produit $produit): View
    {
        $produit->load('categorie', 'etiquettes');

        return view('produits.show', [
            'produit' => $produit,
        ]);
    }

    public function edit(Produit $produit): View
    {
        $categories = Categorie::all();

        $etiquettes = Etiquette::all();

        return view('produits.edit', [
            'produit' => $produit,
            'categories' => $categories,
            'etiquettes' => $etiquettes,
        ]);
    }

    public function update(
        UpdateProduitRequest $request,
        Produit $produit
    ): RedirectResponse {
        $this->authorize('update', $produit);

        $validated = $request->validated();

        $etiquettes = $validated['etiquettes'] ?? [];

        unset($validated['etiquettes']);

        if ($request->hasFile('image')) {

            if ($produit->image) {
                Storage::disk('public')->delete($produit->image);
            }

            $validated['image'] = $request
                ->file('image')
                ->store('images/produits', 'public');
        }

        $produit->update($validated);

        $produit->etiquettes()->sync($etiquettes);

        return redirect()
            ->route('produits.index')
            ->with('success', 'Produit modifié avec succès !');
    }

    public function destroy(Produit $produit): RedirectResponse
    {
        $this->authorize('delete', $produit);

        if ($produit->image) {
            Storage::disk('public')->delete($produit->image);
        }

        $produit->delete();

        return redirect()
            ->route('produits.index')
            ->with('success', 'Produit supprimé avec succès !');
    }

    public function test()
    {
        TestJob::dispatch();

        return 'Job envoyé';
    }
}
