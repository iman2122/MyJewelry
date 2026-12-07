<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes commandes | MyJewelry</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            background: #f8f6f3;
            color: #333;
            padding: 40px 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        h1 {
            color: #5b4636;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .success {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 16px 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            color: #777;
            font-size: 14px;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #fff3cd;
            color: #856404;
            font-size: 13px;
        }

        .details {
            color: #8b6b4a;
            text-decoration: none;
            font-weight: bold;
        }

        .details:hover { text-decoration: underline; }

        .empty {
            text-align: center;
            padding: 45px 15px;
        }

        .empty p {
            color: #777;
            margin: 12px 0 22px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            background: #8b6b4a;
            color: white;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
        }

        .pagination { margin-top: 25px; }

        @media(max-width: 650px) {
            body { padding: 20px 10px; }
            .card { padding: 15px; overflow-x: auto; }
            table { min-width: 650px; }
        }
    </style>
</head>

<body>
<div class="container">

    <h1>Mes commandes</h1>
    <p class="subtitle">Consultez l'historique de vos achats.</p>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">

        @if($orders->isEmpty())

            <div class="empty">
                <h2>Aucune commande pour le moment</h2>
                <p>Vous n'avez pas encore effectué de commande.</p>

                <a href="{{ route('products.index') }}" class="btn">
                    Découvrir nos produits
                </a>
            </div>

        @else

            <table>
                <thead>
                    <tr>
                        <th>Commande</th>
                        <th>Date</th>
                        <th>Montant total</th>
                        <th>Statut</th>
                        <th>Détails</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>

                            <td>
                                {{ $order->created_at->format('d/m/Y') }}
                            </td>

                            <td>
                                {{ number_format($order->total, 2) }} MAD
                            </td>

                            <td>
                                <span class="status">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('web.orders.show', $order) }}"
                                   class="details">
                                    Voir les détails
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination">
                {{ $orders->links() }}
            </div>

        @endif

    </div>

    <p style="margin-top: 22px;">
        <a href="{{ route('products.index') }}" class="details">
            ← Retour aux produits
        </a>
    </p>

</div>
</body>
</html>