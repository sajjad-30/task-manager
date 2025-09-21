<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) header('Location: login.php');
$uid = $_SESSION['user_id'];
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $uid]);
$project = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$project) { header('Location: dashboard.php'); exit; }

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    if ($title !== '') {
        $upd = $pdo->prepare("UPDATE projects SET title = ?, description = ? WHERE id = ? AND user_id = ?");
        $upd->execute([$title, $desc, $id, $uid]);
        $msg = 'Project updated.';
        $project['title'] = $title; $project['description'] = $desc;
    } else $msg = 'Title required.';
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Edit Project</title><link rel="stylesheet" href="css/style.css"></head><body>
<div class="container">
  <div class="header"><h1>Edit Project</h1><a href="dashboard.php" class="btn gray">Back</a></div>
  <form method="post">
    <div class="form-row"><input class="input" name="title" value="<?= htmlspecialchars($project['title']) ?>" required></div>
    <div class="form-row"><textarea class="input" name="description"><?= htmlspecialchars($project['description']) ?></textarea></div>
    <div><button class="btn" type="submit">Save</button></div>
  </form>
  <?php if($msg): ?><p class="small"><?= $msg ?></p><?php endif; ?>
</div>
</body></html>
