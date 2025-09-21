<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) header('Location: login.php');
$uid = $_SESSION['user_id'];
$id = intval($_GET['id'] ?? 0);
$del = $pdo->prepare("DELETE FROM projects WHERE id = ? AND user_id = ?");
$del->execute([$id, $uid]);
header('Location: dashboard.php');
exit;
