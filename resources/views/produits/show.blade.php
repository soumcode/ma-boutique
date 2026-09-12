@extends('layouts.app')

@section('title', 'Détails du produit')

@section('content')
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
            @if ($produit->image)
                <img src="{{ asset('storage/'.$produit->image) }}" alt="Image de {{ $produit->nom }}" class="h-72 w-full object-cover">
            @endif
            <div class="space-y-5 p-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">{{ $produit->nom }}</h1>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $produit->categorie?->nom ?? 'Sans catégorie' }}</p>
                    </div>
                    <p class="text-lg font-semibold text-indigo-600 dark:text-indigo-400">{{ $produit->prix_formate }}</p>
                </div>

                @if ($produit->description)
                    <p class="text-gray-700 dark:text-gray-300">{{ $produit->description }}</p>
                @endif

                <form action="{{ route('panier.ajouter', $produit) }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Ajouter au panier</button>
                </form>

                <div>
                    <h2 class="text-sm font-medium text-gray-700 dark:text-gray-300">Étiquettes</h2>
                    @if ($produit->etiquettes->isEmpty())
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Aucune étiquette</p>
                    @else
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ($produit->etiquettes as $etiquette)
                                <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-medium text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300">{{ $etiquette->nom }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <a href="{{ route('produits.index') }}" class="inline-flex text-sm text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">Retour aux produits</a>
            </div>
        </div>
    </div>
@endsection
