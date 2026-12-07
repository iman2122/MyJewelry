<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon panier | MyJewelry</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #faf8f5;
            color: #332b28;
        }

        header {
            background: #302522;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header a {
            color: white;
            text-decoration: none;
            margin-left: 18px;
        }

        header a:hover { color: #d6b995; }

        .brand {
            font-family: Georgia, serif;
            font-size: 26px;
            letter-spacing: 2px;
        }

        main {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h1 {
            font-family: Georgia, serif;
            font-weight: normal;
            text-align: center;
            margin-bottom: 10px;
        }

        .intro {
            text-align: center;
            color: #81736c;
            margin-bottom: 30px;
        }

        .message {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 4px;
        }

        .success {
            background: #e8f4e8;
            color: #28632c;
        }

        .errors {
            background: #fcebea;
            color: #a94442;
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .cart-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 300px;
            gap: 25px;
            align-items: start;
        }

        .cart-box, .summary {
            background: white;
            border: 1px solid #eee6df;
            border-radius: 7px;
            padding: 22px;
        }

        .cart-item {
            display: grid;
            grid-template-columns: minmax(120px, 1fr) 110px 155px 110px 90px;
            gap: 15px;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid #eee6df;
        }

        .cart-item:first-child { padding-top: 0; }
        .cart-item:last-child { border-bottom: none; }

        .product-name {
            font-weight: bold;
            margin-bottom: 8px;
        }

        .product-price {
            color: #76583d;
            font-weight: bold;
        }

        .item-label {
            display: block;
            font-size: 13px;
            color: #81736c;
            margin-bottom: 8px;
        }

        .quantity-form {
            display: flex;
            gap: 6px;
            align-items: center;
            flex-wrap: wrap;
        }

        input[type="number"] {
            width: 60px;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        button {
            border: 0;
            border-radius: 4px;
            padding: 9px 12px;
            cursor: pointer;
            font-size: 13px;
        }

        .update-btn {
            background: #eee8e1;
            color: #493a30;
        }

        .update-btn:hover { background: #ded4c9; }

        .delete-btn {
            background: #a94442;
            color: white;
        }

        .delete-btn:hover { background: #873532; }

        .summary h2 {
            font-family: Georgia, serif;
            font-weight: normal;
            font-size: 22px;
            margin: 0 0 20px;
        }

        .summary-line {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 12px 0;
            border-bottom: 1px solid #eee6df;
        }

        .total {
            font-size: 19px;
            font-weight: bold;
            color: #76583d;
            margin-top: 10px;
        }

        .checkout-btn {
            display: block;
            width: 100%;
            margin-top: 20px;
            padding: 13px;
            background: #987451;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            transition: .2s;
        }

        .checkout-btn:hover {
            background: #76583d;
        }

        .clear-btn {
            width: 100%;
            margin-top: 15px;
            padding: 11px;
            background: #a94442;
            color: white;
        }

        .clear-btn:hover { background: #873532; }

        .continue-link {
            display: inline-block;
            margin-top: 22px;
            color: #76583d;
            text-decoration: none;
        }

        .continue-link:hover { text-decoration: underline; }

        .empty {
            background: white;
            border: 1px solid #eee6df;
            border-radius: 7px;
            padding: 45px 20px;
            text-align: center;
        }

        .empty-icon {
            font-family: Georgia, serif;
            font-size: 45px;
            color: #987451;
            margin-bottom: 15px;
        }

        .empty h2 {
            font-family: Georgia, serif;
            font-weight: normal;
            margin-bottom: 10px;
        }

        .empty p {
            color: #81736c;
            margin: 12px 0 22px;
        }

        .shop-btn {
            display: inline-block;
            background: #987451;
            color: white;
            padding: 11px 16px;
            border-radius: 4px;
            text-decoration: none;
        }

        .shop-btn:hover {
            background: #76583d;
            color: white;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #81736c;
        }

        @media (max-width: 1000px) {
            .cart-layout { grid-template-columns: 1fr; }

            .cart-item {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 15px;
            }
        }

        @media (max-width: 600px) {
            header {
                justify-content: center;
                text-align: center;
            }

            header nav a { margin: 0 7px; }

            .cart-item {
                grid-template-columns: 1fr;
                padding: 22px 0;
            }

            .cart-box, .summary { padding: 18px; }
        }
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

    <h1>Mon panier</h1>

    <p class="intro">
        Retrouvez les bijoux que vous souhaitez commander.
    </p>

    @if (session('success'))
        <div class="message success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="errors">
            <strong>Une erreur est survenue :</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($cart->items->isEmpty())

        <div class="empty">
            <div class="empty-icon">♡</div>

            <h2>Votre panier est vide</h2>

            <p>
                Vous n'avez pas encore ajouté de produits à votre panier.
            </p>

            <a href="{{ route('products.index') }}" class="shop-btn">
                Découvrir nos produits
            </a>
        </div>

    @else

        <div class="cart-layout">

            <section class="cart-box">

                @foreach ($cart->items as $item)

                    <article class="cart-item">

                        <div>
                            <p class="product-name">
                                {{ $item->product->name }}
                            </p>

                            <p class="product-price">
                                {{ number_format($item->product->price, 2, ',', ' ') }} DH
                            </p>
                        </div>

                        <div>
                            <span class="item-label">Prix unitaire</span>
                            <p>
                                {{ number_format($item->product->price, 2, ',', ' ') }} DH
                            </p>
                        </div>

                        <div>
                            <span class="item-label">Quantité</span>

                            <form
                                action="{{ route('cart.update', $item->id) }}"
                                method="POST"
                                class="quantity-form"
                            >
                                @csrf
                                @method('PATCH')

                                <input
                                    type="number"
                                    name="quantity"
                                    value="{{ $item->quantity }}"
                                    min="1"
                                    required
                                >

                                <button type="submit" class="update-btn">
                                    Modifier
                                </button>
                            </form>
                        </div>

                        <div>
                            <span class="item-label">Sous-total</span>

                            <p class="product-price">
                                {{ number_format($item->quantity * $item->product->price, 2, ',', ' ') }} DH
                            </p>
                        </div>

                        <div>
                            <form
                                action="{{ route('cart.remove', $item->id) }}"
                                method="POST"
                                onsubmit="return confirm('Supprimer ce produit du panier ?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-btn">
                                    Supprimer
                                </button>
                            </form>
                        </div>

                    </article>

                @endforeach

                <a href="{{ route('products.index') }}" class="continue-link">
                    ← Continuer mes achats
                </a>

            </section>

            <aside class="summary">

                <h2>Résumé du panier</h2>

                <div class="summary-line">
                    <span>Nombre d'articles</span>
                    <strong>{{ $cart->items->sum('quantity') }}</strong>
                </div>

                <div class="summary-line total">
                    <span>Total</span>
                    <span>{{ number_format($total, 2, ',', ' ') }} DH</span>
                </div>

                <!-- Nouveau bouton Checkout -->
                <a href="{{ route('checkout') }}" class="checkout-btn">
                    Passer la commande
                </a>

                <form
                    action="{{ route('cart.clear') }}"
                    method="POST"
                    onsubmit="return confirm('Voulez-vous vraiment vider votre panier ?')"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="clear-btn">
                        Vider le panier
                    </button>
                </form>

                <p style="font-size: 12px; color: #81736c; margin-top: 15px; line-height: 1.5;">
                    Les frais de livraison seront calculés lors de la commande.
                </p>

            </aside>

        </div>

    @endif

</main>

<footer>
    © {{ date('Y') }} MyJewelry — L'élégance à chaque instant.
</footer>

</body>
</html>
