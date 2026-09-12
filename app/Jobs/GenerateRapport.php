<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Throwable;

class GenerateReport implements ShouldQueue
{
    use Queueable;

    public $tries = 3;

    public $timeout = 120;

    public $backoff = 10;

    public function handle(): void
    {
        // Génération du rapport

        Log::info('Rapport généré avec succès');
    }

    public function failed(Throwable $exception): void
    {
        Log::error('Impossible de générer le rapport', [
            'error' => $exception->getMessage(),
        ]);
    }
}
