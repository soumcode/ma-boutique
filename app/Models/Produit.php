<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;

class Produit extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'nom',
        'prix',
        'categorie_id',
        'description',
        'image',
    ];

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    public function etiquettes(): BelongsToMany
    {
        return $this->belongsToMany(Etiquette::class);
    }

    public function scopeCher(Builder $query): Builder
    {
        return $query->where('prix', '>', 100000);
    }

    public function scopeRecent(Builder $query): Builder
    {
        return $query->latest();
    }

    public function scopePrixMinimum(Builder $query, float $prix): Builder
    {
        return $query->where('prix', '>=', $prix);
    }

    public function scopeEntrePrix(Builder $query, float $minimum, float $maximum): Builder
    {
        return $query->whereBetween('prix', [$minimum, $maximum]);
    }

    public function scopePrixMaximum(Builder $query, float $maximum): Builder
    {
        return $query->where('prix', '<=', $maximum);
    }

    protected function nom(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => ucwords($value),
            set: fn ($value) => trim($value),
        );
    }

    protected function prixFormate(): Attribute
    {
        return Attribute::make(
            get: fn () => number_format((float) $this->prix, ((float) $this->prix == floor((float) $this->prix) ? 0 : 2), ',', ' ').' FCFA',
        );
    }

    #[\Override]
    protected function casts(): array
    {
        return [
            'prix' => 'decimal:2',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProduitImage::class);
    }

    #[\Override]
    public static function booted(): void
    {
        static::creating(function (Produit $produit) {
            Log::info('Produit crée: '.$produit->nom);
        });

        static::updating(function (Produit $produit) {
            Log::info('Produit modifier: '.$produit->nom);
        });

        static::deleting(function (Produit $produit) {
            Log::info('Produit supprimé: '.$produit->nom);
        });
    }
}
