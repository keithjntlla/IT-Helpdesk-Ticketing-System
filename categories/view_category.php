<?php

require "../db.php";
require "../auth.php";

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
$stmt->execute([$id]);
$category = $stmt->fetch();

if(!$category){
    exit('Cateogry does not exist.');
}

?>

<h1>View Category</h1>

<p>ID: <?= $category['id'] ?> </p>
<p>Name: <?= htmlspecialchars($category['name']) ?> </p>
<p>Description: <?= htmlspecialchars($category['description']) ?? '' ?> </p>

<a href="categories.php">Back</a>