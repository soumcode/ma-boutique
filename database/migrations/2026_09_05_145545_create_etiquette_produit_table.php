<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('etiquette_produit', function (Blueprint $table) {
            $table->foreignId('produit_id')
                ->constrained('produits')
                ->cascadeOnDelete();

            $table->foreignId('etiquette_id')
                ->constrained('etiquettes')
                ->cascadeOnDelete();

            $table->primary(['produit_id', 'etiquette_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('etiquette_produit');
    }
};
