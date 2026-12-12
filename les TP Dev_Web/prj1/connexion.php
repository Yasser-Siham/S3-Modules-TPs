<?php
// Les informations de connexion a la base de donnees
$serveur = "127.0.0.1";
$port = "3307";
$base_de_donnees = "gestion_clinique";
$utilisateur = "root";
$mot_de_passe = ""; // Khawya f XAMPP par defaut

try {
    // Creation de l'objet PDO pour la connexion
$pdo = new PDO("mysql:host=$serveur;port=$port;dbname=$base_de_donnees;charset=utf8", $utilisateur, $mot_de_passe);
    // Configuration de PDO pour afficher les erreurs SQL sous forme d'exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    

//echo "Connexion reussie a la base de donnes gestion_clinique !";
} catch(PDOException $e) {
    
    die("Erreur de connexion a la base de donnees : " . $e->getMessage());
}
?>