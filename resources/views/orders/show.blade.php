<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande #{{ $order->id }} | MyJewelry</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            background: #f8f6f3;
            color: #333;
            padding: 40px 20px;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .success {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            text-align: center;
        }

        .success h1 { margin-bottom: 8px; }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        h2 {
            font-size: 20px;
            margin-bottom: 20px;
            color: #5b4636;
        }

        .info {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 14px;
            flex-wrap: wrap;
        }

        .status {
            background: #fff3cd;
            color: #856404;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 10px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th { color: #777; font-size: 14px; }

        .total {
            text-align: right;
            font-size: 21px;
            font-weight: bold;
            color: #8b6b4a;
            margin-top: 20px;
        }

        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
        }

        .primary {
            background: #8b6b4a;
            color: white;
        }

        .secondary {
            background: #eee;
            color: #333;
        }

        @media(max-width: 600px) {
            body { padding: 20px 10px; }
            .card { padding: 17px; }
            th, td { padding: 10px 5px; font-size: 13px; }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="success">
        <h1>Commande confirmée !</h1>
        <p>Merci pour votre confiance. Votre commande a bien été enregistrée.</p>
    </div>

    <div class="card">
        <h2>Informations de la commande</h2>

        <div class="info">
            <strong>Numéro de commande :</strong>
            <span>#{{ $order->id }}</span>
        </div>
         <div class="info">
    <strong>Mode de paiement :</strong>
    <span>Paiement à la livraison</span>
</div>

<div class="info">
    <strong>Statut du paiement :</strong>
    <span class="status">
        {{ $order->payment_status === 'pending' ? 'En attente' : 'Payé' }}
    </span>
</div>
        <div class="info">
            <strong>Date :</strong>
            <span>{{ $order->created_at->format('d/m/Y à H:i') }}</span>
        </div>

        <div class="info">
            <strong>Statut :</strong>
            <span class="status">{{ ucfirst($order->status) }}</span>
        </div>

        <div class="info">
            <strong>Client :</strong>
            <span>{{ auth()->user()->name }}</span>
        </div>
    </div>

    <div class="card">
        <h2>Produits commandés</h2>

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
                        <td>{{ $item->product->name ?? 'Produit indisponible' }}</td>
                        <td>{{ number_format($item->unit_price, 2) }} MAD</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->unit_price * $item->quantity, 2) }} MAD</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total">
            Total : {{ number_format($order->total, 2) }} MAD
        </div>
    </div>

    <div class="actions">
        <a href="{{ route('web.orders.index') }}" class="btn primary">
            Voir mes commandes
        </a>

        <a href="{{ route('products.index') }}" class="btn secondary">
            Continuer mes achats
        </a>
    </div>

</div>
</body>
</html>
