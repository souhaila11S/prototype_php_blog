<?php
require_once "connexion.php";

$db = (new Database())->getConnection();

if(isset($_GET['delete'])){

$id = $_GET['delete'];

$sql = "DELETE FROM posts WHERE id = :id";
$stmt = $db->prepare($sql);
$stmt->execute(['id' => $id]);

header("Location: index.php");
exit;
}

$sql = "SELECT * FROM posts";
$stmt = $db->query($sql);
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Blog Voyage</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header>
<h1>Blog Voyage</h1>

<nav>
<a href="index.php">Accueil</a>
<a href="ajouter.php">Ajouter</a>
<a href="contact.html">Contact</a>
</nav>
</header>

<div class="articles">

<?php foreach($articles as $item): ?>

<div class="card">

<img src="img/<?php echo $item['image']; ?>">

<h2><?php echo $item['titre']; ?></h2>

<p><?php echo $item['contenu']; ?></p>

<small><?php echo $item['auteur']; ?></small>

<a class="btn-delete"
href="index.php?delete=<?php echo $item['id']; ?>"
onclick="return confirm('Delete ?')">
Delete
</a>

</div>

<?php endforeach; ?>

</div>

<footer>
<p>© 2026 Blog Voyage</p>
</footer>

</body>
</html>