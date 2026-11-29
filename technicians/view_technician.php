<?php

require '../auth.php';
require '../db.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    'SELECT * FROM technicians WHERE id = ?'
);

$stmt->execute([$id]);
$technician = $stmt->fetch();

if(!$technician){
    exit('Technician not found.');
}

?>

<h1>View Technician</h1>

<p>ID: <?= $technician['id'] ?> </p>
<p>Name: <?= htmlspecialchars($technician['name']) ?> </p>
<p>Specialization: <?= htmlspecialchars($technician['specialization']) ?> </p>
<p>Contact No.: <?= htmlspecialchars($technician['contact_no']) ?> </p>

<a href="technicians.php">Back</a>