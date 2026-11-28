<?php

session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        echo 'Username and password are required.';
    } else {
        $stmt = $pdo->prepare(
            'SELECT * FROM accounts WHERE username = ?'
        );

        $stmt->execute([$username]);
        $account = $stmt->fetch();

        if ($account && password_verify($password, $account['password_hash'])) 
        {
            session_regenerate_id(true);
            $_SESSION['account_id'] = $account['id'];

            header('Location: dashboard.php');
            exit;
        } else {
            echo 'Invalid username or password.';
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h1>IT Help Desk Login</h1>

<form method="post">
    <label>Username</label>
    <input type="text" name="username" required>

    <br><br>

    <label>Password</label>
    <input type="password" name="password" id="password" required>

    <label>
        <input type="checkbox" onclick="togglePassword()">
        Show Password
    </label>

    <br><br>

    <button type="submit">Login</button>
</form>

<script>
    
    function togglePassword() {
        const password = document.getElementById('password');

        if (password.type === 'password') {
            password.type = 'text';
        } else {
            password.type = 'password';
        }
    }
</script>

</body>
</html>