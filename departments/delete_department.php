<?php
require '../auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Invalid request.');
}

require '../db.php';
$id = (int) ($_POST['id'] ?? 0);

try 
{
    $pdo->prepare('DELETE FROM departments WHERE id = ?')
        ->execute([$id]);

    header('Location: departments.php');
    exit;
} 
catch (PDOException $e) {
    echo 'Could not delete the department. It may still have assigned users.';
}
?>

<a href="departments.php">Back</a>