<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.css">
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
}
        body { margin: 0; background: #f8f9fa; }
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: var(--brown);
            position: fixed;
            top: 0; left: 0;
        }
        .sidebar-brand {
            color: white;
            font-size: 1.2rem;
            font-weight: 700;
            padding: 20px;
            border-bottom: 1px solid var(--vert-clair);
            display: block;
            text-decoration: none;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.85);
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all .2s;
            text-decoration: none;
        }
        
        .sidebar .nav-link:hover {
            background: var(background: #4a3520);
            color: white;
            border-left: 4px solid var(--vert-clair);
        }
        table {
            width:  80%;
            height: 35%;
            border-collapse: collapse;
            display:center;
            margin-left : 10%;
        }
        th, td {
            border: 1px solid #4a3520;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #c9a84c;
        }
        
        h3 {
            text-align: center;

        }
        .main { margin-left: 240px; }
        .topbar {
            background: white;
            padding: 15px 30px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .topbar h5 { margin:0; color: var(--brown); font-weight:600; }
        .page-content { padding: 30px; }
        
    </style>
</head>
<body>
    <div class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        📚 Bibliothèque
    </a>
    <nav class="mt-3">
        <a href="{{ route('member.dashboard') }}" class="nav-link">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('catalogue.index') }}" class="nav-link">
            <i class="bi bi-book"></i> catalogue
        </a>
        <a href="{{ route('historique.index') }}" class="nav-link">
            <i class="bi bi-tags"></i> Mon historique
        </a>
        
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                <i class="bi bi-box-arrow-left"></i> Déconnexion
            </button>
        </form>
    </nav>
</div>
<div class="main">
<div class="topbar">
        <h5><i>Bonjour,{{ auth()->user()->name }} 👋</i></h5>
        <span>
            <i class="bi bi-person-circle" style="color:var(--vert)"></i>
            {{ auth()->user()->name }}
        </span>
    </div>
    <h3>Historique des emprunts</h3><br>
        <table>
            <thead>
                <tr>
                    <th>Livre</th>
                    <th>Date d'emprunt</th>
                    <th>Date de retour prevue</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($emprunts as $emprunt)
                <tr>
                    <td>{{ $emprunt->livres->titre }}</td>
                    <td>{{ $emprunt->date_emprunt }}</td>
                    <td>{{ $emprunt->date_retour_prevue }}</td>
                    <td>
                        @if($emprunt->status == 'en_attente')
                        <span class="badge-attente">⏳ En attente</span>
                    @elseif($emprunt->status == 'emprunté')
                        <span class="badge-cours">📚 En cours</span>
                    @else
                        <span class="badge-retourne">✅ Retourné</span>
                    @endif
                </td>
                </tr>
                @endforeach
            </tbody>
        </table> 
</div>
</body>
</html>
