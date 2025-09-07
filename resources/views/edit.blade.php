<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Modifier le produit</h1>
    <form action="{{ route('produits.update', $produit->id) }}" method="POST">
        @csrf 
        @method('PUT')
        <input type="text" name="nom" value="{{ $produit->nom }}">
        <input type="text" name="prix" value="{{ $produit->prix }}">
        <button type="submit">Mettre à jour</button>
    </form>
</body>
</html>