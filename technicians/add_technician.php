<?php

require '../auth.php';
require '../db.php';

$message = '';

if($_SERVER['REQUEST_METHOD'] === "POST")
{
    $name = trim($_POST['name'] ?? '');
    $specialization = trim($_POST['specialization'] ?? '');
    $contact_no = trim($_POST['contact_no'] ?? '');

    if($name === '' || $specialization === '' || $contact_no === ''){
        $message = 'All fields are required';
    }
    elseif (!ctype_digit($contact_no) || strlen($contact_no) > 11) 
    {
        $message = 'Contact number must contain 11 numerical digits only.';
    }
    else 
    {
        try
        {
            $pdo->prepare('INSERT INTO technicians (name, specialization, contact_no) VALUES (?,?,?)')
            ->execute([$name, $specialization, $contact_no]);

            $message = 'Techinician added successfully';
        }
        catch (PDOException $e){
            $message = 'Save Failed. Techinician may already exist.';
        }
    }
}
?>

<h1>Add Technician</h1>

<p><?= htmlspecialchars($message) ?></p>

<form method = "post">

    <label for="name">Technician Name: </label>
    <input name="name" id="name" maxlength="100" required>

    <br><br>

    <label for="specialization">Specialization: </label>
    <textarea name="specialization" id="specialization" required> </textarea>

    <br><br>

    <label for="contact_no">Contact No.: </label>
    <input name="contact_no" id="contact_no" maxlength="11" required> 

    <br> <br>
    <button type = "submit">Add Technician</button>
</form>

<a href="technicians.php">Back</a>