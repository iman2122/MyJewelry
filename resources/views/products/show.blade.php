
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $product->name }} | MyJewelry</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #faf8f5;
            color: #332b28;
        }

        /* HEADER */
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

        header a:hover {
            color: #c9a77d;
        }

        .brand {
            font-family: Georgia, serif;
            font-size: 26px;
            letter-spacing: 2px;
        }

        /* MAIN */
        main {
            max-width: 1100px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .page-title {
            font-family: Georgia, serif;
            font-weight: normal;
            text-align: center;
            margin-bottom: 35px;
            font-size: 32px;
        }

        /* PRODUCT */
        .product {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            background: white;
            padding: 30px;
            border: 1px solid #eee6df;
            border-radius: 7px;
        }

        .photo {
            min-height: 400px;
            background: #eee8e1;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 4px;
        }

        .photo img {
            width: 100%;
            height: 100%;
            max-height: 500px;
            object-fit: cover;
        }

        .placeholder {
            color: #94877e;
        }

        .details {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 10px;
        }

        .category {
            color: #8c7765;
            font-size: 14px;
            margin-bottom: 12px;
        }

        h1 {
            font-family: Georgia, serif;
            font-weight: normal;
            font-size: 34px;
            margin: 0 0 20px;
        }

        .description {
            line-height: 1.8;
            color: #756c66;
            margin-bottom: 20px;
        }

        .price {
            color: #76583d;
            font-size: 25px;
            font-weight: bold;
            margin: 10px 0 15px;
        }

        .stock {
            font-size: 14px;
            color: #756c66;
            margin-bottom: 25px;
        }

        .out-of-stock {
            color: #a94442;
            font-weight: bold;
        }

        /* BUTTONS */
        .button,
        button {
            display: inline-block;
            background: #987451;
            color: white;
            border: 0;
            padding: 12px 18px;
            border-radius: 4px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            transition: .3s;
        }

        .button:hover,
        button:hover {
            background: #76583d;
        }

        .secondary {
            background: #eee8e1;
            color: #493a30;
        }

        .secondary:hover {
            background: #ded2c5;
        }

        /* FORM */
        .cart-form {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        input[type="number"] {
            width: 75px;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        button:disabled {
            background: #aaa;
            cursor: not-allowed;
        }

        /* ADMIN */
        .admin-link {
            color: #76583d;
            text-decoration: none;
            margin-top: 10px;
        }

        .admin-link:hover {
            text-decoration: underline;
        }

        /* BACK */
        .back {
            display: inline-block;
            margin-top: 25px;
            color: #76583d;
            text-decoration: none;
        }

        .back:hover {
            text-decoration: underline;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 25px;
            color: #81736c;
            margin-top: 40px;
        }

        /* RESPONSIVE */
        @media (max-width: 700px) {
            header {
                justify-content: center;
                text-align: center;
            }

            header nav a {
                margin: 0 7px;
            }

            .product {
                grid-template-columns: 1fr;
                padding: 18px;
                gap: 25px;
            }

            .photo {
                min-height: 280px;
            }

            h1 {
                font-size: 28px;
            }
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

    <h1 class="page-title">Détails du produit</h1>

    <div class="product">

        <!-- PRODUCT IMAGE -->
        <div class="photo">

            @if ($product->image)

                <img
                    src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                >

            @else

                <span class="placeholder">
                    Image non disponible
                </span>

            @endif

        </div>

        <!-- PRODUCT INFORMATION -->
        <section class="details">

            <span class="category">
                {{ $product->category->name ?? 'Sans catégorie' }}
            </span>

            <h1>{{ $product->name }}</h1>

            <p class="description">
                {{ $product->description ?: 'Aucune description disponible.' }}
            </p>

            <p class="price">
                {{ number_format($product->price, 2, ',', ' ') }} DH
            </p>

            <p class="stock">

                @if ($product->stock > 0)

                    En stock : {{ $product->stock }}

                @else

                    <span class="out-of-stock">
                        Rupture de stock
                    </span>

                @endif

            </p>

            <!-- ADD TO CART -->
            @auth

                <form
                    action="{{ route('cart.add') }}"
                    method="POST"
                    class="cart-form"
                >
                    @csrf

                    <input
                        type="hidden"
                        name="product_id"
                        value="{{ $product->id }}"
                    >

                    <input
                        type="number"
                        name="quantity"
                        value="1"
                        min="1"
                        max="{{ $product->stock }}"
                        required
                        @disabled($product->stock < 1)
                    >

                    <button
                        type="submit"
                        @disabled($product->stock < 1)
                    >
                        Ajouter au panier
                    </button>

                </form>

            @else

                <a class="button" href="{{ route('login') }}">
                    Connectez-vous pour acheter
                </a>

            @endauth

            <!-- ADMIN ACTION -->
            @auth
                @can('manage-products')

                    <a
                        class="admin-link"
                        href="{{ route('products.edit', $product->id) }}"
                    >
                        Modifier ce produit
                    </a>

                @endcan
            @endauth

        </section>

    </div>

    <a class="back" href="{{ route('products.index') }}">
        ← Retour aux produits
    </a>

</main>

<footer>
    © {{ date('Y') }} MyJewelry — L'élégance à chaque instant.
</footer>

</body>
</html>
