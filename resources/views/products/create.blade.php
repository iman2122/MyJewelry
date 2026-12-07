<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ajouter un produit | MyJewelry</title>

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
            max-width: 750px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .container {
            background: white;
            padding: 35px;
            border: 1px solid #eee6df;
            border-radius: 7px;
        }

        h1 {
            font-family: Georgia, serif;
            font-weight: normal;
            text-align: center;
            margin: 0 0 12px;
            font-size: 32px;
        }

        .intro {
            text-align: center;
            color: #81736c;
            margin-bottom: 30px;
        }

        /* FORM */
        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: bold;
            font-size: 14px;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #332b28;
            background: white;
            transition: border-color .3s;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #987451;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        input[type="file"] {
            background: #faf8f5;
            cursor: pointer;
        }

        small {
            display: block;
            color: #81736c;
            margin-top: 8px;
            font-size: 12px;
        }

        /* MESSAGES */
        .success {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
            background: #e8f4e8;
            color: #28632c;
        }

        .errors {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            background: #fbeaea;
            color: #a94442;
        }

        .error {
            color: #a94442;
            font-size: 13px;
            margin-top: 6px;
        }

        /* IMAGE PREVIEW */
        .preview {
            display: none;
            margin-top: 18px;
            max-width: 230px;
        }

        .preview p {
            color: #756c66;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .preview img {
            width: 100%;
            max-height: 250px;
            object-fit: cover;
            border-radius: 5px;
            border: 1px solid #eee6df;
        }

        /* BUTTONS */
        .button,
        button {
            display: inline-block;
            background: #987451;
            color: white;
            border: none;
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

        .form-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 25px;
            color: #81736c;
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            header {
                justify-content: center;
                text-align: center;
            }

            header nav a {
                margin: 0 7px;
            }

            .container {
                padding: 22px;
            }

            h1 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<!-- HEADER -->
<header>

    <a class="brand" href="{{ route('home') }}">
        MyJewelry
    </a>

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

<!-- MAIN -->
<main>

    <div class="container">

        <h1>Ajouter un produit</h1>

        <p class="intro">
            Complétez les informations pour ajouter un nouveau bijou à votre collection.
        </p>

        <!-- SUCCESS MESSAGE -->
        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <!-- VALIDATION ERRORS -->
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

        <!-- PRODUCT FORM -->
        <form action="{{ route('products.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <!-- NAME -->
            <div class="form-group">

                <label for="name">Nom du produit :</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Ex : Collier en or"
                    required
                    maxlength="255"
                >

                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            <!-- DESCRIPTION -->
            <div class="form-group">

                <label for="description">Description :</label>

                <textarea
                    id="description"
                    name="description"
                    placeholder="Décrivez votre produit..."
                >{{ old('description') }}</textarea>

                @error('description')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            <!-- PRICE -->
            <div class="form-group">

                <label for="price">Prix (DH) :</label>

                <input
                    type="number"
                    id="price"
                    name="price"
                    value="{{ old('price') }}"
                    placeholder="Ex : 250.00"
                    min="0"
                    step="0.01"
                    required
                >

                @error('price')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            <!-- STOCK -->
            <div class="form-group">

                <label for="stock">Stock :</label>

                <input
                    type="number"
                    id="stock"
                    name="stock"
                    value="{{ old('stock', 0) }}"
                    min="0"
                    required
                >

                @error('stock')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            <!-- CATEGORY -->
            <div class="form-group">

                <label for="category_id">Catégorie :</label>

                <select id="category_id" name="category_id" required>

                    <option value="">Choisir une catégorie</option>

                    @foreach ($categories as $category)

                        <option
                            value="{{ $category->id }}"
                            @selected(old('category_id') == $category->id)
                        >
                            {{ $category->name }}
                        </option>

                    @endforeach

                </select>

                @error('category_id')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            <!-- IMAGE -->
            <div class="form-group">

                <label for="image">Photo du produit :</label>

                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                >

                <small>
                    Formats acceptés : JPG, JPEG, PNG, WEBP.
                    Taille maximale : 2 Mo.
                </small>

                @error('image')
                    <p class="error">{{ $message }}</p>
                @enderror

                <div class="preview" id="preview">

                    <p>Aperçu de la photo :</p>

                    <img
                        id="preview-image"
                        src=""
                        alt="Aperçu du produit"
                    >

                </div>

            </div>

            <!-- ACTIONS -->
            <div class="form-actions">

                <button type="submit">
                    Enregistrer le produit
                </button>

                <a href="{{ route('products.index') }}"
                   class="button secondary">
                    Annuler
                </a>

            </div>

        </form>

    </div>

</main>

<!-- FOOTER -->
<footer>
    © {{ date('Y') }} MyJewelry — L'élégance à chaque instant.
</footer>

<!-- IMAGE PREVIEW SCRIPT -->
<script>
    const imageInput = document.getElementById('image');
    const preview = document.getElementById('preview');
    const previewImage = document.getElementById('preview-image');

    let currentImageUrl = null;

    imageInput.addEventListener('change', function () {

        const file = this.files[0];

        if (currentImageUrl) {
            URL.revokeObjectURL(currentImageUrl);
            currentImageUrl = null;
        }

        if (file) {

            if (!file.type.startsWith('image/')) {
                this.value = '';
                preview.style.display = 'none';
                previewImage.src = '';
                return;
            }

            currentImageUrl = URL.createObjectURL(file);

            previewImage.src = currentImageUrl;
            preview.style.display = 'block';

        } else {

            preview.style.display = 'none';
            previewImage.src = '';

        }

    });
</script>

</body>
</html>
