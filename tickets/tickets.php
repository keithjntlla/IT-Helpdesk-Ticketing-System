<?php

require '../auth.php';
require '../db.php';

$status = trim($_GET['status'] ?? '');
$start = trim($_GET['start'] ?? '');
$end = trim($_GET['end'] ?? '');

if ($status !== '' && !in_array($status, ['Open', 'In Progress', 'Resolved'], true)) {
    exit('Invalid status.');
}

if ($start !== '' && $end !== '' && $start > $end) {
    exit('Start date must not be after end date.');
}

// Start with all tickets.
$sql = 'SELECT tickets.*, users.name AS user_name,
        technicians.name AS technician_name,
        categories.name AS category_name
        FROM tickets
        JOIN users ON users.id = tickets.user_id
        JOIN categories ON categories.id = tickets.category_id
        LEFT JOIN technicians ON technicians.id = tickets.technician_id
        WHERE 1 = 1';

$values = [];

// Add each filter only when it has a value.
if ($status !== '') {
    $sql .= ' AND tickets.status = ?';
    $values[] = $status;
}

if ($start !== '') {
    $sql .= ' AND DATE(tickets.date_created) >= ?';
    $values[] = $start;
}

if ($end !== '') {
    $sql .= ' AND DATE(tickets.date_created) <= ?';
    $values[] = $end;
}

$sql .= ' ORDER BY tickets.date_created DESC, tickets.id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($values);
$tickets = $stmt->fetchAll();

?>

<h1>Ticket Report</h1>

<a href="add_ticket.php">Add Ticket</a>

<br><br>

<form method="get">
    <label for="status">Status</label>
    <select id="status" name="status">
        <option value="">All Statuses</option>

        <?php foreach (['Open', 'In Progress', 'Resolved'] as $option): ?>
            <option value="<?= $option ?>"
                <?= $status === $option ? 'selected' : '' ?>>
                <?= $option ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <label for="start">Start Date</label>
    <input type="date" id="start" name="start"
           value="<?= htmlspecialchars($start) ?>">

    <label for="end">End Date</label>
    <input type="date" id="end" name="end"
           value="<?= htmlspecialchars($end) ?>">

    <br><br>

    <button type="submit">Filter</button>
    <a href="tickets.php">Clear</a>
</form>

<br>

<table border=1>

<tr>
    <th>Ticket no</th>
    <th>User</th>
    <th>Technician</th>
    <th>Category</th>
    <th>Status</th>
    <th>Date Created</th>
    <th>Actions</th>
</tr>   

<?php foreach ($tickets as $ticket): ?>
<tr>
    
    <td> <?= htmlspecialchars($ticket['ticket_no']) ?> </td>
    <td> <?= htmlspecialchars($ticket['user_name']) ?> </td>
    <td> <?= htmlspecialchars($ticket['technician_name']?? 'Unassigned') ?> </td>
    <td> <?= htmlspecialchars($ticket['category_name']) ?> </td>
    <td> <?= htmlspecialchars($ticket['status']) ?> </td>
    <td> <?= htmlspecialchars($ticket['date_created']) ?> </td>
    <td> 
        <a href="assign_ticket.php?id=<?= $ticket['id'] ?>">Assign/Update</a>
    </td>
    
</tr>   
<?php endforeach; ?>

</table>

<br><br>

<a href="../dashboard.php">Back</a>