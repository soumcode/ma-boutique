<?php

namespace App\Listeners;

use App\Events\ProductCreated;
use Illuminate\Support\Facades\Log;

class LogProductCreation
{
    public function __construct()
    {
        //
    }

    public function handle(ProductCreated $event): void
    {
        $produit = $event->produit;
        $user = $event->user;

        Log::info('Produit créé', [
            'produit' => $produit->nom,
            'prix' => $produit->prix,
            'utilisateur' => $user?->name ?? 'invité',
        ]);
    }
}
