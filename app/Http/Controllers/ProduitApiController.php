<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProduitResource;
use App\Models\Produit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class ProduitApiController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $produits = Produit::with(['categorie', 'etiquettes'])->paginate(10);

        return ProduitResource::collection($produits);
    }

    public function show(Produit $produit): ProduitResource
    {
        return new ProduitResource($produit->load(['categorie', 'etiquettes']));
    }

    public function store(Request $request): ProduitResource
    {
        $this->authorize('create', Produit::class);

        $validated = $request->validate([
            'nom' => ['required', 'string', 'min:3'],
            'prix' => ['required', 'numeric', 'min:1'],
            'categorie_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:5000'],
            'etiquettes' => ['nullable', 'array'],
            'etiquettes.*' => ['integer', 'exists:etiquettes,id'],
        ]);
        $etiquettes = $validated['etiquettes'] ?? [];
        unset($validated['etiquettes']);

        $produit = Produit::create($validated);

        $produit->etiquettes()->sync($etiquettes);

        return new ProduitResource($produit->load(['categorie', 'etiquettes']));
    }

    public function update(Request $request, Produit $produit): ProduitResource
    {
        $this->authorize('update', $produit);

        $validated = $request->validate([
            'nom' => ['sometimes', 'string', 'min:3'],
            'prix' => ['sometimes', 'numeric', 'min:1'],
            'categorie_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:5000'],
            'etiquettes' => ['nullable', 'array'],
            'etiquettes.*' => ['integer', 'exists:etiquettes,id'],
        ]);
        $etiquettesProvided = array_key_exists('etiquettes', $validated);
        $etiquettes = $validated['etiquettes'] ?? [];
        unset($validated['etiquettes']);

        $produit->update($validated);

        if ($etiquettesProvided) {
            $produit->etiquettes()->sync($etiquettes);
        }

        return new ProduitResource($produit->fresh()->load(['categorie', 'etiquettes']));
    }

    public function destroy(Produit $produit): JsonResponse
    {
        $this->authorize('delete', $produit);

        if ($produit->image) {
            Storage::disk('public')->delete($produit->image);
        }

        $produit->delete();

        return response()->json([
            'message' => 'Produit supprimé avec succès',
        ]);
    }
}
