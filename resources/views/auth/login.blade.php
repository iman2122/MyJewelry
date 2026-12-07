<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | MyJewelry</title>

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
            padding: 50px 20px;
        }

        .login-card {
            background: white;
            width: 100%;
            max-width: 440px;
            padding: 40px;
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
            margin-bottom: 30px;
            line-height: 1.6;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 22px;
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

        .register-link {
            text-align: center;
            margin-top: 25px;
            color: #81736c;
            font-size: 14px;
        }

        .register-link a {
            color: #76583d;
            font-weight: bold;
            text-decoration: none;
        }

        .register-link a:hover {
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

            .login-card {
                padding: 30px 22px;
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

    <div class="login-card">

        <h1>Bienvenue !</h1>

        <p class="subtitle">
            Connectez-vous à votre compte pour découvrir nos collections.
        </p>

        @if ($errors->any())
            <div class="error-box">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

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
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Votre mot de passe"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="submit-btn">
                Se connecter
            </button>

        </form>

        <div class="register-link">
            Pas encore de compte ?
            <a href="{{ route('register') }}">Créer un compte</a>
        </div>

    </div>

</main>

<footer>
    © {{ date('Y') }} MyJewelry — L'élégance à chaque instant.
</footer>

</body>
</html>
