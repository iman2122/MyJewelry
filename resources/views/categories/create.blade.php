<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ajouter une catégorie | MyJewelry</title>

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
            max-width: 750px;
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

        .form-container {
            background: white;
            border: 1px solid #eee6df;
            border-radius: 7px;
            padding: 30px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 15px;
            font-family: Arial, sans-serif;
            color: #332b28;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #987451;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .error {
            color: #a94442;
            font-size: 14px;
            margin-top: 6px;
        }

        .errors {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            background: #fcebea;
            color: #a94442;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        button,
        a.button {
            background: #987451;
            color: white;
            border: 0;
            padding: 11px 16px;
            border-radius: 4px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        button:hover,
        a.button:hover {
            background: #76583d;
        }

        a.secondary {
            background: #eee8e1;
            color: #493a30;
        }

        a.secondary:hover {
            background: #ded4c9;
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

            .form-container {
                padding: 22px;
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

    <h1>Ajouter une catégorie</h1>

    <p class="intro">
        Créez une nouvelle collection pour organiser vos produits.
    </p>

    @if ($errors->any())
        <div class="errors">
            <strong>Veuillez corriger les erreurs suivantes :</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-container">

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nom de la catégorie :</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Ex : Bagues, Colliers, Bracelets..."
                    maxlength="255"
                    required
                >

                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Description :</label>

                <textarea
                    id="description"
                    name="description"
                    placeholder="Décrivez brièvement cette catégorie..."
                >{{ old('description') }}</textarea>

                @error('description')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="actions">
                <button type="submit">
                    Enregistrer la catégorie
                </button>

                <a href="{{ route('categories.index') }}" class="button secondary">
                    Annuler
                </a>
            </div>

        </form>

    </div>

</main>

<footer>
    © {{ date('Y') }} MyJewelry — L'élégance à chaque instant.
</footer>

</body>
</html>