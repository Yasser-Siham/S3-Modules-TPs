<?php
session_start();
require_once 'connexion.php';

// Verifier si l'utilisateur est connecte
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Verifier le role (seul le medecin peut ajouter une consultation)
if ($_SESSION['role'] != 'medecin') {
    header("Location: accueil.php");
    exit();
}

$message = "";

// Recuperer la liste des patients et des medecins
$patients = $pdo->query("SELECT id, nom, prenom FROM patient")->fetchAll(PDO::FETCH_ASSOC);
$medecins = $pdo->query("SELECT id, nom, prenom FROM utilisateur WHERE role = 'medecin'")->fetchAll(PDO::FETCH_ASSOC);

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date_consultation = $_POST['date_consultation'];
    $motif = $_POST['motif'];
    $diagnostic = $_POST['diagnostic'];
    $id_patient = $_POST['id_patient'];
    $id_medecin = $_POST['id_medecin'];

    try {
        $sql = "INSERT INTO consultation (date_consultation, motif, diagnostic, id_patient, id_medecin) 
                VALUES (:date_consultation, :motif, :diagnostic, :id_patient, :id_medecin)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':date_consultation' => $date_consultation,
            ':motif' => $motif,
            ':diagnostic' => $diagnostic,
            ':id_patient' => $id_patient,
            ':id_medecin' => $id_medecin
        ]);

        $message = "<p style='color: green;'>Consultation ajoutée avec succès !</p>";
    } catch (PDOException $e) {
        $message = "<p style='color: red;'>Erreur : " . $e->getMessage() . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une consultation</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Ajouter une consultation</h2>
    <?= $message ?>

    <form action="ajouter_consultation.php" method="POST">
        <label>Date et heure de la consultation :</label><br>
        <input type="datetime-local" name="date_consultation" required><br><br>

        <label>Patient :</label><br>
        <select name="id_patient" required>
            <option value="">-- Choisir un patient --</option>
            <?php foreach ($patients as $p): ?>
                <option value="<?= $p['id'] ?>">
                    <?= htmlspecialchars($p['nom'] . " " . $p['prenom']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Medecin :</label><br>
        <select name="id_medecin" required>
            <option value="">-- Choisir un medecin --</option>
            <?php foreach ($medecins as $m): ?>
                <option value="<?= $m['id'] ?>">
                    Dr. <?= htmlspecialchars($m['nom'] . " " . $m['prenom']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Motif :</label><br>
        <input type="text" name="motif" required><br><br>

        <label>Diagnostic :</label><br>
        <textarea name="diagnostic" required></textarea><br><br>

        <button type="submit">Enregistrer</button>
    </form>

    <p><a href="liste_consultations.php">Voir la liste des consultations</a> | <a href="accueil.php">Retour a l'accueil</a></p>
</body>
</html>