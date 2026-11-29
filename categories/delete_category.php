<?php

require "../auth.php";
require "../db.php";

if($_SERVER["REQUEST_METHOD"] !== "POST")
{
    exit('Invalid Request.');
}

$id = (int)($_POST['id'] ?? 0);

try
{
    $pdo->prepare('DELETE FROM categories WHERE id = ?')
    ->execute([$id]);

    header("location: categories.php");
    exit;
}
catch(PDOException $e)
{
    echo("Cannot deleted category. It may have existing tickets.");
}
?>

<a href="categories.php">Back</a>