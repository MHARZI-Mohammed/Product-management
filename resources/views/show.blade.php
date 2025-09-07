<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Détails du produit</h1>
    <p>Nom: {{ $produit->nom }}</p>
    <p>Prix: {{ $produit->prix }} MAD</p>
    <a href="{{ route('produits.index') }}">Retour</a>
</body>
</html>