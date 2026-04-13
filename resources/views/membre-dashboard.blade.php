<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
    :root {
    --cream: #f5f0e8;
    --parchment: #ede4d0;
    --ink: #1c1c1e;
    --brown: #6b4c2a;
    --brown-dark: #4a3520;
    --brown-light: #8a6035;
    --gold: #c9a84c;
    --muted: #7a6f61;
}
        body { margin: 0; background: #f8f9fa; }

        /* SIDEBAR */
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

        /* CONTENU */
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

        /* STATS */
        .stat-card {
            border-radius: 12px;
            padding: 25px;
            color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,.1);
            transition: transform .2s;
            text-decoration: none;
            display: block;
        }
        
        .stat-card {
            width: 160px;
            height: 160px;
            border-radius: 12px;
            padding: 20px;
            color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,.1);
            transition: transform .2s;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-left: 10%;
            margin-top:10%;
        }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-card .number { font-size: 2rem; font-weight: 700; }
        .stat-card .label { font-size: .8rem; opacity: .9; margin-top: 5px; }
        .stat-card i { font-size: 1.8rem; margin-bottom: 8px; }
        .card-emprunts { background: linear-gradient(135deg, var(--brown-dark), var(--brown)); }
        .card-encours { background: linear-gradient(135deg, var(--brown), var(--brown-light)); }
        .card-retournes { background: linear-gradient(135deg, var(--brown-light), var(--gold)); }

    </style>
</head>
<body>

<!-- SIDEBAR -->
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
    <!-- TOPBAR -->
    <div class="topbar">
        <h5><i>Bonjour,{{ auth()->user()->name }} 👋</i></h5>
        <span>
            <i class="bi bi-person-circle" style="color:var(--vert)"></i>
            {{ auth()->user()->name }}
        </span>
    </div>
        <div class="d-flex gap-4 mb-4 ">
            <a href="{{ route('mes.emprunts') }}" class="stat-card card-emprunts">
                <i class="bi bi-book"></i>
                <div class="number">{{ $totalEmprunts }}</div>
                <div class="label">Total Emprunts</div>
            </a>
            <a href="{{ route('mes.emprunts') }}" class="stat-card card-encours">
                <i class="bi bi-arrow-left-right"></i>
                <div class="number">{{ $enCours }}</div>
                <div class="label">En cours</div>
            </a>
            <a href="{{ route('mes.emprunts') }}" class="stat-card card-retournes">
                <i class="bi bi-check-circle"></i>
                <div class="number">{{ $retournes }}</div>
                <div class="label">Retournés</div>
            </a>
        </div>
        
</div>