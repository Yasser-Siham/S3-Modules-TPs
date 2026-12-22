<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
    font-family: sans-serif;
    max-width: 800px;
    margin: 40px auto;
    padding: 0 20px;
    color: #333;
}

/* Lien d'ajout */
.btn-add {
    display: inline-block;
    margin-bottom: 20px;
    padding: 8px 14px;
    background-color: #28a745;
    color: white;
    text-decoration: none;
    border-radius: 4px;
}

/* Tableau */
table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f4f4f4;
}

/* Liens d'actions */
.edit, .delete {
    text-decoration: none;
    margin-right: 10px;
    font-weight: bold;
}

.edit { color: #007bff; }
.delete { color: #dc3545; }

    </style>
    <title>Page d'accueil</title>
</head>
<body>
    <h1>Page d'accueil</h1>
    <a href="index.php?action=ajouter" class="btn-add">ajouter un nouvel utilisateur</a>
    <a href="index.php?action=chatbot" class="btn-add" style="background-color: #2455c3">Assistant IA</a>
    <table border="1">
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
        <?php foreach($utilisateurs as $u): ?>
            <tr>
                <td><?= htmlspecialchars($u["nom"], ENT_QUOTES, "UTF-8") ?></td>
                <td><?= htmlspecialchars($u["prenom"], ENT_QUOTES, "UTF-8") ?></td>
                <td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
                <td>
    <a href="index.php?action=modifier&id=<?= $u['id'] ?>" class="edit">Modifier</a>
<form action="index.php?action=supprimer&id=<?= $u['id'] ?>" method="POST" style="display:inline;">
<input type="hidden" name="id" value="<?= $u['id'] ?>">    
<input type="submit" value="Supprimer" class="delete" onclick="return confirm('Supprimer cet utilisateur ?')">
</form>                
</td>
            </tr>
        <?php endforeach; ?>
    </table>                
</body>
</html>
