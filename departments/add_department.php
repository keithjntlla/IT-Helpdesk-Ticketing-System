<?php
require '../auth.php';

require '../db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');

    if ($name === '') {
        $message = 'Department name is required.';
    } else {
        try {
            $pdo->prepare('INSERT INTO departments (name) VALUES (?)')
                ->execute([$name]);

            $message = 'Department added.';
        } catch (PDOException $e) {
            $message = 'Save failed. Department name may already exist.';
        }
    }
}
?>

<form method="post">
    <label for="name">Department Name</label>
    <input id="name" name="name" maxlength="100" required>

    <button type="submit">Add Department</button>
</form>

<p><?= htmlspecialchars($message) ?></p>

<a href="departments.php">Back</a>