<?php
session_start();
require_once 'connexion.php';

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM patient";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des patients</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Liste des patients</h2>

    <?php if ($_SESSION['role'] == 'assistante'): ?>
        <p><a href="ajouter_patient.php">+ Ajouter un nouveau patient</a></p>
    <?php endif; ?>

    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prenom</th>
            <th>Date de naissance</th>
            <th>Telephone</th>
            <th>Adresse</th>
            <?php if ($_SESSION['role'] == 'assistante'): ?>
                <th>Actions</th>
            <?php endif; ?>
        </tr>

        <?php foreach ($patients as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['nom']) ?></td>
            <td><?= htmlspecialchars($p['prenom']) ?></td>
            <td><?= htmlspecialchars($p['date_naissance']) ?></td>
            <td><?= htmlspecialchars($p['telephone']) ?></td>
            <td><?= htmlspecialchars($p['adresse']) ?></td>
            <?php if ($_SESSION['role'] == 'assistante'): ?>
            <td>
                <a href="modifier_patient.php?id=<?= $p['id'] ?>">Modifier</a> |
                <a href="supprimer_patient.php?id=<?= $p['id'] ?>" onclick="return confirm('Voulez-vous vraiment supprimer ce patient ?')">Supprimer</a>
            </td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="accueil.php">Retour a l'accueil</a></p>
</body>
</html>