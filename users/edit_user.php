<?php

require '../auth.php';
require '../db.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$id]);
$user = $stmt->fetch();

if(!$user)
{
    exit("User does not exist");
}

$employee_no = $user['employee_no'];
$name = $user['name'];
$department_id = $user['department_id'];
$contact_no = $user['contact_no'];

$departments = $pdo->query('SELECT * FROM departments ORDER BY name DESC')
            ->fetchAll();

$message = '';

if($_SERVER["REQUEST_METHOD"] === "POST")
{
    $employee_no = trim($_POST['employee_no'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $department_id = trim($_POST['department_id'] ?? '');
    $contact_no = trim($_POST['contact_no'] ?? '');

    if($employee_no === '' || $name === '' || $department_id === '' ||$contact_no === '' )
    {
        $message = "All fields are required.";
    }
    elseif (!ctype_digit($contact_no) || strlen($contact_no) > 11) 
    {
        $message = 'Contact number must contain 11 numerical digits only.';
    }
    else
    {
        try
        {
            $pdo->prepare('UPDATE users SET employee_no = ?, 
            name = ?, department_id = ?, contact_no = ? WHERE id = ?')
            ->execute([$employee_no, $name, $department_id, $contact_no, $id]);
        
            $message = "Edited user successfully.";
        }
        catch(PDOException $e)
        {
            $message = "Cannot edit user.";
        }
    }
}

?>

<h1>Edit User</h1>

<p> <?= htmlspecialchars($message) ?> </p>

<form method = "POST">
    <label for="employee_no">Employee no: </label>
        <input id="employee_no" name="employee_no" maxlength=50 
            value="<?= htmlspecialchars($employee_no) ?>" required>

    <br><br>

    <label for="name">Name: </label>
        <input id="name" name="name" maxlength=100
            value="<?= htmlspecialchars($name) ?>" required>

    <br><br>

    <label for="department_id">Department</label>
    <select id="department_id" name="department_id" required>
        
        <?php foreach ($departments as $department):?>
            <option value="<?= $department['id'] ?>"
                <?= $department['id'] == $department_id ? 'selected' : '' ?>>
                <?= htmlspecialchars($department['name']) ?>
            </option>
        <?php endforeach; ?>

    </select>

    <br><br>

    <label for="contact_no">Contact No: </label>
        <input id="contact_no" name="contact_no" maxlength=11
            value="<?= htmlspecialchars($contact_no) ?>" required>

    <br><br>

    <button type="submit">Edit User</button>

</form>

<a href="users.php">Back</a>