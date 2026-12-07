<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Catégories | MyJewelry</title>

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
            color: #d6b995;
        }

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

        .toolbar {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 25px;
        }

        a.button,
        button {
            background: #987451;
            color: white;
            border: 0;
            padding: 11px 16px;
            border-radius: 4px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        a.button:hover,
        button:hover {
            background: #76583d;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 25px;
        }

        .category-card {
            background: white;
            border: 1px solid #eee6df;
            border-radius: 7px;
            padding: 25px;
        }

        .category-icon {
            font-family: Georgia, serif;
            font-size: 32px;
            color: #987451;
            margin-bottom: 15px;
        }

        .category-card h2 {
            font-family: Georgia, serif;
            font-size: 21px;
            font-weight: normal;
            margin: 0 0 12px;
        }

        .description {
            color: #756c66;
            font-size: 14px;
            line-height: 1.6;
            min-height: 45px;
            margin-bottom: 18px;
        }

        .count {
            color: #8c7765;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .card-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            border-top: 1px solid #eee6df;
            padding-top: 15px;
        }

        .card-actions a {
            color: #76583d;
            font-size: 14px;
            text-decoration: none;
        }

        .card-actions a:hover {
            text-decoration: underline;
        }

        .card-actions form {
            margin: 0;
        }

        .delete-btn {
            background: #a94442;
            padding: 8px 12px;
        }

        .delete-btn:hover {
            background: #873532;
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
            color: #a94442;
            background: #fcebea;
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .empty {
            text-align: center;
            background: white;
            padding: 35px;
            border-radius: 7px;
        }

        .empty h2 {
            font-family: Georgia, serif;
            font-weight: normal;
            margin-bottom: 10px;
        }

        .empty p {
            color: #81736c;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #81736c;
        }

        @media (max-width: 600px) {
            header {
                justify-content: center;
                text-align: center;
            }

            header nav a {
                margin: 0 7px;
            }

            .toolbar {
                justify-content: center;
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

    <h1>Nos catégories</h1>

    <p class="intro">
        Découvrez nos collections de bijoux et trouvez votre style.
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

    @auth
        @can('manage-products')
            <div class="toolbar">
                <a href="{{ route('categories.create') }}" class="button">
                    + Ajouter une catégorie
                </a>
            </div>
        @endcan
    @endauth

    @if ($categories->isEmpty())

        <div class="empty">
            <h2>Aucune catégorie disponible</h2>
            <p>Les catégories apparaîtront ici prochainement.</p>
        </div>

    @else

        <div class="grid">

            @foreach ($categories as $category)

                <article class="category-card">

                    <div class="category-icon">✧</div>

                    <h2>{{ $category->name }}</h2>

                    <p class="description">
                        {{ $category->description ?? 'Découvrez les produits de cette collection.' }}
                    </p>

                    <p class="count">
                        {{ $category->products_count }}
                        produit(s) dans cette catégorie
                    </p>

                    <div class="card-actions">

                        <a href="{{ route('categories.products', $category->id) }}">
                            Voir les produits →
                        </a>

                        @auth
                            @can('manage-products')
                                <form
                                    action="{{ route('categories.destroy', $category->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer cette catégorie ?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-btn">
                                        Supprimer
                                    </button>
                                </form>
                            @endcan
                        @endauth

                    </div>

                </article>

            @endforeach

        </div>

    @endif

</main>

<footer>
    © {{ date('Y') }} MyJewelry — L'élégance à chaque instant.
</footer>

</body>
</html>