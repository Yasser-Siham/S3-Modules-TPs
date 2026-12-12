<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Récapitulatif</title>
</head>
<body>
<h2>Récapitulatif des informations</h2>
<?php
if(isset($_POST['nom']) && isset($_POST['prenom'])) {
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
echo "<p>Bonjour <strong>" . $prenom . " " . $nom . "</strong> !</p>";
}else{
echo "<p>Aucune donnée n'a été transmise.</p>";
}?>
<p><a href="index.php">Retour au formulaire</a></p>
</body>
</html>