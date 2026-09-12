<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Etiquette extends Model
{
    protected $fillable = [
        'nom',
    ];

    public function produits(): BelongsToMany
    {
        return $this->belongsToMany(Produit::class);
    }
}
