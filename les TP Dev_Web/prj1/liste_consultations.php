<?php
session_start();
require_once 'connexion.php';

// Verifier si l'utilisateur est connecte
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Recuperer les consultations avec les noms du patient et du medecin
$sql = "SELECT c.id, c.date_consultation, c.motif, c.diagnostic,
               p.nom AS patient_nom, p.prenom AS patient_prenom,
               u.nom AS medecin_nom, u.prenom AS medecin_prenom
        FROM consultation c
        INNER JOIN patient p ON c.id_patient = p.id
        INNER JOIN utilisateur u ON c.id_medecin = u.id
        ORDER BY c.date_consultation DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$consultations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des consultations</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Liste des consultations</h2>

    <?php if ($_SESSION['role'] == 'medecin'): ?>
        <p><a href="ajouter_consultation.php">+ Ajouter une consultation</a></p>
    <?php endif; ?>

    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Date</th>
            <th>Patient</th>
            <th>Medecin</th>
            <th>Motif</th>
            <th>Diagnostic</th>
            <?php if ($_SESSION['role'] == 'medecin'): ?>
                <th>Actions</th>
            <?php endif; ?>
        </tr>

        <?php foreach ($consultations as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= htmlspecialchars($c['date_consultation']) ?></td>
            <td><?= htmlspecialchars($c['patient_nom'] . " " . $c['patient_prenom']) ?></td>
            <td>Dr. <?= htmlspecialchars($c['medecin_nom'] . " " . $c['medecin_prenom']) ?></td>
            <td><?= htmlspecialchars($c['motif']) ?></td>
            <td><?= htmlspecialchars($c['diagnostic']) ?></td>
            <?php if ($_SESSION['role'] == 'medecin'): ?>
            <td>
                <a href="modifier_consultation.php?id=<?= $c['id'] ?>">Modifier</a> |
                <a href="supprimer_consultation.php?id=<?= $c['id'] ?>" onclick="return confirm('Voulez-vous vraiment supprimer cette consultation ?')">Supprimer</a>
            </td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="accueil.php">Retour à l'accueil</a></p>
</body>
</html>