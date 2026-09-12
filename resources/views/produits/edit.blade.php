@extends('layouts.app')

@section('title', 'Modifier un produit')

@section('content')

    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Modifier le produit</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Mettez à jour les informations du produit.</p>
        </div>

        <form action="{{ route('produits.update', $produit) }}" method="POST" enctype="multipart/form-data" class="space-y-6 rounded-lg bg-white p-6 shadow dark:bg-gray-800">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="nom" value="Nom du produit" />
                <x-text-input id="nom" name="nom" type="text" class="mt-1 block w-full" value="{{ old('nom', $produit->nom) }}" required autofocus />
                <x-input-error :messages="$errors->get('nom')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="prix" value="Prix (FCFA)" />
                <x-text-input id="prix" name="prix" type="number" class="mt-1 block w-full" min="1" step="0.01" value="{{ old('prix', $produit->prix) }}" required />
                <x-input-error :messages="$errors->get('prix')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="categorie_id" value="Catégorie" />
                <select id="categorie_id" name="categorie_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                    <option value="">Sans catégorie</option>
                    @foreach ($categories as $categorie)
                        <option value="{{ $categorie->id }}" @selected(old('categorie_id', $produit->categorie_id) == $categorie->id)>{{ $categorie->nom }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('categorie_id')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="description" value="Description" />
                <textarea id="description" name="description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">{{ old('description', $produit->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="image" value="Remplacer l'image" />
                @if ($produit->image)
                    <img src="{{ asset('storage/'.$produit->image) }}" alt="Image actuelle de {{ $produit->nom }}" class="mb-3 h-24 w-24 rounded object-cover">
                @endif
                <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" class="mt-1 block w-full text-sm text-gray-600 dark:text-gray-400" />
                <x-input-error :messages="$errors->get('image')" class="mt-2" />
            </div>

            <fieldset>
                <legend class="text-sm font-medium text-gray-700 dark:text-gray-300">Étiquettes</legend>
                <div class="mt-2 grid gap-2 sm:grid-cols-2">
                    @forelse ($etiquettes as $etiquette)
                        <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                            <input type="checkbox" name="etiquettes[]" value="{{ $etiquette->id }}" @checked(in_array($etiquette->id, (array) old('etiquettes', $produit->etiquettes->pluck('id')->all()), true)) class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            {{ $etiquette->nom }}
                        </label>
                    @empty
                        <p class="text-sm text-gray-500 dark:text-gray-400">Aucune étiquette disponible.</p>
                    @endforelse
                </div>
                <x-input-error :messages="$errors->get('etiquettes')" class="mt-2" />
            </fieldset>

            <div class="flex items-center gap-3">
                <x-primary-button>Enregistrer</x-primary-button>
                <a href="{{ route('produits.index') }}" class="text-sm text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-100">Annuler</a>
            </div>
        </form>
    </div>

@endsection
