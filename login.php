<?php
require 'db.php';
if (isset($_SESSION['user_id'])) header('Location: dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username === '' || $password === '') {
        $error = 'Fill both fields.';
    } else {
        $stmt = $pdo->prepare("SELECT id, password FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header('Location: dashboard.php'); exit;
        } else {
            $error = 'Invalid credentials.';
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="container">
  <div class="header"><h1>Login</h1><a href="register.php" class="btn gray">Register</a></div>
  <form method="post">
    <div class="form-row"><input class="input" name="username" placeholder="Username" required></div>
    <div class="form-row"><input class="input" name="password" type="password" placeholder="Password" required></div>
    <div><button class="btn" type="submit">Login</button></div>
  </form>
  <?php if($error): ?><p class="small"><?= $error ?></p><?php endif; ?>
</div>
</body>
</html>
