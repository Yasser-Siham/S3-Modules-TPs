<?php
session_start();
require_once 'connexion.php';

 
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}


if ($_SESSION['role'] != 'assistante') {
    header("Location: accueil.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $date_naissance = $_POST['date_naissance'];
    $telephone = $_POST['telephone'];
    $adresse = $_POST['adresse'];

    try {
        $sql = "INSERT INTO patient (nom, prenom, date_naissance, telephone, adresse) 
                VALUES (:nom, :prenom, :date_naissance, :telephone, :adresse)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':date_naissance' => $date_naissance,
            ':telephone' => $telephone,
            ':adresse' => $adresse
        ]);

        $message = "<p style='color: green;'>Patient ajoute avec succes !</p>";
    } catch (PDOException $e) {
        $message = "<p style='color: red;'>Erreur : " . $e->getMessage() . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un patient</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Ajouter un patient</h2>
    <?= $message ?>

    <form action="ajouter_patient.php" method="POST">
        <label>Nom :</label><br>
        <input type="text" name="nom" required><br><br>

        <label>Prenom :</label><br>
        <input type="text" name="prenom" required><br><br>

        <label>Date de naissance :</label><br>
        <input type="date" name="date_naissance" required><br><br>

        <label>Telephone :</label><br>
        <input type="text" name="telephone" required><br><br>

        <label>Adresse :</label><br>
        <textarea name="adresse" required></textarea><br><br>

        <button type="submit">Ajouter</button>
    </form>

    <p><a href="liste_patients.php">Voir la liste des patients</a> | <a href="accueil.php">Retour à l'accueil</a></p>
</body>
</html>