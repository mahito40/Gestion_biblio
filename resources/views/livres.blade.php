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
         .stat-card {
            border-radius: 12px;
            padding: 25px;
            color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,.1);
            transition: transform .2s;
            text-decoration: none;
            display: block;
        }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-card .number { font-size: 2.5rem; font-weight: 700; }
        .stat-card .label { font-size: .9rem; opacity: .9; }
        .stat-card i { font-size: 2rem; opacity: .8; }
        .card-livres { background: linear-gradient(135deg, #6b4c2a, #c9a84c); }
        .card-membres { background: linear-gradient(135deg, #4a3520, #6b4c2a); }
        .card-emprunts { background: linear-gradient(135deg, #8a6035, #c9a84c); }
        .card-categories { background: linear-gradient(135deg, #6b4c2a, #8a6035); }
        table {
            width:  50%;
            height: 35%;
            border-collapse: collapse;
            display:center;
            margin-left : 30%;
        }
        th, td {
            border: 1px solid #4a3520;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #c9a84c;
        }
        .action-icon {
            color:  #8a6035;
        }
        h1 {
            text-align: center;

        }
         h3, .v{
            margin-left: 80%;
        }
    </style>
</head>
<body>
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
    <h1>Gestion des livres</h1><br>
    <label for="" class="v">hello</label>
    <a href="{{route('livre.create')}}"><button>Ajouter un livre</button></a><br><br>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Category</th>
                    <th>ISBN</th>
                    <th>Exemplaires</th>
                    <th>Année</th>
                    <th>Image de Couverture</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($livres as $livre)
                <tr>
                    <td>{{ $livre->id }}</td>
                    <td>{{ $livre->titre }}</td>
                    <td>{{ $livre->auteur }}</td>
                    <td>{{ $livre->categorie->nom }}</td>
                    <td>{{ $livre->isbn }}</td>
                    <td>{{ $livre->exemplaire }}</td>
                    <td>{{ $livre->annee }}</td>
                    <td><img src="{{ asset('storage/' .$livre->image_couverture) }}" width="80" height="60"></td>
                    <td>
                         <a href="{{route('livres.edit',$livre->id)}}" >
                            <i class="bi bi-pencil action-icon" title="Modifier"></i>
                         </a>
                                <form action="{{route('livres.destroy', $livre->id)}}" method="POST">
                                @csrf
                                @method('DELETE')
                        <button type="submit" style="border:none; background:none;"
                                onclick="return confirm('Voulez-vous vraiment supprimer ce livres ?')">
                                <i class="bi bi-trash action-icon" title="Supprimer"></i>
                        </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table> 
        {{ $livres->links() }}
</body>
</html>
