<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background: #eee; }
        h2 { text-align: center; }
        .total { font-weight: bold; margin-top: 20px; font-size: 18px; }
    </style>
</head>
<body>

<h2>Suivi Financier des Élèves</h2>

<table>
    <thead>
        <tr>
            <th>Noms & Prenom</th>
            <th>Total Payé</th>
        </tr>
    </thead>

    <tbody>
        @foreach($students as $student)
            <tr>
                <td>{{ $student->nom }} {{ $student->prenom }}</td>
                <td>{{ number_format($student->payments->sum('montant'), 0, ',', ' ') }} FCFA</td>
            </tr>
        @endforeach
    </tbody>
</table>

<p class="total">
    Total Général : {{ number_format($totalGeneral, 0, ',', ' ') }} FCFA
</p>

</body>
</html>
