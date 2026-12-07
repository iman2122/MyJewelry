<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MyJewelry | L'élégance à chaque détail</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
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

        .logo {
            font-family: Georgia, serif;
            font-size: 26px;
            letter-spacing: 2px;
            color: white;
            text-decoration: none;
        }

        nav {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        nav a,
        nav button {
            color: white;
            text-decoration: none;
            font-size: 14px;
            background: none;
            border: none;
            cursor: pointer;
            font-family: Arial, sans-serif;
        }

        nav a:hover,
        nav button:hover {
            color: #c9a77d;
        }

        /* HERO */
        .hero {
            min-height: 520px;
            display: flex;
            align-items: center;
            padding: 70px 10%;
            background:
                linear-gradient(90deg, rgba(30,25,20,.70), rgba(30,25,20,.10)),
                url('https://images.unsplash.com/photo-1611652022419-a9419f74343d?auto=format&fit=crop&w=1800&q=85')
                center/cover;
            color: white;
        }

        .hero-content {
            max-width: 540px;
        }

        .hero h1 {
            font-family: Georgia, serif;
            font-size: 48px;
            font-weight: normal;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        /* BUTTONS */
        .btn {
            display: inline-block;
            background: #987451;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 4px;
            text-decoration: none;
            cursor: pointer;
            transition: .3s;
        }

        .btn:hover {
            background: #76583d;
        }

        .secondary {
            background: #eee8e1;
            color: #493a30;
        }

        .secondary:hover {
            background: #ded2c5;
            color: #493a30;
        }

        /* SECTIONS */
        section {
            padding: 65px 7%;
        }

        .section-title {
            text-align: center;
            margin-bottom: 35px;
        }

        .section-title h2 {
            font-family: Georgia, serif;
            font-size: 32px;
            font-weight: normal;
            margin-bottom: 12px;
        }

        .section-title p {
            color: #81736c;
        }

        /* CATEGORIES */
        .categories {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
        }

        .category-card {
            display: block;
            text-align: center;
            text-decoration: none;
            color: #332b28;
            background: white;
            padding: 35px 20px;
            border: 1px solid #eee6df;
            border-radius: 7px;
            transition: .3s;
        }

        .category-card:hover {
            transform: translateY(-5px);
            border-color: #987451;
        }

        .category-card h3 {
            font-family: Georgia, serif;
            font-size: 21px;
            font-weight: normal;
            margin-bottom: 12px;
        }

        .category-card p {
            color: #81736c;
            font-size: 14px;
        }

        /* PRODUCTS */
        .products {
            background: #f3eee8;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 25px;
        }

        .product-card {
            background: white;
            border: 1px solid #eee6df;
            border-radius: 7px;
            overflow: hidden;
            transition: .3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-image {
            height: 250px;
            background: #eee8e1;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s;
        }

        .product-card:hover .product-image img {
            transform: scale(1.05);
        }

        .no-image {
            color: #94877e;
            font-size: 14px;
        }

        .product-info {
            padding: 18px;
            text-align: left;
        }

        .product-info h3 {
            font-family: Georgia, serif;
            font-size: 21px;
            font-weight: normal;
            margin-bottom: 8px;
        }

        .category-name {
            color: #8c7765;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .price {
            color: #76583d;
            font-weight: bold;
            font-size: 19px;
            margin: 15px 0;
        }

        /* ADVANTAGES */
        .advantages {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 25px;
            text-align: center;
        }

        .advantage {
            background: white;
            padding: 28px 20px;
            border: 1px solid #eee6df;
            border-radius: 7px;
        }

        .advantage h3 {
            font-family: Georgia, serif;
            font-size: 20px;
            font-weight: normal;
            margin-bottom: 12px;
        }

        .advantage p {
            color: #81736c;
            line-height: 1.7;
            font-size: 14px;
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            color: #81736c;
            padding: 30px;
            background: white;
            border-radius: 7px;
            grid-column: 1 / -1;
        }

        .all-products {
            text-align: center;
            margin-top: 35px;
        }

        /* FOOTER */
        footer {
            background: #302522;
            color: white;
            text-align: center;
            padding: 30px 15px;
        }

        footer .logo {
            color: #c9a77d;
            margin-bottom: 10px;
        }

        footer p {
            color: #d1c5bd;
            font-size: 14px;
            margin-top: 8px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            header {
                justify-content: center;
                text-align: center;
            }

            nav {
                justify-content: center;
                gap: 14px;
            }

            .hero {
                min-height: 420px;
                padding: 50px 7%;
            }

            .hero h1 {
                font-size: 36px;
            }

            section {
                padding: 50px 6%;
            }
        }

        @media (max-width: 480px) {
            .hero h1 {
                font-size: 30px;
            }

            .section-title h2 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

<header>
    <a href="{{ route('home') }}" class="logo">MyJewelry</a>

    <nav>
        <a href="{{ route('home') }}">Accueil</a>
        <a href="{{ route('products.index') }}">Produits</a>
        <a href="{{ route('categories.index') }}">Catégories</a>

        @auth
            <a href="{{ route('cart.index') }}">Panier</a>
            <a href="{{ route('dashboard') }}">Mon compte</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Déconnexion</button>
            </form>
        @else
            <a href="{{ route('login') }}">Connexion</a>
            <a href="{{ route('register') }}">Inscription</a>
        @endauth
    </nav>
</header>

<main>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-content">
            <h1>L'élégance se trouve dans chaque détail.</h1>

            <p>
                Découvrez notre collection de bijoux raffinés,
                conçus pour accompagner vos plus beaux moments.
            </p>

            <a href="{{ route('products.index') }}" class="btn">
                Découvrir la collection
            </a>
        </div>
    </section>

    <!-- CATEGORIES -->
    <section>
        <div class="section-title">
            <h2>Nos catégories</h2>
            <p>Explorez notre sélection de bijoux.</p>
        </div>

        <div class="categories">
            @forelse($categories as $category)
                <a href="{{ route('categories.products', $category) }}"
                   class="category-card">

                    <h3>{{ $category->name }}</h3>

                    <p>
                        {{ $category->products_count }}
                        produit(s) disponible(s)
                    </p>
                </a>
            @empty
                <p class="empty-state">
                    Aucune catégorie disponible pour le moment.
                </p>
            @endforelse
        </div>
    </section>

    <!-- FEATURED PRODUCTS -->
    <section class="products">

        <div class="section-title">
            <h2>Nos coups de cœur</h2>
            <p>Découvrez les derniers bijoux ajoutés à notre collection.</p>
        </div>

        <div class="product-grid">

            @forelse($products as $product)

                <article class="product-card">

                    <div class="product-image">

                        @if($product->image)
                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                            >
                        @else
                            <div class="no-image">
                                Image non disponible
                            </div>
                        @endif

                    </div>

                    <div class="product-info">

                        <span class="category-name">
                            {{ $product->category->name ?? 'Sans catégorie' }}
                        </span>

                        <h3>{{ $product->name }}</h3>

                        <p class="price">
                            {{ number_format($product->price, 2, ',', ' ') }} DH
                        </p>

                        <a href="{{ route('products.show', $product) }}"
                           class="btn secondary">
                            Voir le produit
                        </a>

                    </div>

                </article>

            @empty

                <p class="empty-state">
                    Aucun produit disponible pour le moment.
                </p>

            @endforelse

        </div>

        <div class="all-products">
            <a href="{{ route('products.index') }}" class="btn">
                Voir tous les produits
            </a>
        </div>

    </section>

    <!-- ADVANTAGES -->
    <section>

        <div class="section-title">
            <h2>Pourquoi choisir MyJewelry ?</h2>
            <p>Une expérience d'achat pensée pour vous.</p>
        </div>

        <div class="advantages">

            <div class="advantage">
                <h3>✦ Qualité</h3>
                <p>
                    Des bijoux soigneusement sélectionnés
                    pour leur qualité.
                </p>
            </div>

            <div class="advantage">
                <h3>♡ Élégance</h3>
                <p>
                    Des collections adaptées à chaque
                    style et occasion.
                </p>
            </div>

            <div class="advantage">
                <h3>✓ Simplicité</h3>
                <p>
                    Une expérience d'achat simple
                    et agréable.
                </p>
            </div>

        </div>

    </section>

</main>

<footer>
    <h2 class="logo">MyJewelry</h2>

    <p>L'élégance à chaque détail.</p>

    <p>
        © {{ date('Y') }} MyJewelry.
        Tous droits réservés.
    </p>
</footer>

</body>
</html>