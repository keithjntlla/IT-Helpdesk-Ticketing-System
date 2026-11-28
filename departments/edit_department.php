<?php
require '../auth.php';

require '../db.php';

$id = (int) ($_GET['id'] ?? 0); // Get the department ID from the URL and convert it to an integer

// Find that department.
$stmt = $pdo->prepare('SELECT * FROM departments WHERE id = ?');
$stmt->execute([$id]);
$department = $stmt->fetch();

if (!$department) {
    exit('Department not found.');
}

$name = $department['name'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');

    if ($name === '') {
        $message = 'Department name is required.';
    } else {
        try {
            $pdo->prepare('UPDATE departments SET name = ? WHERE id = ?')
                ->execute([$name, $id]);

            header('Location: departments.php');
            exit;
        } catch (PDOException $e) {
            $message = 'Update failed. Department name may already exist.';
        }
    }
}
?>

<h1>Edit Department</h1>

<p><?= htmlspecialchars($message) ?></p>

<form method="post">
    <label for="name">Department Name</label>

    <input id="name" name="name" maxlength="100" required
           value="<?= htmlspecialchars($name) ?>">

    <button type="submit">Save Changes</button>
</form>

<a href="departments.php">Cancel</a>