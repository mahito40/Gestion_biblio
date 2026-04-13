<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue Bibliothèque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --brown: #6b4c2a;
            --brown-dark: #4a3520;
            --brown-light: #8a6035;
            --gold: #c9a84c;
            --cream: #f5f0e8;
            --parchment: #ede4d0;
        }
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
        body { background-color: var(--cream); font-family: 'Georgia', serif; }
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

        .navbar-custom { background: var(--brown-dark); padding: 15px 30px; }
        .navbar-brand-custom { color: var(--gold) !important; font-size: 1.4rem; font-weight: 700; text-decoration: none; }
        .btn-login { background: var(--gold); color: var(--brown-dark); border: none; padding: 8px 20px; border-radius: 4px; font-weight: 600; text-decoration: none; }

        .search-bar { background: var(--parchment); padding: 20px 30px; border-bottom: 2px solid var(--gold); }
        .search-bar input { border: 1.5px solid var(--gold); background: white; padding: 10px 15px; border-radius: 6px 0 0 6px; width: 30%; margin-left:70%; }
        .btn-search { background: var(--brown); color: white; border: none; padding: 10px 20px; border-radius: 0 6px 6px 0; }

        .book-card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(107,76,42,.15); transition: transform .3s, box-shadow .3s; border: 1px solid var(--parchment); }
        .book-card:hover { transform: translateY(-8px); box-shadow: 0 12px 30px rgba(107,76,42,.25); }
        .book-img-wrapper { overflow: hidden; height: 220px; position: relative; }
        .book-img-wrapper img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s; }
        .book-card:hover .book-img-wrapper img { transform: scale(1.08); }
        .book-badge { position: absolute; top: 10px; right: 10px; background: var(--gold); color: var(--brown-dark); padding: 4px 10px; border-radius: 20px; font-size: .75rem; font-weight: 700; }
        .book-body { padding: 18px; }
        .book-title { font-size: 1rem; font-weight: 700; color: var(--brown-dark); margin-bottom: 4px; }
        .book-author { color: var(--brown-light); font-size: .85rem; margin-bottom: 8px; font-style: italic; }
        .book-category { display: inline-block; background: var(--parchment); color: var(--brown); padding: 3px 10px; border-radius: 20px; font-size: .75rem; margin-bottom: 10px; }
        .book-meta { font-size: .8rem; color: #888; margin-bottom: 12px; }
        .btn-emprunter { background: linear-gradient(135deg, var(--brown), var(--brown-light)); color: white; border: none; padding: 8px 0; border-radius: 6px; font-weight: 600; width: 100%; transition: opacity .2s; }
        .btn-emprunter:hover { opacity: .9; color: white; }
        .btn-login-required { background: transparent; color: var(--brown); border: 1.5px solid var(--brown); padding: 8px 0; border-radius: 6px; font-weight: 600; width: 100%; transition: all .2s; }
        .btn-login-required:hover { background: var(--brown); color: white; }
        .section-title { color: var(--brown-dark); font-size: 1.5rem; font-weight: 700; border-left: 4px solid var(--gold); padding-left: 12px; margin-bottom: 25px; }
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

<!-- SEARCH -->
<div class="search-bar">
    <div class="container">
        <form method="GET" action="{{ route('welcome') }}">
            <div class="d-flex">
                <input type="text" name="search" placeholder="Rechercher par titre, auteur ou catégorie..." value="{{ request('search') }}">
                <button type="submit" class="btn-search">🔍 Rechercher</button>
            </div>
        </form>
    </div>
</div>

<!-- CATALOGUE -->
<div class="container mt-4 pb-5">
    <h2 class="section-title">Tous les livres</h2>
    <div class="row g-4">
        @foreach($livres as $livre)
        <div class="col-md-3">
            <div class="book-card">
                <div class="book-img-wrapper">
                    <img src="{{ asset('storage/' . $livre->image_couverture) }}"
                         alt="{{ $livre->titre }}"
                         onerror="this.src='https://via.placeholder.com/300x400?text=No+Image'">
                    <span class="book-badge">{{ $livre->exemplaire }} dispo</span>
                </div>
                <div class="book-body">
                    <div class="book-title">{{ $livre->titre }}</div>
                    <div class="book-author">{{ $livre->auteur }}</div>
                    <span class="book-category">{{ optional($livre->categorie)->nom }}</span>
                    <div class="book-meta">📅 {{ $livre->annee }} • ISBN: {{ $livre->isbn }}</div>

                    @auth
                        @if(auth()->user()->role === 'member')
                            <form action="{{ route('emprunts.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="livres_id" value="{{ $livre->id }}">
                                <button type="submit" class="btn btn-emprunter">Emprunter</button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('register') }}" class="btn btn-login-required">
                            Emprunter
                        </a>
                    @endauth
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
</div>
{{ $livres->links() }}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>