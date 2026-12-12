<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // كنتأكدو بلي تكليكا على الزر ديال Inscription
    if (isset($_POST['inscription'])) {
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $email = $_POST['email'];
        $motdepass = $_POST['motdepass'];
        
        // رفع الملف (Upload)
        if (isset($_FILES['fichier']) && $_FILES['fichier']['error'] == 0) {
            $nom_fichier = $_FILES['fichier']['name'];
            $tmp_fichier = $_FILES['fichier']['tmp_name'];
            move_uploaded_file($tmp_fichier, "uploads/" . $nom_fichier);
        }

        // معلومات الاتصال بقاعدة البيانات
        $servername = "localhost";
        $dbname = "practice";
        $username = "root";
        $pwd = "";

        try {
            $conex = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $pwd);
            $conex->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // استعمال prepare و execute باش تفادى الأخطاء وتدخل المتغيرات بطريقة صحيحة
            $sql = "INSERT INTO utilisateurs(nom, prenom, email, mot_de_pass) VALUES (:nom, :prenom, :email, :motdepass)";
            $stmt = $conex->prepare($sql);
            $stmt->execute([
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':email' => $email,
                ':motdepass' => $motdepass
            ]);
            
            // تسجيل الكوكي بالسمية ملي كدوز العملية بنجاح
            if (!empty($nom)) {
                setcookie("username", $nom, time() + 3600);
            }
            
            // إعادة توجيه الصفحة باش مايتعاودش التسجيل يلا درتي Actualiser
            header("Location: index.php");
            exit(); 
            
        } catch(PDOException $e) {
            echo "Erreur : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <div class="components">
        <div class="cookies">
            <?php
            if (empty($_COOKIE['username'])) {
                echo "<h4> Bonjour </h4>";
            } else {
                // htmlspecialchars كتحمي الصفحة من أي كود خبيث فـ الكوكي
                echo "<h4> Bonjour, " . htmlspecialchars($_COOKIE['username']) . "</h4>";
            }
            ?>
        </div>
        <div class="content">
            <form action="index.php" method="POST" enctype="multipart/form-data">
                <label for="Nom"> Nom</label> 
                <input type="text" name="nom" id="Nom" required>
                <br>
                <label for="Prenom">Prenom</label>
                <input type="text" name="prenom" id="Prenom" required>
                <br>
                <label>Email</label>
                <input type="text" name="email" id="Email" required>
                <br>
                <label for="password">Mot de pass</label>
                <input type="password" name="motdepass" id="password" required>
                <br>
                <label for="file">Upload </label>
                <input type="file" name="fichier" id="file">
                <br>
                <button type="submit" name="inscription"> Inscription</button>
            </form>
        </div>
    </div>
</body>
</html>