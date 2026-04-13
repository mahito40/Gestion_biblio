<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        form {
            max-width: 500px;
            margin: 0 auto;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <form action="{{ route('livres.update', $livres->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="titre">Titre:</label>
        <input type="text" id="titre" name="titre" value="{{ $livres->titre }}"><br><br>
        <label for="auteur">Auteur:</label>
        <input type="text" id="auteur" name="auteur" value="{{ $livres->auteur }}"><br><br>
        <label for="categories_id">Catégorie:</label>
        <input type="number" id="categories_id" name="categories_id" value="{{ $livres->categories_id }}"><br><br>
        <label for="isbn">ISBN:</label>
        <input type="text" id="isbn" name="isbn" value="{{ $livres->isbn }}"><br><br>
        <label for="exemplaires">Exemplaires disponibles:</label>
        <input type="number" id="exemplaires" name="exemplaire" value="{{ $livres->exemplaires }}"><br><br>
        <label for="annee">Année de publication:</label>
        <input type="number" id="annee" name="annee" value="{{ $livres->annee }}"><br><br>
        <label for="image">Image_couverture:</label>
        <input type="text" id="image" name="image_couverture" value="{{ $livres->image_couverture }}"><br><br>
        <button type="submit">Modifier</button>
    </form>
</body>
</html>