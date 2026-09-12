@extends('layouts.app')

@section('title', 'Liste des produits')

@section('content')
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700 dark:bg-green-900/30 dark:text-green-300">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="mb-4 rounded-md bg-red-50 p-4 text-sm text-red-700 dark:bg-red-900/30 dark:text-red-300">{{ session('error') }}</div>
        @endif

        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Liste des produits</h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $produits->total() }} produit(s)</p>
            </div>
            @can('admin')
                <a href="{{ route('produits.create') }}" class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Ajouter un produit</a>
            @endcan
        </div>

        <form action="{{ route('produits.index') }}" method="GET" class="mb-6 grid gap-3 rounded-lg bg-white p-4 shadow sm:grid-cols-[1fr_auto_auto] dark:bg-gray-800">
            <input type="search" name="search" placeholder="Rechercher un produit..." value="{{ request('search') }}" class="rounded-md border-gray-300 shadow-sm dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
            <select name="categorie_id" class="rounded-md border-gray-300 shadow-sm dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                <option value="">Toutes les catégories</option>
                @foreach ($categories as $categorie)
                    <option value="{{ $categorie->id }}" @selected(request('categorie_id') == $categorie->id)>{{ $categorie->nom }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700 dark:bg-gray-200 dark:text-gray-900 dark:hover:bg-white">Rechercher</button>
        </form>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($produits as $produit)
                <article class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    @if ($produit->image)
                        <img src="{{ asset('storage/'.$produit->image) }}" alt="Image de {{ $produit->nom }}" class="h-48 w-full object-cover">
                    @else
                        <div class="flex h-48 items-center justify-center bg-gray-100 text-sm text-gray-500 dark:bg-gray-700 dark:text-gray-400">Aucune image</div>
                    @endif
                    <div class="space-y-3 p-5">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $produit->nom }}</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $produit->categorie?->nom ?? 'Sans catégorie' }}</p>
                        </div>
                        <p class="font-medium text-indigo-600 dark:text-indigo-400">{{ $produit->prix_formate }}</p>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('produits.show', $produit) }}" class="text-sm text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-100">Voir</a>
                            <form action="{{ route('panier.ajouter', $produit) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-sm font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">Ajouter au panier</button>
                            </form>
                            @can('update', $produit)
                                <a href="{{ route('produits.edit', $produit) }}" class="text-sm text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">Modifier</a>
                            @endcan
                            @can('delete', $produit)
                                <form action="{{ route('produits.destroy', $produit) }}" method="POST" class="ml-auto">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-red-600 hover:text-red-500" onclick="return confirm('Supprimer ce produit ?')">Supprimer</button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </article>
            @empty
                <p class="rounded-lg bg-white p-6 text-gray-600 shadow dark:bg-gray-800 dark:text-gray-400 md:col-span-2 lg:col-span-3">Aucun produit trouvé.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $produits->links() }}</div>
    </div>
@endsection
