<?php
require '../auth.php';
require '../db.php';

$users = $pdo->query('SELECT id, name FROM users ORDER BY name')->fetchAll();
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

$message = '';

if($_SERVER['REQUEST_METHOD'] === "POST")
{
    $user_id=(int)($_POST['user_id'] ?? 0);
    $category_id=(int)($_POST['category_id'] ?? 0);
    $description=trim($_POST['description'] ?? '');
    $priority=trim($_POST['priority'] ?? '');

    if($user_id === 0 || $category_id === 0 || $description === '' || $priority === '')
    {
        $message = "All fields are required.";
    }
    else if (mb_strlen($description) < 20 )
    {
        $message = "Description must contain at least 20 characters.";  
    }
    elseif (!in_array($priority, ['Low', 'Medium', 'High'], true)) 
    {
        $message = 'Select a valid priority.';
    }
    else
    {
        try
        {
            $stmt = $pdo->prepare(
                "SELECT id FROM tickets WHERE user_id = ? AND category_id = ? 
                AND description = ? AND status != 'Resolved'"
            );     
            $stmt->execute([$user_id,$category_id,$description]);

            if($stmt->fetch())
            {
                $message = "A unresolved ticket already exists for this issue";
            }
            else
            {
                $ticket_no = uniqid('TKT-');
                
                $pdo->prepare(
                    'INSERT INTO tickets (ticket_no, user_id, category_id, description, priority)
                    VALUES (?, ?, ?, ?, ?)'
                )->execute([$ticket_no, $user_id, $category_id, $description, $priority]);

                $id = $pdo->lastInsertId();
                $ticket_no = 'TKT-' . str_pad($id, 3, '0', STR_PAD_LEFT);

                $pdo->prepare('UPDATE tickets SET ticket_no = ? WHERE id = ?')
                    ->execute([$ticket_no, $id]);

                $message = 'Ticket submitted: ' . $ticket_no;
            }
        }
        catch(PDOException $e)
        {
            $message = "Ticket submission failed."; 
        }
    }
}

?>

<h1>Submit Ticket</h1>

<?= htmlspecialchars($message) ?>

<form method="post">
    <label for="user_id">User</label>
    <select id="user_id" name="user_id" required>
        <option value="">Select User</option>

        <?php foreach ($users as $user): ?>
            <option value="<?= $user['id'] ?>">
                <?= htmlspecialchars($user['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <label for="category_id">Category</label>
    <select id="category_id" name="category_id" required>
        <option value="">Select Category</option>

        <?php foreach ($categories as $category): ?>
            <option value="<?= $category['id'] ?>">
                <?= htmlspecialchars($category['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <label for="description">Issue Description</label>
    <textarea id="description" name="description"
              minlength="20" required></textarea>

    <br><br>

    <label for="priority">Priority</label>
    <select id="priority" name="priority" required>
        <option value="">Select Priority</option>
        <option>Low</option>
        <option>Medium</option>
        <option>High</option>
    </select>

    <br><br>

    <button type="submit">Submit Ticket</button>
</form>

<a href="../dashboard.php">Back to Dashboard</a>