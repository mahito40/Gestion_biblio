<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
    :root {
    --cream: #f5f0e8;
    --parchment: #ede4d0;
    --ink: #1c1c1e;
    --brown: #6b4c2a;
    --gold: #c9a84c;
    --muted: #7a6f61;
    --dark: #4a3520
  }
        body { margin: 0; background: #f8f9fa; }
        h1 { color: #4a3520; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #6b4c2a; color: white; padding: 8px; }
        td { border: 1px solid #ddd; padding: 8px; }
        tr:nth-child(even) { background: #f5f0e8; }
        .date { color: red; font-weight: bold; }
        
    </style>
</head>
<body>
       <h1>Liste des emprunts</h1><br><br>
       <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>livres</th>
                    <th>Membre</th>
                    <th>Date Emprunt</th>
                    <th>Date Retour</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($emprunts as $emprunt)
                <tr>
                    <td>{{ $emprunt->id }}</td>
                    <td>{{ $emprunt->livres->titre ??'N/A' }}</td>
                    <td>{{ $emprunt->user-> name ??'N/A'}}</td>
                    <td>{{ $emprunt->date_emprunt }}</td>
                    <td  class="date">{{ $emprunt->date_retour_prevue }}</td>
                    <td class="date">{{ now()->diffInDays($emprunt->date_retour_prevue) }} jours</td>
                </tr>
                @endforeach
            </tbody>
       </table>
</body>
</html>