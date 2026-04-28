<?php
require_once "connexion.php";

$db = (new Database())->getConnection();

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $titre = $_POST["titre"];
    $contenu = $_POST["contenu"];
    $auteur = $_POST["auteur"];
    
    /* 👇 هنا كتحطي كود الصورة */
    $imageName = $_FILES["image"]["name"];
    $imageTmp = $_FILES["image"]["tmp_name"];
    
    $folder = "img/" . $imageName;
    
    move_uploaded_file($imageTmp, $folder);
    
    /* insert DB */
    $sql = "INSERT INTO posts (titre, contenu, auteur, image)
    VALUES (:titre, :contenu, :auteur, :image)";
    
    $stmt = $db->prepare($sql);
    
    $stmt->execute([
    'titre' => $titre,
    'contenu' => $contenu,
    'auteur' => $auteur,
    'image' => $imageName
    ]);
    
    header("Location: index.php");
    exit;
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajouter</title>
<link rel="stylesheet" href="./style.css"></head>
<body>

<header>
<h1>Blog Voyage</h1>
<nav>
<a href="index.php">Accueil</a>
<a href="ajouter.php">Ajouter</a>
<a href="contact.html">Contact</a>


</nav>
</header>


<form method="POST" class="ajouter" enctype="multipart/form-data">


<label>Ville</label>
<input type="text" name="titre" required>

<label>Contenu</label>
<textarea name="contenu" required></textarea>

<label>Image</label>
<input type="file" name="image" accept="image/*">
<button type="submit">Ajouter</button>

</form>

<footer>
<p>© 2026 Blog Voyage</p>
</footer>

</body>
</html>