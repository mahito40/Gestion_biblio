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
            background:#4a3520;
            color: white;
            border-left: 4px solid var(--vert-clair);
        }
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
        h1 {
            text-align: center;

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
       <h1>Liste des emprunts</h1>
       <a href="{{ route('emprunts.pdf') }}" 
       style="background: #4a3520; color: white; padding: 10px 20px; border: none; border-radius: 4px; text-decoration: none;  margin-left: 80%;"
           class="n">
         📄 Exporter PDF retards
     </a><br><br>
       <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>livres</th>
                    <th>Membre</th>
                    <th>Date Emprunt</th>
                    <th>Date Retour</th>
                    <th>Status</th>
                    <th>Rappel</th>
                </tr>
            </thead>
            <tbody>
                @foreach($emprunts as $emprunt)
                <tr>
                    <td>{{ $emprunt->id }}</td>
                    <td>{{ $emprunt->livres->titre ??'N/A' }}</td>
                    <td>{{ $emprunt->user-> name ??'N/A'}}</td>
                    <td>{{ $emprunt->date_emprunt }}</td>
                    <td>{{ $emprunt->date_retour_prevue }}</td>
                    <td>
                        @if($emprunt->status == 'en_attente')
                        <span style="color:orange">En attente</span>
                         <form action="{{ route('emprunts.emprunter', $emprunt->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" style="background-color: green; color: white; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer;">Emprunter</button>
                        </form>
                        @elseif($emprunt->status == 'emprunté')
                        <span style="color:blue">En cours</span>
                            <form action="{{ route('emprunts.retourner', $emprunt->id) }}" method="POST" style="display:inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" style="background-color: red; color: white; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer;">Retourner</button>
                            </form>
                        @else
                        <span style="background-color: gray; color: white; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer;">Retourné</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('emprunts.rappel', $emprunt->id) }}" method="POST">
                              @csrf
                              <button type="submit" class="btn btn-warning">Envoyer rappel</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
       </table>
</body>
</html>