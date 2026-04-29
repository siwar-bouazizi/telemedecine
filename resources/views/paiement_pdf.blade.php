<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Liste des transactions</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #000;
        }

        th, td {
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2>Liste des transactions</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Montant</th>
                <th>name</th>
                <th>email</th>
                <th>numcard</th>
                <th>datecard</th>
                <th>Date</th>
                  <th>Heure</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->id }}</td>
                    <td>{{ $transaction->montant }}</td>
                    <td>{{ $transaction->name }}</td>
                    <td>{{ $transaction->email }}</td>
                    <td>{{ $transaction->numcard }}</td>
                    <td>{{ $transaction->datecard}}</td>
                     <td>{{ \Carbon\Carbon::parse($transaction->created_at)->format('d/m/Y') }}</td>
    <td>{{ \Carbon\Carbon::parse($transaction->created_at)->format('H:i:s') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Aucune transaction trouvée</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>