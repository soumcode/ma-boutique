<h1>Bonjour {{ $user->name }} !</h1>

<p>
    Merci pour votre commande #{{ $commande->id }}.
</p>

<h2>Produits commandés</h2>

@foreach ($commande->produits as $produit)

    <p>
        {{ $produit->nom }}
        — {{ $produit->prix }} FCFA
    </p>

@endforeach

<p>
    <strong>
        Total : {{ $commande->total }} FCFA
    </strong>
</p>