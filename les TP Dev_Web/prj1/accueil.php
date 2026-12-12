<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - Clinique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Bienvenue <?= htmlspecialchars($_SESSION['prenom'] . " " . $_SESSION['nom']) ?></h2>
    <p>Role : <strong><?= htmlspecialchars($_SESSION['role']) ?></strong></p>

    <hr>
    <h3>Menu</h3>
    <ul>
        <li><a href="accueil.php">Accueil</a></li>

        <li>Gestion des patients
            <ul>
                <li><a href="ajouter_patient.php">Ajouter un patient</a></li>
                <li><a href="liste_patients.php">Liste des patients</a></li>
            </ul>
        </li>

        <li>Gestion des consultations
            <ul>
                <li><a href="ajouter_consultation.php">Ajouter une consultation</a></li>
                <li><a href="liste_consultations.php">Liste des consultations</a></li>
            </ul>
        </li>

        <?php if ($_SESSION['role'] == 'medecin'): ?>
        <li>Gestion des utilisateurs
            <ul>
                <li><a href="inscription.php">Ajouter un utilisateur</a></li>
                <li><a href="liste_utilisateurs.php">Liste des utilisateurs</a></li>
            </ul>
        </li>
        <?php endif; ?>

        <li><a href="deconnexion.php">Deconnexion</a></li>
    </ul>
</body>
</html>