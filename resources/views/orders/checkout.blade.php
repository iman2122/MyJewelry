<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finaliser ma commande | MyJewelry</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            background: #faf8f5;
            color: #333;
        }

        header {
            background: white;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
        }

        header h2 { color: #a88755; }

        header a {
            color: #555;
            text-decoration: none;
        }

        .container {
            max-width: 1100px;
            margin: 45px auto;
            padding: 0 20px;
        }

        h1 {
            margin-bottom: 30px;
            color: #333;
        }

        .checkout-layout {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 30px;
        }

        .panel {
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        h3 {
            margin-bottom: 22px;
            color: #a88755;
        }

        .customer {
            line-height: 2;
            color: #555;
            margin-bottom: 25px;
        }

        .item {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 16px 0;
            border-bottom: 1px solid #eee;
        }

        .item strong { color: #333; }

        .item small {
            display: block;
            margin-top: 6px;
            color: #888;
        }

        .total {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
            font-size: 20px;
            font-weight: bold;
        }

        .total span:last-child { color: #a88755; }

        .notice {
            background: #f8f3e9;
            padding: 15px;
            border-radius: 8px;
            margin-top: 22px;
            color: #755c35;
            font-size: 14px;
            line-height: 1.6;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 15px;
            border: none;
            border-radius: 7px;
            background: #a88755;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: .2s;
        }

        button:hover { background: #876a40; }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #a88755;
            text-decoration: none;
        }

        .errors {
            background: #fdecec;
            color: #a33;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        @media(max-width: 750px) {
            .checkout-layout { grid-template-columns: 1fr; }
            header { padding: 18px 5%; }
        }
    </style>
</head>

<body>

<header>
    <h2>MyJewelry</h2>
    <a href="{{ route('cart.index') }}">← Retour au panier</a>
</header>

<div class="container">

    <h1>Finaliser ma commande</h1>

    @if ($errors->any())
        <div class="errors">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="checkout-layout">

        <div class="panel">
            <h3>Informations du client</h3>

            <div class="customer">
                <p><strong>Nom :</strong> {{ auth()->user()->name }}</p>
                <p><strong>Email :</strong> {{ auth()->user()->email }}</p>
            </div>

            <h3>Récapitulatif de la commande</h3>

            @foreach ($cart->items as $item)
                <div class="item">
                    <div>
                        <strong>{{ $item->product->name }}</strong>
                        <small>
                            Quantité : {{ $item->quantity }}
                        </small>
                    </div>

                    <strong>
                        {{ number_format($item->product->price * $item->quantity, 2) }} MAD
                    </strong>
                </div>
            @endforeach

            <div class="total">
                <span>Total</span>
                <span>{{ number_format($total, 2) }} MAD</span>
            </div>
        </div>

        <div class="panel">
            <h3>Confirmation</h3>

            <p>
                Vérifiez les articles et le montant total avant de confirmer
                votre commande.
            </p>

            <div class="notice">
    <h4 style="margin-bottom: 10px;">Mode de paiement</h4>

    <p>
        <strong>💵 Paiement à la livraison</strong>
    </p>

    <p style="margin-top: 8px;">
        Vous paierez votre commande en espèces au moment de sa réception.
    </p>

    <p style="margin-top: 8px;">
        <strong>Statut du paiement :</strong> En attente
    </p>
</div>

            <form action="{{ route('web.orders.store') }}" method="POST">
                @csrf

                <button type="submit">
                    Confirmer ma commande
                </button>
            </form>

            <a href="{{ route('cart.index') }}" class="back">
                Modifier mon panier
            </a>
        </div>

    </div>
</div>

</body>
</html>
