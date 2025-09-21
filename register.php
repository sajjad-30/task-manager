<?php
require 'db.php';
if (isset($_SESSION['user_id'])) header('Location: dashboard.php');

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username === '' || $password === '') {
        $message = 'Fill both fields.';
    } else {
    
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $message = 'Username already taken.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $insert->execute([$username, $hash]);
            $message = 'Registration successful. <a href="login.php">Login</a>';
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Register</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="container">
  <div class="header"><h1>Register</h1><a href="login.php" class="btn gray">Login</a></div>
  <form method="post">
    <div class="form-row"><input class="input" name="username" placeholder="Username" required></div>
    <div class="form-row"><input class="input" name="password" type="password" placeholder="Password" required></div>
    <div><button class="btn" type="submit">Register</button></div>
  </form>
  <?php if($message): ?><p class="small"><?= $message ?></p><?php endif; ?>
</div>
</body>
</html>
