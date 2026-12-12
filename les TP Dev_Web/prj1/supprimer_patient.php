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

 
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $sql = "DELETE FROM patient WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    } catch (PDOException $e) {
        die("Erreur lors de la suppression : " . $e->getMessage());
    }
}


header("Location: liste_patients.php");
exit();
?>