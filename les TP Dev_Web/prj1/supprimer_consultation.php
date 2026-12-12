<?php
session_start();
require_once 'connexion.php';

// Verifier si l'utilisateur est connecte
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Verifier le role (seul le medecin peut supprimer une consultation)
if ($_SESSION['role'] != 'medecin') {
    header("Location: accueil.php");
    exit();
}

// Supprimer la consultation si l'id est present dans l'URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $sql = "DELETE FROM consultation WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    } catch (PDOException $e) {
        die("Erreur lors de la suppression : " . $e->getMessage());
    }
}

header("Location: liste_consultations.php");
exit();
?>