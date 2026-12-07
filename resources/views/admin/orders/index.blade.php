
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des commandes | MyJewelry</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #faf8f5;
            color: #333;
        }

        header {
            background: #fff;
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
            max-width: 1150px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .top h1 {
            margin: 0;
            font-size: 27px;
        }

        .table-wrapper {
            background: white;
            border-radius: 12px;
            padding: 20px;
            overflow-x: auto;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 16px 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            color: #777;
            font-size: 13px;
            text-transform: uppercase;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #f3eee5;
            color: #8b6b3f;
            font-size: 12px;
        }

        .btn {
            display: inline-block;
            padding: 9px 14px;
            background: #a88755;
            color: white;
            border-radius: 6px;
            font-size: 13px;
        }

        .success {
            background: #e8f5e9;
            color: #276738;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #777;
        }

        .pagination {
            margin-top: 20px;
        }
    </style>
</head>

<body>

<header>
    <h2>MyJewelry</h2>
    <a href="{{ route('dashboard') }}">Retour au tableau de bord</a>
</header>

<div class="container">

    <div class="top">
        <h1>Gestion des commandes</h1>
        <span>{{ $orders->total() }} commande(s)</span>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <div class="table-wrapper">

        @if($orders->isEmpty())

            <div class="empty">
                Aucune commande pour le moment.
            </div>

        @else

            <table>
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Statut</th>
                        <th>Paiement</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>

                            <td>
                                {{ $order->user->name ?? 'Client inconnu' }}
                            </td>

                            <td>
                                {{ $order->created_at->format('d/m/Y') }}
                            </td>

                            <td>
                                {{ number_format($order->total, 2) }} DH
                            </td>

                            <td>
                                <span class="status">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>

                            <td>
                                <span class="status">
                                    {{ $order->payment_status === 'paid' ? 'Payé' : 'En attente' }}
                                </span>
                            </td>

                            <td>
                                <a class="btn"
                                   href="{{ route('admin.orders.show', $order) }}">
                                    Détails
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
</div>

</body>
</html>
