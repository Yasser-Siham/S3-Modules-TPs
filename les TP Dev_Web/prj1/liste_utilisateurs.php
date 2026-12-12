<?php
session_start();
require_once 'connexion.php';

// Verifier si l'utilisateur est connecte
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Verifier le role (seul le medecin peut gerer les utilisateurs)
if ($_SESSION['role'] != 'medecin') {
    header("Location: accueil.php");
    exit();
}

// Recuperer tous les utilisateurs
$sql = "SELECT id, nom, prenom, email, role FROM utilisateur";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$utilisateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des utilisateurs</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Liste des utilisateurs</h2>
    <p><a href="inscription.php">+ Ajouter un utilisateur</a></p>

    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prenom</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($utilisateurs as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['nom']) ?></td>
            <td><?= htmlspecialchars($u['prenom']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['role']) ?></td>
            <td>
                <a href="modifier_utilisateur.php?id=<?= $u['id'] ?>">Modifier</a>
                <?php if ($u['id'] != $_SESSION['id']): ?>
                    | <a href="supprimer_utilisateur.php?id=<?= $u['id'] ?>" onclick="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?')">Supprimer</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="accueil.php">Retour a l'accueil</a></p>
</body>
</html>