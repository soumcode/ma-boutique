<?php

namespace App\Events;

use App\Models\Produit;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProductCreated
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Produit $produit,
        public ?User $user
    ) {}
}
