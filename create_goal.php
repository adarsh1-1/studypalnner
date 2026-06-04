<?php
require 'config.php';
requireLogin();

$user_id = getCurrentUserId();
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $deadline = trim($_POST['deadline'] ?? '');

    // Validation
    if (empty($title)) {
        $errors[] = 'Goal title is required';
    }

    if (empty($category)) {
        $errors[] = 'Category is required';
    }

    if (empty($deadline)) {
        $errors[] = 'Deadline is required';
    } else {
        // Check if deadline is in future
        if (strtotime($deadline) < time()) {
            $errors[] = 'Deadline must be in the future';
        }
    }

    // Create goal and auto-generate tasks
    if (empty($errors)) {
        try {
            // Insert goal
            $stmt = $pdo->prepare('INSERT INTO goals (user_id, title, category, deadline) VALUES (?, ?, ?, ?)');
            $stmt->execute([$user_id, $title, $category, $deadline]);
            $goal_id = $pdo->lastInsertId();

            // Fetch templates for this category
            $stmt = $pdo->prepare('SELECT * FROM templates WHERE category = ? ORDER BY step_order');
            $stmt->execute([$category]);
            $templates = $stmt->fetchAll();

            // Insert tasks from templates
            $stmt = $pdo->prepare('INSERT INTO tasks (goal_id, title, status) VALUES (?, ?, ?)');
            foreach ($templates as $template) {
                $stmt->execute([$goal_id, $template['task_title'], 'pending']);
            }

            $success = true;
            $_POST = []; // Clear form
        } catch (PDOException $e) {
            $errors[] = 'Failed to create goal: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Goal - Structured Study Planner</title>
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
        <div class="form-section">
            <h1>Create New Learning Goal</h1>

            <?php if ($success): ?>
                <div class="success-message">
                    Goal created successfully! Tasks have been auto-generated from the template.
                    <a href="dashboard.php">Back to Dashboard</a>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="error-message">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="goal-form">
                <div class="form-group">
                    <label for="title">Goal Title</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>" placeholder="e.g., Master AWS for Cloud Development" required>
                </div>

                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category" required>
                        <option value="">-- Select a Category --</option>
                        <option value="AWS" <?php echo ($_POST['category'] ?? '') === 'AWS' ? 'selected' : ''; ?>>AWS</option>
                        <option value="DevOps" <?php echo ($_POST['category'] ?? '') === 'DevOps' ? 'selected' : ''; ?>>DevOps</option>
                        <option value="PHP" <?php echo ($_POST['category'] ?? '') === 'PHP' ? 'selected' : ''; ?>>PHP</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="deadline">Deadline</label>
                    <input type="date" id="deadline" name="deadline" value="<?php echo htmlspecialchars($_POST['deadline'] ?? ''); ?>" required>
                </div>

                <div class="form-info">
                    <p><strong>Note:</strong> When you create a goal, tasks will be automatically generated from the selected category template.</p>
                </div>

                <button type="submit" class="btn btn-primary">Create Goal</button>
                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>
