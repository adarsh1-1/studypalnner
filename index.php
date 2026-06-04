<?php
require 'config.php';

// If already logged in, redirect to dashboard
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Structured Study Planner</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <div class="navbar-container">
            <h2 class="navbar-title">Study Planner</h2>
            <div class="navbar-right">
                <a href="login.php" class="btn btn-secondary">Login</a>
                <a href="register.php" class="btn btn-primary">Register</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="home-hero">
            <h1>Structured Study Planner</h1>
            <p class="tagline">Organize your learning journey, track your progress, master your goals</p>
            
            <div class="hero-buttons">
                <a href="register.php" class="btn btn-primary btn-large">Get Started</a>
                <a href="login.php" class="btn btn-secondary btn-large">Login</a>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <h3>📚 Create Learning Goals</h3>
                    <p>Define clear learning objectives for AWS, DevOps, PHP, and more.</p>
                </div>

                <div class="feature-card">
                    <h3>⚡ Auto-Generated Tasks</h3>
                    <p>Tasks are automatically created from proven learning templates.</p>
                </div>

                <div class="feature-card">
                    <h3>📈 Track Progress</h3>
                    <p>Visual progress bars show exactly how close you are to your goals.</p>
                </div>

                <div class="feature-card">
                    <h3>✅ Mark Milestones</h3>
                    <p>Check off tasks as you complete them and celebrate progress.</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
