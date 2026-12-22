<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un utilisateur</title>
    <style>
        body {
            font-family: sans-serif;
            max-width: 450px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f9f9f9;
            color: #333;
        }
        h1 {
            font-size: 1.5rem;
            margin-bottom: 20px;
        }
        form {
            background: white;
            padding: 25px;
            border-radius: 6px;
            border: 1px solid #ddd;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            font-size: 0.9rem;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        /* Conteneur pour aligner les deux boutons côte à côte */
        .actions {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        input[type="submit"],
        .btn-retour {
            flex: 1;
            padding: 10px;
            border-radius: 4px;
            font-size: 1rem;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            border: none;
        }
        input[type="submit"] {
            background-color: #28a745;
            color: white;
        }
        input[type="submit"]:hover {
            background-color: #218838;
        }
        .btn-retour {
            background-color: #6c757d;
            color: white;
        }
        .btn-retour:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <h1>Ajouter un utilisateur</h1>
       <?php if (isset($message)) {
            echo '<p class="message">' . htmlspecialchars($message) . '</p>';
        }?>
    <form action="index.php?action=ajouter" method="POST">
        <label for="nom">Nom :</label>
        <input type="text" name="nom" id="nom" required>

        <label for="prenom">Prénom :</label>
        <input type="text" name="prenom" id="prenom" required>

        <label for="email">Email :</label>
        <input type="email" name="email" id="email" required>

        <label for="motdepasse">Mot de passe :</label>
        <input type="password" name="motdepasse" id="motdepasse" required>

        <div class="actions">
            <input type="submit" value="Ajouter">
            <a href="index.php?action=lister" class="btn-retour">Retour</a>
        </div>
    </form>
</body>
</html>
