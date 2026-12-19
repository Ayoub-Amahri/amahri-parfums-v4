<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | AMAHRI Admin</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #141414;
            color: #f5f1e7;
            font-family: Arial, sans-serif;
        }

        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 22px 5%;
            background: #1d1d1d;
            border-bottom: 1px solid #38332a;
        }

        .logo {
            color: #c4a46d;
            font-family: Georgia, serif;
            font-size: 26px;
            letter-spacing: 5px;
        }

        button {
            background: #c4a46d;
            color: #141414;
            border: 0;
            padding: 12px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        main {
            max-width: 1300px;
            margin: auto;
            padding: 40px 25px;
        }

        .muted { color: #aaa; }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 18px;
            margin: 30px 0;
        }

        .card {
            background: #1e1e1e;
            border: 1px solid #38332a;
            border-radius: 12px;
            padding: 24px;
        }

        .number {
            font-size: 32px;
            color: #c4a46d;
            margin-top: 14px;
            font-weight: bold;
        }

        .table-box {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            border-bottom: 1px solid #333;
            text-align: left;
        }

        th { color: #c4a46d; }

        .status {
            padding: 6px 10px;
            border-radius: 5px;
            background: #42381f;
            color: #edd097;
            white-space: nowrap;
        }
    </style>
</head>

<body>

<header>
    <div class="logo">AMAHRI</div>

    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button>Déconnexion</button>
    </form>
</header>

<main>

    <h1>Tableau de bord</h1>

    <p class="muted">
        Bienvenue, {{ auth()->user()->name }}
    </p>

    <div class="stats">

        <div class="card">
            Produits
            <div class="number">{{ $productsCount }}</div>
        </div>

        <div class="card">
            Commandes
            <div class="number">{{ $ordersCount }}</div>
        </div>

        <div class="card">
            En attente
            <div class="number">{{ $pendingCount }}</div>
        </div>

        <div class="card">
            Montant en attente
            <div class="number">
                {{ number_format($pendingTotal, 2, ',', ' ') }} DH
            </div>
        </div>

    </div>

    <section class="card">

        <h2>Commandes récentes</h2>
        <a href="{{ route('admin.orders') }}"
   style="display:inline-block;background:#c4a46d;color:#151515;padding:12px 20px;border-radius:6px;text-decoration:none;">
    Gérer les commandes
</a>

<a href="{{ route('admin.products') }}"
   style="display:inline-block;background:#c4a46d;color:#151515;padding:12px 20px;border-radius:6px;text-decoration:none;">
    Gérer les produits
</a>

        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td>{{ $order->reference }}</td>

                            <td>{{ $order->subtotal }} DH</td>

                            <td>
                                <span class="status">
                                    {{ $order->status === 'pending'
                                        ? 'En attente'
                                        : $order->status }}
                                </span>
                            </td>

                            <td>
                                {{ $order->created_at->format('d/m/Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Aucune commande.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

</main>

</body>
</html>