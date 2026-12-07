
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon compte | MyJewelry</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #faf8f5;
            color: #332b28;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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

        .brand {
            color: white;
            text-decoration: none;
            font-family: Georgia, serif;
            font-size: 26px;
            letter-spacing: 2px;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        nav a:hover {
            color: #d6b995;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
            flex: 1;
        }

        .welcome {
            background: #76583d;
            color: white;
            padding: 35px;
            border-radius: 7px;
            margin-bottom: 35px;
        }

        .welcome h1 {
            font-family: Georgia, serif;
            font-size: 30px;
            font-weight: normal;
            margin: 0 0 12px;
        }

        .welcome p {
            line-height: 1.7;
            color: #f5eee7;
            font-size: 15px;
        }

        .section-title {
            font-family: Georgia, serif;
            font-size: 25px;
            font-weight: normal;
            margin-bottom: 22px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 22px;
        }

        .card {
            background: white;
            padding: 25px;
            border: 1px solid #eee6df;
            border-radius: 7px;
            transition: transform .2s;
        }

        .card:hover {
            transform: translateY(-3px);
        }

        .card-icon {
            font-family: Georgia, serif;
            font-size: 32px;
            margin-bottom: 15px;
            color: #987451;
        }

        .card h3 {
            font-family: Georgia, serif;
            font-size: 21px;
            font-weight: normal;
            margin: 0 0 12px;
        }

        .card p {
            color: #81736c;
            line-height: 1.6;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .card a {
            color: #76583d;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .card a:hover {
            text-decoration: underline;
        }

        .account-info {
            background: white;
            border: 1px solid #eee6df;
            border-radius: 7px;
            padding: 25px;
            margin-top: 35px;
        }

        .account-info h2 {
            font-family: Georgia, serif;
            font-size: 23px;
            font-weight: normal;
            margin: 0 0 18px;
        }

        .info-row {
            padding: 15px 0;
            border-bottom: 1px solid #eee6df;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #81736c;
            font-size: 14px;
        }

        .info-row strong {
            color: #493a30;
            font-size: 14px;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .logout-btn {
            background: #a94442;
            color: white;
            border: none;
            padding: 9px 13px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
        }

        .logout-btn:hover {
            background: #873532;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #81736c;
            font-size: 13px;
        }

        @media (max-width: 650px) {
            header {
                justify-content: center;
                text-align: center;
            }

            nav {
                justify-content: center;
                gap: 14px;
            }

            .welcome {
                padding: 25px;
            }

            .welcome h1 {
                font-size: 25px;
            }

            .info-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 7px;
            }

            .info-row strong {
                text-align: left;
            }

            .account-info {
                padding: 20px;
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
        <a href="{{ route('cart.index') }}">Mon panier</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                Se déconnecter
            </button>
        </form>
    </nav>
</header>

<main class="container">

    <section class="welcome">
        <h1>Bienvenue, {{ Auth::user()->name }} !</h1>

        <p>
            Heureux de vous retrouver chez MyJewelry.
            Découvrez nos collections et gérez facilement votre compte.
        </p>
    </section>

    <h2 class="section-title">Mon espace personnel</h2>

    <div class="grid">

        <!-- Produits -->
        <article class="card">
            <div class="card-icon">◇</div>
            <h3>Nos produits</h3>
            <p>
                Découvrez notre sélection de bijoux et trouvez votre prochain coup de cœur.
            </p>
            <a href="{{ route('products.index') }}">
                Explorer les produits →
            </a>
        </article>

        <!-- Catégories -->
        <article class="card">
            <div class="card-icon">✧</div>
            <h3>Catégories</h3>
            <p>
                Parcourez nos différentes collections de bijoux.
            </p>
            <a href="{{ route('categories.index') }}">
                Voir les catégories →
            </a>
        </article>

        <!-- Panier -->
        <article class="card">
            <div class="card-icon">♡</div>
            <h3>Mon panier</h3>
            <p>
                Consultez les produits ajoutés à votre panier et modifiez vos quantités.
            </p>
            <a href="{{ route('cart.index') }}">
                Accéder au panier →
            </a>
        </article>

        @can('manage-products')

            <!-- Gestion des produits -->
            <article class="card">
                <div class="card-icon">⚙</div>
                <h3>Gestion des produits</h3>
                <p>
                    Accédez aux fonctionnalités de gestion du catalogue.
                </p>
                <a href="{{ route('products.create') }}">
                    Ajouter un produit →
                </a>
            </article>

            <!-- Gestion des catégories -->
            <article class="card">
                <div class="card-icon">＋</div>
                <h3>Gestion des catégories</h3>
                <p>
                    Organisez les collections de votre boutique.
                </p>
                <a href="{{ route('categories.create') }}">
                    Ajouter une catégorie →
                </a>
            </article>

            <!-- Gestion des commandes -->
            <article class="card">
                <div class="card-icon">📦</div>
                <h3>Gestion des commandes</h3>
                <p>
                    Consultez les commandes des clients, suivez leur état
                    et gérez les paiements à la livraison.
                </p>
                <a href="{{ route('admin.orders.index') }}">
                    Consulter les commandes →
                </a>
            </article>

        @endcan

    </div>

    <!-- Informations du compte -->
    <section class="account-info">

        <h2>Informations de mon compte</h2>

        <div class="info-row">
            <span class="info-label">Nom complet</span>
            <strong>{{ Auth::user()->name }}</strong>
        </div>

        <div class="info-row">
            <span class="info-label">Adresse email</span>
            <strong>{{ Auth::user()->email }}</strong>
        </div>

        <div class="info-row">
            <span class="info-label">Type de compte</span>
            <strong>
                {{ Auth::user()->role === 'admin' ? 'Administrateur' : 'Client' }}
            </strong>
        </div>

    </section>

</main>

<footer>
    © {{ date('Y') }} MyJewelry — L'élégance à chaque instant.
</footer>

</body>
</html>
