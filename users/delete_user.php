<?php

require "../auth.php";
require "../db.php";

if($_SERVER["REQUEST_METHOD"] !== "POST")
{
    exit('Invalid Request.');
}

$id = (int) ($_POST['id'] ?? 0);

try
{
    $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$id]);

    header("location: users.php");
    exit;
}
catch (PDOException $e)
{
    echo("Cannot delete user.");
}

?>

<a href="users.php"> Back</a>