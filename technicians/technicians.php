<?php   

require "../db.php";
require "../auth.php";

$search = trim($_GET['search'] ?? '');

$stmt = $pdo->prepare(
    'SELECT * FROM technicians WHERE name LIKE ? ORDER BY id DESC'
);

$stmt->execute(["%$search%"]);
$categories = $stmt->fetchAll();

?>

<h1>Technicians</h1>

<form method="get">
    <input name="search" placeholder= "Search Technician"
        value="<?= htmlspecialchars($search)?>">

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

    <?php foreach($categories as $category): ?>
    <tr> 
        <td><?=$category['id']?></td>
        <td><?=htmlspecialchars($category['name'])?></td>
        <td><?=htmlspecialchars($category['specialization'])?></td>
        <td><?=$category['contact_no']?></td>
    </tr>
    <?php endforeach; ?>
</table>

<br>

<a href="../dashboard.php"> Back to Dashboard</a>