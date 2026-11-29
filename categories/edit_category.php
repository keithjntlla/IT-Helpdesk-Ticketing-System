<?php
require '../auth.php';
require '../db.php';

$id = (int) ($_GET['id'] ?? 0);         // Get the category ID from the URL

// SQL statement to select the category from the database
$stmt = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
$stmt->execute([$id]);
$category = $stmt->fetch();

if (!$category) 
{
    exit('Category not found.');
}    

// Copy the saved name and description so the form can show them.
$name = $category['name'];
$description = $category['description'];

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($name === '' || $description === '') {
        $message = 'All fields are required.';
    } else {
        try {
            $pdo->prepare(
                'UPDATE categories SET name = ?, description = ? WHERE id = ?'
            )->execute([$name, $description, $id]);

            header('Location: categories.php');
            exit;
        } catch (PDOException $e) {
            $message = 'Update failed. Category name may already exist.';
        }
    }
}
?>

<h1>Edit Category</h1>

<p><?= htmlspecialchars($message) ?></p>

<form method="post">
    <label for="name">Category Name</label>
    <input id="name" name="name" maxlength="100" required
           value="<?= htmlspecialchars($name) ?>">

    <br><br>

    <label for="description">Description</label>
    <textarea id="description" name="description" required>
        <?= htmlspecialchars($description) ?></textarea>

    <br><br>

    <button type="submit">Save Changes</button>
</form>

<a href="categories.php">Cancel</a>