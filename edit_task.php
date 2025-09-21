<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) header('Location: login.php');
$uid = $_SESSION['user_id'];
$task_id = intval($_GET['id'] ?? 0);
$project_id = intval($_GET['project_id'] ?? 0);


$check = $pdo->prepare("SELECT t.*, p.user_id FROM tasks t JOIN projects p ON t.project_id = p.id WHERE t.id = ?");
$check->execute([$task_id]);
$task = $check->fetch(PDO::FETCH_ASSOC);
if (!$task || $task['user_id'] != $uid) { header('Location: dashboard.php'); exit; }

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $status = isset($_POST['status']) ? 1 : 0;
    if ($title !== '') {
        $upd = $pdo->prepare("UPDATE tasks SET title = ?, description = ?, status = ? WHERE id = ?");
        $upd->execute([$title, $desc, $status, $task_id]);
        header("Location: project.php?id=$project_id");
        exit;
    } else $msg = 'Title required.';
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Edit Task</title><link rel="stylesheet" href="css/style.css"></head><body>
<div class="container">
  <div class="header"><h1>Edit Task</h1><a href="project.php?id=<?= $project_id ?>" class="btn gray">Back</a></div>
  <form method="post">
    <div class="form-row"><input class="input" name="title" value="<?= htmlspecialchars($task['title']) ?>" required></div>
    <div class="form-row"><textarea class="input" name="description"><?= htmlspecialchars($task['description']) ?></textarea></div>
    <div class="form-row"><label><input type="checkbox" name="status" <?= $task['status'] ? 'checked' : '' ?>> Completed</label></div>
    <div><button class="btn" type="submit">Save</button></div>
  </form>
  <?php if($msg): ?><p class="small"><?= $msg ?></p><?php endif; ?>
</div>
</body></html>
