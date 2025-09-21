<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) header('Location: login.php');

$uid = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_project'])) {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    if ($title !== '') {
        $ins = $pdo->prepare("INSERT INTO projects (user_id, title, description) VALUES (?, ?, ?)");
        $ins->execute([$uid, $title, $desc]);
        header('Location: dashboard.php'); exit;
    }
}


$stmt = $pdo->prepare("SELECT * FROM projects WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$uid]);
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Dashboard</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="container">
  <div class="header">
    <h1>Your Projects</h1>
    <div>
      <a href="logout.php" class="btn gray">Logout</a>
    </div>
  </div>

  <div class="card">
    <h3>Create Project</h3>
    <form method="post">
      <div class="form-row"><input class="input" name="title" placeholder="Project title" required></div>
      <div class="form-row"><textarea class="input" name="description" placeholder="Project description"></textarea></div>
      <div><button class="btn" name="create_project">Create</button></div>
    </form>
  </div>

  <h3 class="small">Projects</h3>
  <?php if(empty($projects)): ?>
    <p class="small">No projects yet. Create one above.</p>
  <?php else: ?>
    <ul class="project-list">
    <?php foreach($projects as $p): ?>
      <li class="card">
        <strong><?= htmlspecialchars($p['title']) ?></strong>
        <p class="small"><?= htmlspecialchars(substr($p['description'],0,200)) ?></p>
        <div class="row" style="margin-top:8px;">
          <a class="btn" href="project.php?id=<?= $p['id'] ?>">Open</a>
          <a class="btn gray" href="edit_project.php?id=<?= $p['id'] ?>">Edit</a>
          <a class="btn" href="delete_project.php?id=<?= $p['id'] ?>" onclick="return confirm('Delete project and its tasks?')">Delete</a>
        </div>
      </li>
    <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>
</body>
</html>
