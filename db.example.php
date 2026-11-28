<?php
// Copy this file to db.php and enter your local database credentials.
$pdo = new PDO(
    'mysql:host=127.0.0.1;port=3307;dbname=helpdesk_practice',
    'YOUR_DATABASE_USERNAME',
    'YOUR_DATABASE_PASSWORD'
);
