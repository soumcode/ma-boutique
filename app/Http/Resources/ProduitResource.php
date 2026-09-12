<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProduitResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'prix' => $this->prix,
            'description' => $this->description,
            'image' => $this->image,
            'categorie' => $this->categorie ? [
                'id' => $this->categorie->id,
                'nom' => $this->categorie->nom,
            ] : null,
            'etiquettes' => $this->etiquettes ? $this->etiquettes->map(function ($etiquette) {
                return [
                    'id' => $etiquette->id,
                    'nom' => $etiquette->nom,
                ];
            }) : [],
        ];
    }
}
