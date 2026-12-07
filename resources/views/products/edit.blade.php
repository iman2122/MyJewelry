<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Modifier un produit | MyJewelry</title>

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
        textarea,
        select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 15px;
            font-family: Arial, sans-serif;
            color: #332b28;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #987451;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        input[type="file"] {
            background: #faf8f5;
        }

        small {
            display: block;
            color: #81736c;
            margin-top: 8px;
            line-height: 1.5;
        }

        .current-image,
        .preview {
            max-width: 230px;
            margin-top: 15px;
        }

        .current-image img,
        .preview img {
            width: 100%;
            max-height: 230px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #eee6df;
        }

        .preview {
            display: none;
        }

        .preview p {
            color: #76583d;
            font-size: 14px;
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
        <a href="{{ route('cart.index') }}">Panier</a>

        @auth
            <a href="{{ route('dashboard') }}">Mon compte</a>
        @else
            <a href="{{ route('login') }}">Connexion</a>
        @endauth
    </nav>
</header>

<main>

    <h1>Modifier le produit</h1>

    <p class="intro">
        Modifiez les informations de votre produit.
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

        <form action="{{ route('products.update', $product->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nom du produit :</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $product->name) }}"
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
                >{{ old('description', $product->description) }}</textarea>

                @error('description')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="price">Prix (DH) :</label>

                <input
                    type="number"
                    id="price"
                    name="price"
                    step="0.01"
                    min="0"
                    value="{{ old('price', $product->price) }}"
                    required
                >

                @error('price')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="stock">Stock :</label>

                <input
                    type="number"
                    id="stock"
                    name="stock"
                    min="0"
                    value="{{ old('stock', $product->stock) }}"
                    required
                >

                @error('stock')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="category_id">Catégorie :</label>

                <select id="category_id" name="category_id" required>
                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            @selected(old('category_id', $product->category_id) == $category->id)
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                @error('category_id')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Photo actuelle :</label>

                @if ($product->image)
                    <div class="current-image">
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                        >
                    </div>
                @else
                    <p class="placeholder">
                        Aucune photo enregistrée pour ce produit.
                    </p>
                @endif
            </div>

            <div class="form-group">
                <label for="image">Choisir une nouvelle photo :</label>

                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                >

                <small>
                    Formats acceptés : JPG, JPEG, PNG, WEBP.
                    Maximum : 2 Mo.
                    Laisser vide pour conserver la photo actuelle.
                </small>

                @error('image')
                    <p class="error">{{ $message }}</p>
                @enderror

                <div class="preview" id="preview">
                    <p>Aperçu de la nouvelle photo :</p>
                    <img id="preview-image" src="" alt="Aperçu du produit">
                </div>
            </div>

            <div class="actions">
                <button type="submit">
                    Enregistrer les modifications
                </button>

                <a href="{{ route('products.index') }}" class="button secondary">
                    Annuler
                </a>
            </div>

        </form>

    </div>

</main>

<footer>
    © {{ date('Y') }} MyJewelry — L'élégance à chaque instant.
</footer>

<script>
    const imageInput = document.getElementById('image');
    const preview = document.getElementById('preview');
    const previewImage = document.getElementById('preview-image');

    let previewUrl = null;

    imageInput.addEventListener('change', function () {
        const file = this.files[0];

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        if (file) {
            previewUrl = URL.createObjectURL(file);
            previewImage.src = previewUrl;
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
            previewImage.src = '';
        }
    });
</script>

</body>
</html>