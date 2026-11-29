<?php

require '../db.php';
require '../auth.php';

$search = trim($_GET['search'] ?? '');

$stmt = $pdo->prepare(
    'SELECT users.*, departments.name AS department_name
     FROM users
     LEFT JOIN departments ON departments.id = users.department_id
     WHERE users.name LIKE ? OR users.employee_no LIKE ? 
     ORDER BY users.id DESC'
);

$stmt->execute(["%$search%","%$search%"]);
$users = $stmt->fetchAll();

?>

<h1>Users</h1>

<a href="add_user.php">Add User</a>

<br> <br>

<form method = "get" >
    <input name="search" placeholder = "Search User" value="<?= htmlspecialchars($search)?>">
    <button type = "submit">Search</button>
    <a href="users.php">Clear</a>
</form>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Employee No</th>
        <th>Employee Name</th>
        <th>Department</th>
        <th>Contact No</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($users as $user): ?>
    <tr>
        <td><?= $user['id'] ?></td>
        <td><?= htmlspecialchars($user['employee_no']) ?></td>
        <td><?= htmlspecialchars($user['name']) ?></td>
        <td><?= htmlspecialchars($user['department_name']) ?></td>
        <td><?= htmlspecialchars($user['contact_no']) ?></td>
        <td>
            <a href="view_user.php?id=<?= $user['id']?>">View</a>
            <a href="edit_user.php?id=<?= $user['id']?>">Edit</a>

            <form method="post" action = "delete_user.php" style="display: inline;"
                onsubmit="return confirm('Delete this user?');">

                <input type = "hidden" name="id" value = "<?= $user['id'] ?>">
                <button type = "submit">Delete</button>
            </form>
        </td>
    </tr>
    <?php endforeach ?>
</table>

<a href="../dashboard.php">Back to Dashboard</a>