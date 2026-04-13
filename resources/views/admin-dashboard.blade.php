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
            width: 200px;
            height: 160px;
            border-radius: 12px;
            padding: 25px;
            color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,.1);
            transition: transform .2s;
            text-decoration: none;
            display: block;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-left: 10%;
        }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-card .number { font-size: 2.5rem; font-weight: 700; }
        .stat-card .label { font-size: .9rem; opacity: .9; }
        .stat-card i { font-size: 2rem; opacity: .8; }
        .card-livres { background: linear-gradient(135deg, #6b4c2a, #c9a84c); }
        .card-membres { background: linear-gradient(135deg, #4a3520, #6b4c2a); margin-left:-120%; margin-top:110%}
        .card-emprunts { background: linear-gradient(135deg, #8a6035, #c9a84c); margin-left:180%;}
        .card-categories { background: linear-gradient(135deg, #6b4c2a, #8a6035); margin-left:90%;}
        .v{
            width: 20%;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        📚 BiblioAdmin
    </a>
    <nav class="mt-3">
        <a href="{{ route('admin.dashboard') }}" class="nav-link">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('livres.index') }}" class="nav-link">
            <i class="bi bi-book"></i> Livres
        </a>
        <a href="{{ route('categories.index') }}" class="nav-link">
            <i class="bi bi-tags"></i> Catégories
        </a>
        <a href="{{ route('emprunts.index') }}" class="nav-link">
            <i class="bi bi-arrow-left-right"></i> Emprunts
        </a>
        <a href="{{ route('user.index') }}" class="nav-link">
            <i class="bi bi-people"></i> Membres
        </a>
        <div style="border-top:1px solid var(--vert-clair);margin:20px 0"></div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                <i class="bi bi-box-arrow-left"></i> Déconnexion
            </button>
        </form>
    </nav>
</div>

<!-- CONTENU PRINCIPAL -->
<div class="main">
    <!-- TOPBAR -->
    <div class="topbar">
        <h5>Tableau de bord</h5>
        <span>
            <i class="bi bi-person-circle" style="color:var(--vert)"></i>
            {{ auth()->user()->name }}
        </span>
    </div>

    <!-- STATS -->
    <div class="page-content">
        <div class="row g-2">
            <div class="v">
                <a href="{{ route('livres.index') }}" class="stat-card card-livres">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="number">{{ $totalLivres }}</div>
                            <div class="label">Livres</div>
                        </div>
                        <i class="bi bi-book"></i>
                    </div>
                </a>
            </div>
            <div class="v">
                <a href="{{ route('categories.index') }}" class="stat-card card-categories">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="number">{{ $totalCategories }}</div>
                            <div class="label">Catégories</div>
                        </div>
                        <i class="bi bi-tags"></i>
                    </div>
                </a>
            </div>
            <div class="v">
                <a href="{{ route('emprunts.index') }}" class="stat-card card-emprunts">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="number">{{ $totalEmprunts }}</div>
                            <div class="label">Emprunts</div>
                        </div>
                        <i class="bi bi-arrow-left-right"></i>
                    </div>
                </a>
            </div>
            <div class="v">
                <a href="{{ route('user.index') }}" class="stat-card card-membres">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="number">{{ $totalMembres }}</div>
                            <div class="label">Membres</div>
                        </div>
                        <i class="bi bi-people"></i>
                    </div>
                </a>
            </div>
               
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>