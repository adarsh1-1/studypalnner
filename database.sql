-- Structured Study Planner Database Schema

CREATE DATABASE IF NOT EXISTS study_planner;
USE study_planner;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Goals table
CREATE TABLE IF NOT EXISTS goals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    deadline DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Templates table
CREATE TABLE IF NOT EXISTS templates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(100) NOT NULL,
    task_title VARCHAR(255) NOT NULL,
    step_order INT NOT NULL
);

-- Tasks table
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    goal_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    status ENUM('pending', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (goal_id) REFERENCES goals(id) ON DELETE CASCADE
);

-- Create indexes for better performance
CREATE INDEX idx_user_id ON goals(user_id);
CREATE INDEX idx_goal_id ON tasks(goal_id);
CREATE INDEX idx_category ON templates(category);

-- Insert default templates for AWS
INSERT INTO templates (category, task_title, step_order) VALUES
('AWS', 'Set up AWS account', 1),
('AWS', 'Create IAM users and roles', 2),
('AWS', 'Set up EC2 instances', 3),
('AWS', 'Configure RDS database', 4),
('AWS', 'Set up S3 buckets', 5),
('AWS', 'Configure CloudFront', 6),
('AWS', 'Set up CloudWatch monitoring', 7),
('AWS', 'Implement auto-scaling', 8);

-- Insert default templates for DevOps
INSERT INTO templates (category, task_title, step_order) VALUES
('DevOps', 'Install Docker', 1),
('DevOps', 'Create Dockerfile', 2),
('DevOps', 'Set up Docker Compose', 3),
('DevOps', 'Install Kubernetes', 4),
('DevOps', 'Create Kubernetes manifests', 5),
('DevOps', 'Set up CI/CD pipeline', 6),
('DevOps', 'Configure monitoring', 7),
('DevOps', 'Set up log aggregation', 8);

-- Insert default templates for PHP
INSERT INTO templates (category, task_title, step_order) VALUES
('PHP', 'Set up PHP environment', 1),
('PHP', 'Learn PHP basics', 2),
('PHP', 'Understand OOP concepts', 3),
('PHP', 'Learn database connections (PDO)', 4),
('PHP', 'Implement user authentication', 5),
('PHP', 'Create MVC structure', 6),
('PHP', 'Write unit tests', 7),
('PHP', 'Deploy to production', 8);
