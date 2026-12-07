<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | MyJewelry</title>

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

        header a {
            color: white;
            text-decoration: none;
        }

        header a:hover {
            color: #d6b995;
        }

        .brand {
            font-family: Georgia, serif;
            font-size: 26px;
            letter-spacing: 2px;
        }

        .header-link {
            font-size: 14px;
        }

        .container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 45px 20px;
        }

        .register-card {
            background: white;
            width: 100%;
            max-width: 480px;
            padding: 38px;
            border-radius: 7px;
            border: 1px solid #eee6df;
        }

        h1 {
            font-family: Georgia, serif;
            font-size: 30px;
            font-weight: normal;
            text-align: center;
            margin: 0 0 12px;
        }

        .subtitle {
            color: #81736c;
            text-align: center;
            margin-bottom: 28px;
            line-height: 1.6;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd5cc;
            border-radius: 4px;
            font-size: 15px;
            background: white;
        }

        input:focus {
            outline: none;
            border-color: #987451;
            box-shadow: 0 0 0 2px rgba(152, 116, 81, 0.12);
        }

        .error-box {
            background: #fcebea;
            color: #a94442;
            padding: 13px;
            border-radius: 4px;
            margin-bottom: 22px;
            font-size: 14px;
        }

        .error-box p + p {
            margin-top: 7px;
        }

        .submit-btn {
            width: 100%;
            padding: 13px;
            background: #987451;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 15px;
            cursor: pointer;
            margin-top: 8px;
        }

        .submit-btn:hover {
            background: #76583d;
        }

        .login-link {
            text-align: center;
            margin-top: 24px;
            color: #81736c;
            font-size: 14px;
        }

        .login-link a {
            color: #76583d;
            font-weight: bold;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #81736c;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            header {
                justify-content: center;
                text-align: center;
            }

            .register-card {
                padding: 28px 22px;
            }
        }
    </style>
</head>

<body>

<header>
    <a class="brand" href="{{ route('home') }}">MyJewelry</a>

    <nav>
        <a class="header-link" href="{{ route('home') }}">Retour à l'accueil</a>
    </nav>
</header>

<main class="container">

    <div class="register-card">

        <h1>Créer un compte</h1>

        <p class="subtitle">
            Rejoignez MyJewelry et découvrez nos collections de bijoux.
        </p>

        @if ($errors->any())
            <div class="error-box">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="name">Nom complet</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Votre nom complet"
                    autocomplete="name"
                    maxlength="255"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Adresse email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="exemple@email.com"
                    autocomplete="email"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimum 8 caractères"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password_confirmation">
                    Confirmer le mot de passe
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Confirmez votre mot de passe"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >
            </div>

            <button type="submit" class="submit-btn">
                Créer mon compte
            </button>

        </form>

        <div class="login-link">
            Déjà inscrit ?
            <a href="{{ route('login') }}">Se connecter</a>
        </div>

    </div>

</main>

<footer>
    © {{ date('Y') }} MyJewelry — L'élégance à chaque instant.
</footer>

</body>
</html>