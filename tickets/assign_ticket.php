<?php

require '../auth.php';
require '../db.php';

$id = (int)($_GET['id'] ?? 0);
$message = '';

if($_SERVER['REQUEST_METHOD'] === "POST")
{
    $technician = (int)($_POST['technician'] ?? 0);
    $status = trim($_POST['status'] ?? '');

    if($technician <= 0 || !in_array($status,['Open','In Progress','Resolved'], true))
    {
        $message = 'Please select a technician and valid status.';
    }
    else 
    {
        try
        {
            $stmt = $pdo->prepare("UPDATE tickets SET technician_id = ?, status = ?, date_assigned = NOW()
            WHERE id = ? AND status != 'Resolved'");

            $stmt->execute([$technician, $status, $id]);

            $message = $stmt->rowCount() ? 'Assignment saved.' : 'No changes saved.';
        }
        catch(PDOException $e)
        {
            $message = "Ticket assignment failed.";
        }
    }
}

$stmt = $pdo->prepare('SELECT * FROM tickets WHERE id = ?');
$stmt->execute([$id]);
$ticket = $stmt->fetch();

if(!$ticket)
{
    exit('Ticket does not exist.');
}

$technicians = $pdo->query('SELECT id, name FROM technicians ORDER BY name')->fetchAll();
?>

<h1>Ticket Assignment <?= $ticket['ticket_no'] ?> </h1>

<p><?= htmlspecialchars($message) ?> </p>

<p>Issue: <?= htmlspecialchars($ticket['description']) ?> </p>

<?php if ($ticket['status'] === 'Resolved'): ?>
    
    <p>Ticket has already been resolved.</p>

<?php else: ?>

    <form method="post">
        <label for="technician">Technician</label>
        <select id="technician" name="technician" required onchange="this.form.submit()">
            <option value="">Select Technician</option>

            <?php foreach ($technicians as $technician): ?>
            <option value= "<?= $technician['id'] ?>"
                <?= $technician['id'] === $ticket['technician_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($technician['name']) ?>
            </option>
            <?php endforeach; ?>

        </select>

        <br><br>

        <label for="status">Status</label>
        <select id="status" name="status" required onchange="this.form.submit()">
            
        <?php foreach (['Open','In Progress','Resolved'] as $status): ?>
            <option value="<?= $status ?>" 
                <?= $status === $ticket['status'] ? 'selected' : '' ?> >
                <?= $status ?>
            </option>
        <?php endforeach; ?>
        </select>
    
    </form>
    
<?php endif; ?>

<br><br>

<a href="tickets.php">Back</a>