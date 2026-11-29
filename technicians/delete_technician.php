<?php

require "../auth.php";
require "../db.php";

if($_SERVER["REQUEST_METHOD"] !== "POST")
{
    exit("Invalid Request.");
}

$id = (int)($_POST['id'] ?? 0);

try
{
    $pdo->prepare('DELETE FROM technicians WHERE id = ?')
    ->execute([$id]);

    header("location: technicians.php");
    exit;
}
catch(PDOException $e)
{
    echo("Cannot delete technician.");
}
?>

<a href="technicians.php">Back</a>