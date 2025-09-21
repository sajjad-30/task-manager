<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) header('Location: login.php');
$uid = $_SESSION['user_id'];
$project_id = intval($_GET['id'] ?? 0);


$pstmt = $pdo->prepare("SELECT * FROM projects WHERE id = ? AND user_id = ?");
$pstmt->execute([$project_id, $uid]);
$project = $pstmt->fetch(PDO::FETCH_ASSOC);
if (!$project) { header('Location: dashboard.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_task'])) {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    if ($title !== '') {
        $ins = $pdo->prepare("INSERT INTO tasks (project_id, title, description) VALUES (?, ?, ?)");
        $ins->execute([$project_id, $title, $desc]);
        header("Location: project.php?id=$project_id"); exit;
    }
}


$tstmt = $pdo->prepare("SELECT * FROM tasks WHERE project_id = ? ORDER BY created_at DESC");
$tstmt->execute([$project_id]);
$tasks = $tstmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html><head><meta charset="utf-8"><title><?= htmlspecialchars($project['title']) ?></title><link rel="stylesheet" href="css/style.css"></head><body>
<div class="container">
  <div class="header">
    <div>
      <h1><?= htmlspecialchars($project['title']) ?></h1>
      <div class="small"><?= htmlspecialchars($project['description']) ?></div>
    </div>
    <div>
      <a href="dashboard.php" class="btn gray">Back</a>
    </div>
  </div>

  <div class="card">
    <h3>Add Task</h3>
    <form method="post">
      <div class="form-row"><input class="input" name="title" placeholder="Task title" required></div>
      <div class="form-row"><textarea class="input" name="description" placeholder="Task description"></textarea></div>
      <div><button class="btn" name="create_task">Add Task</button></div>
    </form>
  </div>

  <h3 class="small">Tasks</h3>
  <?php if(empty($tasks)): ?>
    <p class="small">No tasks yet.</p>
  <?php else: ?>
    <ul class="task-list">
    <?php foreach($tasks as $t): ?>
      <li class="task-item">
        <div style="display:flex;align-items:center;">
          <form method="post" action="toggle_task.php" style="margin:0;">
            <input type="hidden" name="task_id" value="<?= $t['id'] ?>">
            <input type="hidden" name="project_id" value="<?= $project_id ?>">
            <input class="checkbox" type="checkbox" name="status" onchange="this.form.submit()" <?= $t['status'] ? 'checked' : '' ?> >
          </form>
          <div style="margin-left:8px;">
            <div<?= $t['status'] ? ' style="text-decoration:line-through;color:#6b7280;"' : '' ?>>
              <?= htmlspecialchars($t['title']) ?>
            </div>
            <div class="small"><?= htmlspecialchars(substr($t['description'],0,100)) ?></div>
          </div>
        </div>

        <div class="actions">
          <a href="edit_task.php?id=<?= $t['id'] ?>&project_id=<?= $project_id ?>">Edit</a>
          <a href="delete_task.php?id=<?= $t['id'] ?>&project_id=<?= $project_id ?>" onclick="return confirm('Delete this task?')">Delete</a>
        </div>
      </li>
    <?php endforeach; ?>
    </ul>
  <?php endif; ?>

</div>
</body></html>
