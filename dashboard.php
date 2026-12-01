<?php
require 'auth.php';
require 'db.php';


$open_tickets = $pdo->query("SELECT COUNT(*) FROM tickets WHERE status = 'Open'")->fetchColumn();
$resolved_tickets = $pdo->query("SELECT COUNT(*) FROM tickets WHERE status = 'Resolved'")->fetchColumn();
$total_technicians = $pdo->query("SELECT COUNT(*) FROM technicians")->fetchColumn();
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

?>

<h1>IT Help Desk Dashboard</h1>
<a href="users/users.php">Users</a>
<a href="departments/departments.php">Departments</a>
<a href="categories/categories.php">Categories</a>
<a href="technicians/technicians.php">Technicians</a>
<a href="tickets/tickets.php">Tickets</a>

<p>Total Open Tickets - <?= $open_tickets ?></p>
<p>Total Resolved Tickets - <?= $resolved_tickets ?></p>
<p>Total Technicians - <?= $total_technicians ?></p>
<p>Total Users - <?= $total_users ?></p>

<br><br>

<p>You are logged in.</p>

<a href="logout.php">Logout</a>