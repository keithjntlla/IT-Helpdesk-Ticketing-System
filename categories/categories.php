<?php

require '../auth.php';
require '../db.php';

/*
$stmt = $pdo->prepare(
    'SELECT * FROM categories ORDER BY id DESC'
);
$stmt->execute();
$categories = $stmt->fetchAll();
*/

$search = trim($_GET['search'] ?? '');

$stmt = $pdo->prepare(
    'SELECT * FROM categories WHERE name LIKE ? ORDER BY id DESC'
);
$stmt->execute(["%$search%"]);
$categories = $stmt->fetchAll();

?>

<h1>Categories</h1>

<a href="add_category.php">
    Add Category
</a>

<br> <br>

<form method="get">
    <input name="search" placeholder="Search Category"
        value="<?= htmlspecialchars($search)?>"> 

    <button type="submit"> Search </button>
    <a href="categories.php"> Clear</a>

</form>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Category Name</th>
        <th>Description</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($categories as $category):   ?>
    <tr>
        <td><?=$category['id'] ?></td>
        <td><?= htmlspecialchars($category['name']) ?></td>
        <td><?= htmlspecialchars($category['description']) ?></td>
        <td>
            <a href="view_category.php?id=<?=$category['id'] ?>">View</a>
            <a href="edit_category.php?id=<?=$category['id'] ?>">Edit</a>
            <form method = "post" action="delete_category.php"
                onsubmit="return confirm('Are you sure you want to delete this Category?');">

                <input type = "hidden" name="id"
                    value="<?= $category['id'] ?>">

                <button type="submit"> Delete </button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<br>

<a href="../dashboard.php"> Back to Dashboard</a>