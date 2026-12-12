<?php
session_start();
require_once 'connexion.php';

// Verifier si l'utilisateur est connecte
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Verifier le role (seul le medecin peut modifier une consultation)
if ($_SESSION['role'] != 'medecin') {
    header("Location: accueil.php");
    exit();
}

// Recuperer l'id de la consultation depuis l'URL
$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: liste_consultations.php");
    exit();
}

$message = "";

// Recuperer la liste des patients et des medecins pour les <select>
$patients = $pdo->query("SELECT id, nom, prenom FROM patient")->fetchAll(PDO::FETCH_ASSOC);
$medecins = $pdo->query("SELECT id, nom, prenom FROM utilisateur WHERE role = 'medecin'")->fetchAll(PDO::FETCH_ASSOC);

// Traitement de la modification (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date_consultation = $_POST['date_consultation'];
    $motif = trim($_POST['motif']);
    $diagnostic = trim($_POST['diagnostic']);
    $id_patient = $_POST['id_patient'];
    $id_medecin = $_POST['id_medecin'];

    try {
        $sql = "UPDATE consultation
                SET date_consultation = :date_consultation,
                    motif = :motif,
                    diagnostic = :diagnostic,
                    id_patient = :id_patient,
                    id_medecin = :id_medecin
                WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':date_consultation' => $date_consultation,
            ':motif' => $motif,
            ':diagnostic' => $diagnostic,
            ':id_patient' => $id_patient,
            ':id_medecin' => $id_medecin,
            ':id' => $id
        ]);

        $message = "<p style='color: green;'>Consultation modifiée avec succès ! <a href='liste_consultations.php'>Retour à la liste</a></p>";
    } catch (PDOException $e) {
        $message = "<p style='color: red;'>Erreur : " . $e->getMessage() . "</p>";
    }
}

// Recuperer les informations actuelles de la consultation
$stmt = $pdo->prepare("SELECT * FROM consultation WHERE id = :id");
$stmt->execute([':id' => $id]);
$consultation = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$consultation) {
    die("Consultation introuvable.");
}

// Formater la date pour l'input datetime-local (YYYY-MM-DDTHH:MM)
$date_formatted = date('Y-m-d\TH:i', strtotime($consultation['date_consultation']));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une consultation</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Modifier la consultation</h2>
    <?= $message ?>

    <form action="" method="POST">
        <label>Date et heure de la consultation :</label><br>
        <input type="datetime-local" name="date_consultation" value="<?= $date_formatted ?>" required><br><br>

        <label>Patient :</label><br>
        <select name="id_patient" required>
            <?php foreach ($patients as $p): ?>
                <option value="<?= $p['id'] ?>" <?= ($p['id'] == $consultation['id_patient']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['nom'] . " " . $p['prenom']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Médecin :</label><br>
        <select name="id_medecin" required>
            <?php foreach ($medecins as $m): ?>
                <option value="<?= $m['id'] ?>" <?= ($m['id'] == $consultation['id_medecin']) ? 'selected' : '' ?>>
                    Dr. <?= htmlspecialchars($m['nom'] . " " . $m['prenom']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Motif :</label><br>
        <input type="text" name="motif" value="<?= htmlspecialchars($consultation['motif']) ?>" required><br><br>

        <label>Diagnostic :</label><br>
        <textarea name="diagnostic" required><?= htmlspecialchars($consultation['diagnostic']) ?></textarea><br><br>

        <button type="submit">Mettre à jour</button>
        <a href="liste_consultations.php">Annuler</a>
    </form>
</body>
</html>