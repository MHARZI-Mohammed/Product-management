<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Liste des produits</h1>
    <a href="{{ route('produits.create') }}">+ Ajouter produit</a>
    @if (session('success'))
    <p>{{ session('success') }}</p>
    @endif
    <ul>
        @foreach($produits as $produit)
        <li>
            {{ $produit->nom }} - {{ $produit->prix }} MAD
            <a href="{{ route('produits.show', $produit->id) }}">Voir</a>
            <a href="{{ route('produits.edit', $produit->id) }}">Modifier</a>

            <form action="{{ route('produits.destroy', $produit->id) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button>Supprimer</button>
            </form>
        </li>
        @endforeach
    </ul>
</body>
</html>