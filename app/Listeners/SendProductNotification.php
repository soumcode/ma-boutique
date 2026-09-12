<?php

namespace App\Listeners;

use App\Events\ProductCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendProductNotification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 30;

    public function handle(ProductCreated $event): void
    {
        Log::info('Notification de création de produit préparée.', [
            'produit_id' => $event->produit->getKey(),
            'user_id' => $event->user?->getKey(),
        ]);
    }
}
