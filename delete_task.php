<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) header('Location: login.php');
$uid = $_SESSION['user_id'];
$task_id = intval($_GET['id'] ?? 0);
$project_id = intval($_GET['project_id'] ?? 0);

$del = $pdo->prepare("DELETE t FROM tasks t JOIN projects p ON t.project_id = p.id WHERE t.id = ? AND p.user_id = ?");
$del->execute([$task_id, $uid]);
header("Location: project.php?id=$project_id");
exit;
