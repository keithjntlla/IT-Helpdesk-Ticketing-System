<?php
require '../auth.php';

require '../db.php';

$search = trim($_GET['search'] ?? '');

$stmt = $pdo->prepare(
    'SELECT * FROM departments WHERE name LIKE ? ORDER BY id DESC'
);
$stmt->execute(["%$search%"]);
$departments = $stmt->fetchAll();
?>

<h1>Departments</h1>

<a href="add_department.php">
    Add Department
</a>

<br> <br>

<form method="get">
    <input name="search" placeholder="Search department"
        value="<?= htmlspecialchars($search) ?>">

    <button type="submit">Search</button>
    <a href="departments.php">Clear</a>
</form>

    <br>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Department Name</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($departments as $department): ?>
        <tr>
            <td><?= $department['id'] ?></td>
            <td><?= htmlspecialchars($department['name']) ?></td>
            <td>
                <a href="view_department.php?id=<?= $department['id'] ?>">
                    View
                </a>
                |
                <a href="edit_department.php?id=<?= $department['id'] ?>">
                    Edit
                </a>
                |
                <form method="post" action="delete_department.php"
                    onsubmit="return confirm('Delete this department?');">

                <input type="hidden" name="id"
                    value="<?= $department['id'] ?>">

                <button type="submit">Delete</button>
            </form>     
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<br>
<a href="../dashboard.php">Back to Dashboard</a>