<?php
require_once 'connexion.php';
$message = "";
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'];
    $role = $_POST['role'];
    
    $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

    try {
      
        $sql = "INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role) 
                VALUES (:nom, :prenom, :email, :mot_de_passe, :role)";
        $stmt = $pdo->prepare($sql);
        
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':prenom', $prenom);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':mot_de_passe', $mot_de_passe_hash);
        $stmt->bindParam(':role', $role); 
        $stmt->execute();
        
        $message = "<p style='color: green;'>Inscription réussie ! Vous pouvez maintenant vous connecter.</p>";
    } catch(PDOException $e) {
        $message = "<p style='color: red;'>Erreur lors de l'inscription : " . $e->getMessage() . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - Clinique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Creer un compte (Inscription)</h2>
    <?= $message ?>
    <form action="inscription.php" method="POST">
        <label>Nom :</label><br>
        <input type="text" name="nom" required><br><br>
        
        <label>Prenom :</label><br>
        <input type="text" name="prenom" required><br><br>
        
        <label>Email :</label><br>
        <input type="email" name="email" required><br><br>
        
        <label>Mot de passe :</label><br>
        <input type="password" name="mot_de_passe" required><br><br>
        
        <label>Role :</label><br>
        <select name="role" required>
            <option value="assistante">Assistante</option>
            <option value="medecin">Medecin</option>
        </select><br><br>
        
        <button type="submit">S'inscrire</button>
    </form>
    <p>Deja un compte ? <a href="login.php">Se connecter</a></p>
</body>
</html>