# Structured Study Planner

A simple PHP + MySQL web application for managing learning goals, auto-generating tasks from templates, and tracking progress.

## Features

✅ **User Authentication** - Register and login with secure password hashing  
✅ **Learning Goals** - Create goals with title, category, and deadline  
✅ **Auto-Generated Tasks** - Tasks are automatically created from category templates  
✅ **Progress Tracking** - Visual progress bars showing completion percentage  
✅ **Task Management** - Mark tasks as pending or completed  
✅ **Responsive Design** - Works on desktop and mobile devices  

## Tech Stack

- **Backend**: PHP (no frameworks)
- **Database**: MySQL
- **Frontend**: HTML + CSS (no frameworks)
- **Security**: PDO prepared statements, password_hash, session-based authentication

## Requirements

- PHP 7.4+
- MySQL 5.7+
- Apache/XAMPP with PHP and MySQL support

## Installation

### Step 1: Download and Setup

1. Download or clone the project files to your XAMPP htdocs folder:
   ```
   C:\xampp\htdocs\structured-study-planner
   ```

### Step 2: Create Database

1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database named `study_planner`
3. Import the `database.sql` file:
   - Click on the `study_planner` database
   - Go to the "Import" tab
   - Select `database.sql` file
   - Click "Go"

Alternatively, you can manually run the SQL commands from `database.sql` in phpMyAdmin.

### Step 3: Configure Database Connection

The database configuration is in `config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'study_planner');
```

If your MySQL has a password, update `DB_PASS` accordingly.

### Step 4: Start the Application

1. Start XAMPP (Apache and MySQL)
2. Open your browser and go to:
   ```
   http://localhost/structured-study-planner/
   ```

## Usage

### 1. Register
- Click "Get Started" or navigate to register.php
- Enter your name, email, and password
- Submit the form

### 2. Login
- Enter your registered email and password
- Click "Login"

### 3. Create a Learning Goal
- Click "+ Create New Goal" on the dashboard
- Fill in:
  - **Goal Title**: What you want to learn (e.g., "Master AWS")
  - **Category**: Select AWS, DevOps, or PHP
  - **Deadline**: When you want to complete it
- Click "Create Goal"
- Tasks will be automatically generated from the template!

### 4. Track Progress
- On the dashboard, you'll see all your goals with progress bars
- Click "View Tasks" on any goal to see the detailed task list
- Mark tasks as complete as you progress
- Watch the progress bar update in real-time

## File Structure

```
structured-study-planner/
├── index.php              # Home page
├── register.php           # User registration
├── login.php              # User login
├── logout.php             # User logout
├── dashboard.php          # Goals overview with progress
├── create_goal.php        # Create new learning goal
├── tasks.php              # View and manage tasks for a goal
├── update_task.php        # Update task status
├── config.php             # Database configuration (PDO)
├── database.sql           # Database schema and seed data
├── style.css              # Stylesheet
└── README.md              # This file
```

## Database Schema

### users
- `id` - Primary key
- `name` - User's full name
- `email` - Unique email address
- `password` - Bcrypt hashed password
- `created_at` - Registration timestamp

### goals
- `id` - Primary key
- `user_id` - Foreign key to users
- `title` - Goal title
- `category` - AWS | DevOps | PHP
- `deadline` - Target completion date
- `created_at` - Creation timestamp

### templates
- `id` - Primary key
- `category` - AWS | DevOps | PHP
- `task_title` - Task description
- `step_order` - Order of task in sequence

### tasks
- `id` - Primary key
- `goal_id` - Foreign key to goals
- `title` - Task title
- `status` - pending | completed
- `created_at` - Creation timestamp

## Security Features

✅ **Password Hashing** - Uses password_hash() with BCRYPT algorithm  
✅ **Password Verification** - Uses password_verify() for login  
✅ **Prepared Statements** - PDO prepared statements prevent SQL injection  
✅ **Session-Based Auth** - Session tokens verify user identity  
✅ **Input Validation** - Email, password, and form data validation  
✅ **CSRF Protection** - Can be added with tokens if needed  

## Pre-loaded Templates

### AWS Track (8 tasks)
1. Set up AWS account
2. Create IAM users and roles
3. Set up EC2 instances
4. Configure RDS database
5. Set up S3 buckets
6. Configure CloudFront
7. Set up CloudWatch monitoring
8. Implement auto-scaling

### DevOps Track (8 tasks)
1. Install Docker
2. Create Dockerfile
3. Set up Docker Compose
4. Install Kubernetes
5. Create Kubernetes manifests
6. Set up CI/CD pipeline
7. Configure monitoring
8. Set up log aggregation

### PHP Track (8 tasks)
1. Set up PHP environment
2. Learn PHP basics
3. Understand OOP concepts
4. Learn database connections (PDO)
5. Implement user authentication
6. Create MVC structure
7. Write unit tests
8. Deploy to production

## Troubleshooting

### "Database connection failed"
- Check MySQL is running in XAMPP
- Verify database name is `study_planner`
- Check username/password in config.php

### "Email already registered"
- This email is already in the database
- Use a different email or login with existing account

### "Tasks page shows white screen"
- Make sure you're logged in
- Try going back to dashboard and clicking "View Tasks" again
- Check the goal_id parameter in the URL

### All forms not working
- Make sure `<form method="POST">` tags are present
- Verify POST parameters match expected names in PHP

## Common Issues & Solutions

### Issue: Login always fails
**Solution**: Ensure passwords match and no typos in email

### Issue: Progress bar not updating
**Solution**: Task status updates are instant. Refresh the page to see latest changes

### Issue: Can't create goals
**Solution**: Make sure you're logged in first

## Future Enhancements

- [ ] Add email verification on registration
- [ ] Password reset functionality
- [ ] Ability to add custom tasks
- [ ] Duplicate goal functionality
- [ ] Export progress reports
- [ ] Dark mode theme
- [ ] Multiple categories per goal
- [ ] Collaborative goals (team learning)

## License

This project is free to use and modify.

## Support

For issues or questions:
1. Check the troubleshooting section
2. Verify all files are in the correct directory
3. Check that MySQL database is running
4. Ensure PHP version is 7.4+

---

**Happy Learning!** 🚀
