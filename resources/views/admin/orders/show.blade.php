
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails commande #{{ $order->id }} | MyJewelry</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #faf8f5;
            color: #333;
        }

        header {
            background: white;
            padding: 20px 7%;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            margin: 0;
            color: #a88755;
        }

        a {
            color: #a88755;
            text-decoration: none;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 { margin: 0; font-size: 27px; }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 22px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .card h3 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #a88755;
        }

        .info {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .info:last-child { border-bottom: none; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 10px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            color: #777;
            font-size: 13px;
            text-transform: uppercase;
        }

        .total {
            text-align: right;
            font-size: 20px;
            font-weight: bold;
            margin-top: 20px;
            color: #a88755;
        }

        label {
            display: block;
            margin: 16px 0 8px;
            font-weight: bold;
        }

        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            background: white;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            border: none;
            padding: 12px 20px;
            background: #a88755;
            color: white;
            border-radius: 7px;
            cursor: pointer;
            font-size: 14px;
            margin-top: 20px;
        }

        .btn:hover { background: #8f7044; }

        .success {
            background: #e8f5e9;
            color: #276738;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error {
            background: #fdecec;
            color: #a12626;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
        }

        @media (max-width: 650px) {
            .info { flex-direction: column; gap: 5px; }
            .card { padding: 18px; }
            .table-wrapper { overflow-x: auto; }
            table { min-width: 550px; }
        }
    </style>
</head>

<body>

<header>
    <h2>MyJewelry</h2>
    <a href="{{ route('dashboard') }}">Tableau de bord</a>
</header>

<div class="container">

    <a class="back" href="{{ route('admin.orders.index') }}">
        ← Retour aux commandes
    </a>

    <div class="top">
        <h1>Commande #{{ $order->id }}</h1>
        <span>{{ $order->created_at->format('d/m/Y à H:i') }}</span>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- Informations du client -->
    <div class="card">
        <h3>Informations du client</h3>

        <div class="info">
            <strong>Nom :</strong>
            <span>{{ $order->user->name ?? 'Client inconnu' }}</span>
        </div>

        <div class="info">
            <strong>Email :</strong>
            <span>{{ $order->user->email ?? 'Non disponible' }}</span>
        </div>
    </div>

    <!-- Produits commandés -->
    <div class="card">
        <h3>Produits commandés</h3>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Prix unitaire</th>
                        <th>Quantité</th>
                        <th>Sous-total</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product->name ?? 'Produit supprimé' }}</td>

                            <td>
                                {{ number_format($item->unit_price, 2) }} DH
                            </td>

                            <td>{{ $item->quantity }}</td>

                            <td>
                                {{ number_format($item->unit_price * $item->quantity, 2) }} DH
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="total">
            Total : {{ number_format($order->total, 2) }} DH
        </div>
    </div>

    <!-- Paiement -->
    <div class="card">
        <h3>Informations de paiement</h3>

        <div class="info">
            <strong>Mode de paiement :</strong>
            <span>Paiement à la livraison</span>
        </div>

        <div class="info">
            <strong>Statut du paiement :</strong>
            <span>
                {{ $order->payment_status === 'paid' ? 'Payé' : 'En attente' }}
            </span>
        </div>
    </div>

    <!-- Modification des statuts -->
    <div class="card">
        <h3>Gestion de la commande</h3>

        <form action="{{ route('admin.orders.update', $order) }}" method="POST">
            @csrf
            @method('PATCH')

            <label for="status">Statut de la commande</label>

            <select name="status" id="status" required>
                <option value="pending" {{ old('status', $order->status) === 'pending' ? 'selected' : '' }}>
                    En attente
                </option>

                <option value="confirmed" {{ old('status', $order->status) === 'confirmed' ? 'selected' : '' }}>
                    Confirmée
                </option>

                <option value="shipped" {{ old('status', $order->status) === 'shipped' ? 'selected' : '' }}>
                    Expédiée
                </option>

                <option value="delivered" {{ old('status', $order->status) === 'delivered' ? 'selected' : '' }}>
                    Livrée
                </option>

                <option value="cancelled" {{ old('status', $order->status) === 'cancelled' ? 'selected' : '' }}>
                    Annulée
                </option>
            </select>

            <label for="payment_status">Statut du paiement</label>

            <select name="payment_status" id="payment_status" required>
                <option value="pending" {{ old('payment_status', $order->payment_status) === 'pending' ? 'selected' : '' }}>
                    En attente
                </option>

                <option value="paid" {{ old('payment_status', $order->payment_status) === 'paid' ? 'selected' : '' }}>
                    Payé
                </option>
            </select>

            <button type="submit" class="btn">
                Enregistrer les modifications
            </button>
        </form>
    </div>

</div>

</body>
</html>
