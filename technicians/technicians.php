<?php   

require "../db.php";
require "../auth.php";

$search = trim($_GET['search'] ?? '');

$stmt = $pdo->prepare(
    'SELECT * FROM technicians WHERE name LIKE ? ORDER BY id DESC'
);

$stmt->execute(["%$search%"]);
$technicians = $stmt->fetchAll();

?>

<h1>Technicians</h1>

<a href="add_technician.php">Add Technician</a>

<br> <br>

<form method="get">
    <input name="search" placeholder= "Search Technician"value="<?= htmlspecialchars($search)?>">
    <button type="submit">Search</button>
    <a href = "technicians.php"> Clear </a>
</form>

<table border = "1">
    <tr> 
        <th>ID</th>
        <th>Technician Name</th>
        <th>Specialization</th>
        <th>Contact No</th>
        <th>Actions</th>
    </tr>

    <?php foreach($technicians as $technician): ?>
    <tr> 
        <td><?=$technician['id']?></td>
        <td><?=htmlspecialchars($technician['name'])?></td>
        <td><?=htmlspecialchars($technician['specialization'])?></td>
        <td><?=htmlspecialchars($technician['contact_no'])?></td>
        <td>
            <a href="view_technician.php?id=<?= $technician['id'] ?>"> View </a>
            <a href="edit_technician.php?id=<?= $technician['id'] ?>"> Edit </a>

            <form method="post" action="delete_technician.php" style = "display: inline"
                onsubmit="return confirm('Delete this technician?');">

                <input type="hidden" name="id" value="<?= $technician['id'] ?>">
                
                <button type="submit"> Delete </button>
            
            </form>

        </td>

    </tr>
    <?php endforeach; ?>
</table>

<br>

<a href="../dashboard.php"> Back to Dashboard</a>