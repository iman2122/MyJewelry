<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nos produits | MyJewelry</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #faf8f5; color: #332b28; }
        header { background: #302522; color: white; padding: 20px 7%; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        header a { color: white; text-decoration: none; margin-left: 18px; }
        .brand { font-family: Georgia, serif; font-size: 26px; letter-spacing: 2px; }
        main { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        h1 { font-family: Georgia, serif; font-weight: normal; text-align: center; margin-bottom: 10px; }
        .intro { text-align: center; color: #81736c; margin-bottom: 30px; }
        .toolbar { display: flex; justify-content: flex-end; margin-bottom: 25px; }
        a.button, button { background: #987451; color: white; border: 0; padding: 11px 16px; border-radius: 4px; text-decoration: none; cursor: pointer; }
        a.button:hover, button:hover { background: #76583d; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 25px; }
        .card { background: white; border: 1px solid #eee6df; border-radius: 7px; overflow: hidden; }
        .photo { height: 250px; background: #eee8e1; display: flex; align-items: center; justify-content: center; }
        .photo img { width: 100%; height: 100%; object-fit: cover; }
        .placeholder { color: #94877e; }
        .details { padding: 18px; }
        .details h2 { font-family: Georgia, serif; font-size: 21px; font-weight: normal; margin: 0 0 8px; }
        .category { color: #8c7765; font-size: 13px; }
        .description { color: #756c66; font-size: 14px; min-height: 38px; }
        .price { font-size: 19px; font-weight: bold; margin: 15px 0; color: #76583d; }
        .stock { font-size: 13px; color: #756c66; }
        .card-actions { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        .card-actions form { display: flex; gap: 6px; }
        input[type=number] { width: 55px; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .secondary { background: #eee8e1 !important; color: #493a30 !important; }
        .admin-actions { margin-top: 15px; border-top: 1px solid #eee; padding-top: 12px; display: flex; gap: 15px; font-size: 14px; }
        .admin-actions a { color: #76583d; }
        .admin-actions button { background: #a94442; padding: 6px 10px; }
        .message { padding: 12px; margin-bottom: 15px; border-radius: 4px; background: #e8f4e8; color: #28632c; }
        .errors { color: #a94442; }
        .empty { text-align: center; background: white; padding: 35px; border-radius: 7px; }
        footer { text-align: center; padding: 25px; color: #81736c; }
        @media (max-width: 600px) { header { justify-content: center; text-align: center; } header nav a { margin: 0 7px; } }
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
        @auth
            <a href="{{ route('dashboard') }}">Mon compte</a>
        @else
            <a href="{{ route('login') }}">Connexion</a>
        @endauth
    </nav>
</header>

<main>
    <h1>Notre collection</h1>
    <p class="intro">Découvrez nos bijoux et trouvez la pièce qui vous correspond.</p>

    @if (session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <ul class="errors">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @auth
        @can('manage-products')
            <div class="toolbar">
                <a class="button" href="{{ route('products.create') }}">+ Ajouter un produit</a>
            </div>
        @endcan
    @endauth

    @if ($products->isEmpty())
        <div class="empty">
            <h2>Aucun produit disponible</h2>
            <p>Notre collection sera bientôt enrichie.</p>
        </div>
    @else
        <div class="grid">
            @foreach ($products as $product)
                <article class="card">
                    <div class="photo">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                        @else
                            <span class="placeholder">Image non disponible</span>
                        @endif
                    </div>

                    <div class="details">
                        <span class="category">{{ $product->category->name ?? 'Sans catégorie' }}</span>
                        <h2>{{ $product->name }}</h2>
                        <p class="description">{{ Str::limit($product->description, 85) }}</p>
                        <p class="price">{{ number_format($product->price, 2, ',', ' ') }} DH</p>
                        <p class="stock">
                            @if ($product->stock > 0)
                                En stock : {{ $product->stock }}
                            @else
                                <strong>Rupture de stock</strong>
                            @endif
                        </p>

                        <div class="card-actions">
                            <a class="button secondary" href="{{ route('products.show', $product->id) }}">Voir détails</a>

                            @auth
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" required>
                                    <button type="submit" @disabled($product->stock < 1)>Ajouter</button>
                                </form>
                            @else
                                <a class="button" href="{{ route('login') }}">Acheter</a>
                            @endauth
                        </div>

                        @auth
                            @can('manage-products')
                                <div class="admin-actions">
                                    <a href="{{ route('products.edit', $product->id) }}">Modifier</a>
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                          onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit">Supprimer</button>
                                    </form>
                                </div>
                            @endcan
                        @endauth
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</main>

<footer>© {{ date('Y') }} MyJewelry — L'élégance à chaque instant.</footer>
</body>
</html>
