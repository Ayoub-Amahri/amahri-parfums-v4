<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Commandes | AMAHRI Admin</title>

    <style>
        * { box-sizing: border-box; }
        body {
            background: #151515;
            color: #fff;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        header {
            background: #202020;
            padding: 25px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        h1 { color: #c4a46d; }
        main { padding: 30px 5%; }
        a { color: #c4a46d; }

        .order {
            background: #202020;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th, td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid #333;
        }

        th { color: #c4a46d; }

        select, button {
            padding: 12px;
            border: 0;
            border-radius: 6px;
        }

        select {
            background: #333;
            color: white;
        }

        button {
            background: #c4a46d;
            color: #151515;
            cursor: pointer;
            font-weight: bold;
        }

        .success {
            background: #164a30;
            padding: 15px;
            border-radius: 8px;
        }

        .error { color: #ff9999; }
        .table-wrap { overflow-x: auto; }
        summary { cursor: pointer; color: #c4a46d; }
    </style>
</head>

<body>

<header>
    <h1>AMAHRI</h1>
    <a href="{{ route('admin.dashboard') }}">Tableau de bord</a>
</header>

<main>
    <h2>Gestion des commandes</h2>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @error('status')
        <p class="error">{{ $message }}</p>
    @enderror

    @php
        $statuses = [
            'pending' => 'En attente',
            'confirmed' => 'Confirmée',
            'delivered' => 'Livrée',
            'cancelled' => 'Annulée'
        ];
    @endphp

    @forelse($orders as $order)

        <div class="order">

            <h3>Commande #{{ $order->id }}</h3>

            <p>Référence : {{ $order->reference }}</p>
            <p>Date : {{ $order->created_at->format('d/m/Y H:i') }}</p>
            <p>Client : {{ $order->customer_name }}</p>

            <details>
                <summary>Voir les coordonnées et produits</summary>

                <p>Téléphone : {{ $order->phone }}</p>
                <p>Ville : {{ $order->city }}</p>
                <p>Adresse : {{ $order->address }}</p>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Volume</th>
                                <th>Quantité</th>
                                <th>Total</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product_name }}</td>
                                    <td>{{ $item->size_ml }} ml</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ $item->line_total }} DH</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </details>

            <h3>Total hors livraison : {{ $order->subtotal }} DH</h3>

            <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                @csrf
                @method('PATCH')

                <select name="status" aria-label="Statut de la commande">
                    @foreach($statuses as $value => $label)
                        <option value="{{ $value }}"
                            @selected($order->status === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>

                <button type="submit">Enregistrer</button>
            </form>

        </div>

    @empty
        <p>Aucune commande.</p>
    @endforelse

    @if($orders->previousPageUrl())
        <a href="{{ $orders->previousPageUrl() }}">Précédent</a>
    @endif

    Page {{ $orders->currentPage() }} / {{ $orders->lastPage() }}

    @if($orders->nextPageUrl())
        <a href="{{ $orders->nextPageUrl() }}">Suivant</a>
    @endif

</main>

</body>
</html>
