<?php
require '../auth.php';

require '../db.php';

$id = (int) ($_GET['id'] ?? 0); // Get the ID of the department from the URL

$stmt = $pdo->prepare('SELECT * FROM departments WHERE id = ?');
$stmt->execute([$id]);
$department = $stmt->fetch();

if (!$department) {
    exit('Department not found.');
}
?>

<h1>View Department</h1>

<p>ID: <?= $department['id'] ?></p>
<p>Name: <?= htmlspecialchars($department['name']) ?></p>

<a href="departments.php">Back</a>