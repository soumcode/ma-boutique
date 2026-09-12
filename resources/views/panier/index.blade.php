@extends('layouts.app')

@section('title', 'Mon panier')

@section('content')
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700 dark:bg-green-900/30 dark:text-green-300">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="mb-4 rounded-md bg-red-50 p-4 text-sm text-red-700 dark:bg-red-900/30 dark:text-red-300">{{ session('error') }}</div>
        @endif

        @error('panier')
            <div class="mb-4 rounded-md bg-red-50 p-4 text-sm text-red-700 dark:bg-red-900/30 dark:text-red-300">{{ $message }}</div>
        @enderror

        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Mon panier</h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Les prix sont vérifiés depuis le catalogue.</p>
            </div>
            @if ($lignes->isNotEmpty())
                <form action="{{ route('panier.vider') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-500">Vider le panier</button>
                </form>
            @endif
        </div>

        @forelse ($lignes as $ligne)
            <article class="mb-4 flex flex-col gap-4 rounded-lg bg-white p-5 shadow sm:flex-row sm:items-center sm:justify-between dark:bg-gray-800">
                <div>
                    <h2 class="font-semibold text-gray-900 dark:text-gray-100">{{ $ligne['produit']->nom }}</h2>
                    <p class="mt-1 text-sm text-indigo-600 dark:text-indigo-400">{{ $ligne['produit']->prix_formate }} l’unité</p>
                </div>

                <div class="flex items-center gap-3">
                    <form action="{{ route('panier.modifier', $ligne['produit']) }}" method="POST" class="flex items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <label for="quantite-{{ $ligne['produit']->id }}" class="sr-only">Quantité pour {{ $ligne['produit']->nom }}</label>
                        <input id="quantite-{{ $ligne['produit']->id }}" name="quantite" type="number" min="1" max="99" value="{{ $ligne['quantite'] }}" class="w-20 rounded-md border-gray-300 text-sm shadow-sm dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                        <button type="submit" class="text-sm font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">Mettre à jour</button>
                    </form>
                    <form action="{{ route('panier.supprimer', $ligne['produit']) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-500">Retirer</button>
                    </form>
                </div>

                <p class="font-semibold text-gray-900 dark:text-gray-100">{{ number_format($ligne['total_en_centimes'] / 100, 2, ',', ' ') }} FCFA</p>
            </article>
        @empty
            <div class="rounded-lg bg-white p-6 text-gray-600 shadow dark:bg-gray-800 dark:text-gray-400">
                Votre panier est vide. <a href="{{ route('produits.index') }}" class="font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">Voir les produits</a>
            </div>
        @endforelse

        @if ($lignes->isNotEmpty())
            <div class="mt-6 flex items-center justify-between rounded-lg bg-gray-900 p-5 text-white dark:bg-gray-100 dark:text-gray-900">
                <span class="text-lg font-semibold">Total</span>
                <span class="text-xl font-bold">{{ number_format($totalEnCentimes / 100, 2, ',', ' ') }} FCFA</span>
            </div>
        @endif
    </div>
@endsection
