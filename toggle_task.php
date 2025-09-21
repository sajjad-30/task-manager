<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) header('Location: login.php');
$uid = $_SESSION['user_id'];

$task_id = intval($_POST['task_id'] ?? 0);
$project_id = intval($_POST['project_id'] ?? 0);


$check = $pdo->prepare("SELECT p.user_id FROM projects p JOIN tasks t ON p.id = t.project_id WHERE t.id = ? AND p.user_id = ?");
$check->execute([$task_id, $uid]);
if (!$check->fetch()) { header('Location: dashboard.php'); exit; }

$new_status = isset($_POST['status']) ? 1 : 0;
$upd = $pdo->prepare("UPDATE tasks SET status = ? WHERE id = ?");
$upd->execute([$new_status, $task_id]);

header("Location: project.php?id=$project_id");
exit;
