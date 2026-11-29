<?php

require '../auth.php';
require '../db.php';

$message = '';

$departments = $pdo->query('SELECT * FROM departments ORDER BY name')->fetchAll();

if($_SERVER['REQUEST_METHOD'] === "POST")
{
    $employee_no = trim($_POST['employee_no'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $contact_no = trim($_POST['contact_no'] ?? '');
    $department_id = (int) ($_POST['department_id'] ?? 0);

    if ($employee_no === '' || $name === '' || $contact_no === '' || $department_id === 0) {
        $message = 'All fields are required.';
    } 
    elseif (!ctype_digit($contact_no) || strlen($contact_no) > 11) 
    {
        $message = 'Contact number must contain 11 numerical digits only.';
    }
    else 
    {
        try 
        {
            $pdo->prepare(
            'INSERT INTO users (employee_no, name, department_id, contact_no) VALUES (?, ?, ?, ?)'
            )->execute([$employee_no, $name, $department_id, $contact_no]);

            $message = 'User added successfully.';
        } catch (PDOException $e) {
            $message = 'Save failed. User may already exist.';
        }
    }
}

?>

<h1>Add User</h1>

<p><?= htmlspecialchars($message) ?></p>

<form method = "post">

    <label for="employee_no">Employee No.: </label>
    <input name="employee_no" id="employee_no" maxlength="50" required>

    <br><br>

    <label for="name">User Name: </label>
    <input name="name" id="name" maxlength="100" required>

    <br><br>

    <label for="department_id">Department.: </label>
    <select name="department_id" id="department_id" required>
        <option value="">Select Department</option>

        <?php foreach ($departments as $department): ?>
            <option value="<?= $department['id'] ?>">
                <?= htmlspecialchars($department['name']) ?>
            </option>
        <?php endforeach; ?>
        
    </select>
    
    <br><br>

    <label for="contact_no">Contact no.: </label>
    <input name="contact_no" id="contact_no" maxlength="11" required>

    <br><br>

    <button type = "submit">Add User</button>
</form>

<a href="users.php">Back</a>