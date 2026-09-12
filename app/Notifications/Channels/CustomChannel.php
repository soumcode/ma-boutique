<?php

namespace App\Notifications\Channels;

use Illuminate\Support\Facades\Log;

class CustomChannel
{
    public function send(object $notifiable, object $notification): void
    {
        $produit = $notification->produit;

        Log::info('Notification personnaliser', [
            'produit' => $produit->nom,
            'prix' => $produit->prix,
        ]);
    }
}
