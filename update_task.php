<?php
require 'config.php';
requireLogin();

$user_id = getCurrentUserId();
$task_id = $_GET['task_id'] ?? null;
$goal_id = $_GET['goal_id'] ?? null;
$action = $_GET['action'] ?? null;

if (!$task_id || !$goal_id || !$action) {
    header('Location: dashboard.php');
    exit;
}

// Verify goal belongs to user
$stmt = $pdo->prepare('SELECT id FROM goals WHERE id = ? AND user_id = ?');
$stmt->execute([$goal_id, $user_id]);
if ($stmt->rowCount() === 0) {
    header('Location: dashboard.php');
    exit;
}

// Verify task belongs to goal
$stmt = $pdo->prepare('SELECT id FROM tasks WHERE id = ? AND goal_id = ?');
$stmt->execute([$task_id, $goal_id]);
if ($stmt->rowCount() === 0) {
    header('Location: tasks.php?goal_id=' . $goal_id);
    exit;
}

// Update task status
$new_status = ($action === 'complete') ? 'completed' : 'pending';
$stmt = $pdo->prepare('UPDATE tasks SET status = ? WHERE id = ?');
$stmt->execute([$new_status, $task_id]);

// Redirect back to tasks page
header('Location: tasks.php?goal_id=' . $goal_id);
exit;
?>
