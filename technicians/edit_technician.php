<?php

require '../auth.php';
require '../db.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM technicians WHERE id = ?');
$stmt->execute([$id]);
$technician = $stmt->fetch();

if(!$technician)
{
    exit("Technician not found.");
}

$name = $technician['name'];
$specialization = $technician['specialization'];
$contact_no = $technician['contact_no'];

$message = '';

if($_SERVER["REQUEST_METHOD"] === "POST")
{
    $name = trim($_POST['name'] ?? '');
    $specialization = trim($_POST['specialization'] ?? '');
    $contact_no = trim($_POST['contact_no'] ?? '');

    if($name === '' || $specialization === '' || $contact_no === '')
    {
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
            $pdo->prepare('UPDATE technicians SET 
            name = ?, 
            specialization = ?,
            contact_no = ? 
            WHERE id = ?')->execute([$name, $specialization, $contact_no, $id]);
        
            $message = 'Technician edited successfully.';
        }
        catch(PDOException $e)
        {
            $message = 'Cannot edit technician.';
        }
    }
}

?>

<h1>Edit Technician</h1>

<p> <?= htmlspecialchars($message) ?> </p>

<form method = "POST">

    <label for="name">Technician Name</label>
    <input name="name" id="name" maxlength=100 required
        value = "<?= htmlspecialchars($name) ?>">

    <br><br>

    <label for="specialization">Specialization</label>
    <input name="specialization" id="specialization" required
        value = "<?= htmlspecialchars($specialization) ?>">

    <br><br>

    <label for="contact_no">Contact no.</label>
    <input name="contact_no" id="contact_no" required
        value = "<?= htmlspecialchars($contact_no) ?>">

    <br><br>

    <button type="submit">Edit Technician</button>

</form>

<a href="technicians.php">Back</a>