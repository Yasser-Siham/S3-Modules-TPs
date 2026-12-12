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

// 2.  
$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: liste_patients.php");
    exit();
}

$message = "";

// 3. 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $date_naissance = $_POST['date_naissance'];
    $telephone = trim($_POST['telephone']);
    $adresse = trim($_POST['adresse']);

    try {
        $sql = "UPDATE patient 
                SET nom = :nom, prenom = :prenom, date_naissance = :date_naissance, 
                    telephone = :telephone, adresse = :adresse 
                WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':date_naissance' => $date_naissance,
            ':telephone' => $telephone,
            ':adresse' => $adresse,
            ':id' => $id
        ]);

        $message = "<p style='color: green;'>Patient modifia avec succes ! <a href='liste_patients.php'>Retour a la liste</a></p>";
    } catch (PDOException $e) {
        $message = "<p style='color: red;'>Erreur : " . $e->getMessage() . "</p>";
    }
}

// 4. 
$stmt = $pdo->prepare("SELECT * FROM patient WHERE id = :id");
$stmt->execute([':id' => $id]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$patient) {
    die("Patient introuvable.");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un patient</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Modifier le patient</h2>
    <?= $message ?>

    <form action="" method="POST">
        <label>Nom :</label><br>
        <input type="text" name="nom" value="<?= htmlspecialchars($patient['nom']) ?>" required><br><br>

        <label>Prenom :</label><br>
        <input type="text" name="prenom" value="<?= htmlspecialchars($patient['prenom']) ?>" required><br><br>

        <label>Date de naissance :</label><br>
        <input type="date" name="date_naissance" value="<?= htmlspecialchars($patient['date_naissance']) ?>" required><br><br>

        <label>Telephone :</label><br>
        <input type="text" name="telephone" value="<?= htmlspecialchars($patient['telephone']) ?>" required><br><br>

        <label>Adresse :</label><br>
        <textarea name="adresse" required><?= htmlspecialchars($patient['adresse']) ?></textarea><br><br>

        <button type="submit">Mettre a jour</button>
        <a href="liste_patients.php">Annuler</a>
    </form>
</body>
</html>