<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $category->name }} | MyJewelry</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #faf8f5; color: #332b28; }
        header { background: #302522; color: white; padding: 20px 7%; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 15px; }
        header a { color: white; text-decoration: none; margin-left: 18px; }
        .brand { font-family: Georgia, serif; font-size: 26px; letter-spacing: 2px; }
        main { max-width: 1200px; margin: 45px auto; padding: 0 20px; }
        h1 { font-family: Georgia, serif; font-weight: normal; text-align: center; }
        .intro { text-align: center; color: #81736c; margin-bottom: 35px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 25px; }
        .card { background: white; border: 1px solid #eee6df; border-radius: 7px; overflow: hidden; }
        .photo { height: 250px; background: #eee8e1; display: flex; justify-content: center; align-items: center; }
        .photo img { width: 100%; height: 100%; object-fit: cover; }
        .details { padding: 18px; }
        .details h2 { font-family: Georgia, serif; font-weight: normal; }
        .price { color: #76583d; font-size: 19px; font-weight: bold; }
        .button { display: inline-block; background: #987451; color: white; padding: 10px 15px; border-radius: 4px; text-decoration: none; }
        .back { display: inline-block; margin-top: 30px; color: #76583d; }
        .empty { text-align: center; background: white; padding: 30px; }
    </style>
</head>
<body>
<header>
    <a class="brand" href="{{ route('home') }}">MyJewelry</a>
    <nav>
        <a href="{{ route('home') }}">Accueil</a>
        <a href="{{ route('products.index') }}">Produits</a>
        <a href="{{ route('categories.index') }}">Catégories</a>
        <a href="{{ route('cart.index') }}">Panier</a>
    </nav>
</header>

<main>
    <h1>{{ $category->name }}</h1>
    <p class="intro">{{ $category->description }}</p>

    @if ($products->isEmpty())
        <div class="empty">
            <h2>Aucun produit dans cette catégorie</h2>
            <p>Revenez bientôt découvrir notre collection.</p>
        </div>
    @else
        <div class="grid">
            @foreach ($products as $product)
                <article class="card">
                    <div class="photo">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                        @else
                            <span>Image non disponible</span>
                        @endif
                    </div>

                    <div class="details">
                        <h2>{{ $product->name }}</h2>
                        <p>{{ Str::limit($product->description, 85) }}</p>
                        <p class="price">{{ number_format($product->price, 2, ',', ' ') }} DH</p>
                        <a class="button" href="{{ route('products.show', $product->id) }}">Voir le produit</a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    <a class="back" href="{{ route('categories.index') }}">← Retour aux catégories</a>
</main>
</body>
</html>