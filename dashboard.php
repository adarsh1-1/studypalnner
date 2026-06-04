<?php
require 'config.php';
requireLogin();

$user_id = getCurrentUserId();

// Fetch all goals for the user
$stmt = $pdo->prepare('SELECT id, title, category, deadline, created_at FROM goals WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$user_id]);
$goals = $stmt->fetchAll();

// Calculate progress for each goal
$goals_with_progress = [];
foreach ($goals as $goal) {
    // Count total tasks
    $stmt = $pdo->prepare('SELECT COUNT(*) as total FROM tasks WHERE goal_id = ?');
    $stmt->execute([$goal['id']]);
    $total = $stmt->fetch()['total'] ?? 0;

    // Count completed tasks
    $stmt = $pdo->prepare('SELECT COUNT(*) as completed FROM tasks WHERE goal_id = ? AND status = ?');
    $stmt->execute([$goal['id'], 'completed']);
    $completed = $stmt->fetch()['completed'] ?? 0;

    // Calculate percentage
    $progress = $total > 0 ? (($completed / $total) * 100) : 0;

    $goals_with_progress[] = [
        'id' => $goal['id'],
        'title' => $goal['title'],
        'category' => $goal['category'],
        'deadline' => $goal['deadline'],
        'total_tasks' => $total,
        'completed_tasks' => $completed,
        'progress' => round($progress, 2),
        'created_at' => $goal['created_at']
    ];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Structured Study Planner</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <div class="navbar-container">
            <h2 class="navbar-title">Study Planner</h2>
            <div class="navbar-right">
                <span class="navbar-user">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="logout.php" class="btn btn-logout">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="dashboard-header">
            <h1>Your Learning Goals</h1>
            <a href="create_goal.php" class="btn btn-primary">+ Create New Goal</a>
        </div>

        <?php if (empty($goals_with_progress)): ?>
            <div class="empty-state">
                <p>No goals yet. Create your first learning goal to get started!</p>
                <a href="create_goal.php" class="btn btn-primary">Create Goal</a>
            </div>
        <?php else: ?>
            <div class="goals-grid">
                <?php foreach ($goals_with_progress as $goal): ?>
                    <div class="goal-card">
                        <div class="goal-header">
                            <h3><?php echo htmlspecialchars($goal['title']); ?></h3>
                            <span class="goal-category"><?php echo htmlspecialchars($goal['category']); ?></span>
                        </div>

                        <div class="goal-details">
                            <p class="goal-deadline">
                                <strong>Deadline:</strong> <?php echo date('M d, Y', strtotime($goal['deadline'])); ?>
                            </p>
                            <p class="goal-tasks">
                                <strong>Tasks:</strong> <?php echo $goal['completed_tasks']; ?>/<?php echo $goal['total_tasks']; ?> completed
                            </p>
                        </div>

                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo $goal['progress']; ?>%"></div>
                        </div>

                        <div class="progress-text">
                            <?php echo $goal['progress']; ?>% Complete
                        </div>

                        <a href="tasks.php?goal_id=<?php echo $goal['id']; ?>" class="btn btn-secondary">View Tasks</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
