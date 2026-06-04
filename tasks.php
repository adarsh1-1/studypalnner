<?php
require 'config.php';
requireLogin();

$user_id = getCurrentUserId();
$goal_id = $_GET['goal_id'] ?? null;

if (!$goal_id) {
    header('Location: dashboard.php');
    exit;
}

// Verify goal belongs to user
$stmt = $pdo->prepare('SELECT id, title, category, deadline FROM goals WHERE id = ? AND user_id = ?');
$stmt->execute([$goal_id, $user_id]);
$goal = $stmt->fetch();

if (!$goal) {
    header('Location: dashboard.php');
    exit;
}

// Fetch all tasks for this goal
$stmt = $pdo->prepare('SELECT id, title, status FROM tasks WHERE goal_id = ? ORDER BY id');
$stmt->execute([$goal_id]);
$tasks = $stmt->fetchAll();

// Calculate progress
$total = count($tasks);
$completed = array_sum(array_map(function($t) { return $t['status'] === 'completed' ? 1 : 0; }, $tasks));
$progress = $total > 0 ? (($completed / $total) * 100) : 0;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasks - Structured Study Planner</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <div class="navbar-container">
            <h2 class="navbar-title">Study Planner</h2>
            <div class="navbar-right">
                <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                <a href="logout.php" class="btn btn-logout">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="tasks-header">
            <div>
                <h1><?php echo htmlspecialchars($goal['title']); ?></h1>
                <p class="goal-meta">
                    Category: <span class="badge"><?php echo htmlspecialchars($goal['category']); ?></span> |
                    Deadline: <?php echo date('M d, Y', strtotime($goal['deadline'])); ?>
                </p>
            </div>
        </div>

        <div class="progress-section">
            <div class="progress-bar">
                <div class="progress-fill" style="width: <?php echo $progress; ?>%"></div>
            </div>
            <p class="progress-info"><?php echo $completed; ?>/<?php echo $total; ?> tasks completed (<?php echo round($progress, 2); ?>%)</p>
        </div>

        <div class="tasks-list">
            <?php if (empty($tasks)): ?>
                <p class="empty-state">No tasks for this goal.</p>
            <?php else: ?>
                <table class="tasks-table">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tasks as $task): ?>
                            <tr class="task-row <?php echo $task['status'] === 'completed' ? 'completed' : ''; ?>">
                                <td class="task-title"><?php echo htmlspecialchars($task['title']); ?></td>
                                <td class="task-status">
                                    <span class="status-badge status-<?php echo $task['status']; ?>">
                                        <?php echo ucfirst($task['status']); ?>
                                    </span>
                                </td>
                                <td class="task-action">
                                    <?php if ($task['status'] === 'pending'): ?>
                                        <a href="update_task.php?task_id=<?php echo $task['id']; ?>&goal_id=<?php echo $goal_id; ?>&action=complete" class="btn btn-small btn-success">Mark Complete</a>
                                    <?php else: ?>
                                        <a href="update_task.php?task_id=<?php echo $task['id']; ?>&goal_id=<?php echo $goal_id; ?>&action=pending" class="btn btn-small btn-secondary">Mark Pending</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
