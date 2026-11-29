<?php

require '../auth.php';
require '../db.php';

$message = '';

if($_SERVER['REQUEST_METHOD'] === "POST")
{
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if($name === '' || $description === ''){
        $message = "All fields are required.";
    } 
    else {
        try{
            $pdo->prepare('INSERT INTO categories (name, description) VALUES (?, ?)')
            ->execute([$name, $description]);

            $message = "Category successfully added.";
        } 
        catch (PDOException $e){
            $message = "Save Failed. Category may already exists";
        }
    }
}
?>

<h1>Add Category</h1>

<p><?= htmlspecialchars($message) ?></p>

<form method="post">
    <label for="name">Category Name</label>
    <input id="name" name="name" maxlength="100" required>

    <br> <br>
 
    <label for="description">Description</label>
    <textarea id="description" name="description" required></textarea>

    <br> <br>

    <button type="submit">Add Category</button>
</form>

<a href="categories.php">Back</a>