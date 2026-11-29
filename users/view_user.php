<?php

require "../db.php";
require "../auth.php";

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    'SELECT users.*, departments.name AS department_name
     FROM users
     LEFT JOIN departments ON departments.id = users.department_id
     WHERE users.id = ?'
);

$stmt->execute([$id]);
$user = $stmt->fetch();

if(!$user){
    exit('User not found');
}

?>

<h1>View User</h1>

<p>ID: <?= $user['id'] ?> </p>
<p>Employee No: <?= htmlspecialchars($user['employee_no']) ?> </p>
<p>Employee Name: <?= htmlspecialchars($user['name']) ?> </p>
<p>Department: <?= htmlspecialchars($user['department_name']) ?? '' ?> </p>
<p>Contact No: <?= htmlspecialchars($user['contact_no']) ?></p>

<a href="users.php">Back</a>