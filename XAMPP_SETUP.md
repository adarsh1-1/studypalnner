# XAMPP Setup Guide

This guide walks you through setting up XAMPP and running the Structured Study Planner application.

## Prerequisites

- Windows 10/11 (or Mac/Linux)
- Administrator access to your computer
- At least 500MB free disk space

## Step 1: Download and Install XAMPP

1. Go to https://www.apachefriends.org/download.html
2. Download **XAMPP for Windows** (latest version)
3. Run the installer
4. Choose installation location (default is fine: `C:\xampp`)
5. Select components:
   - ✓ Apache (required)
   - ✓ MySQL (required)
   - ✓ PHP (required)
   - ✓ phpMyAdmin (recommended)
6. Click "Next" and complete installation
7. Launch XAMPP Control Panel when installation finishes

## Step 2: Start Apache and MySQL

In XAMPP Control Panel:

1. Click "Start" next to **Apache**
2. Click "Start" next to **MySQL**

You should see:
- Apache: Green highlight with "Running"
- MySQL: Green highlight with "Running"

## Step 3: Download and Place Project Files

1. Extract the project files to:
   ```
   C:\xampp\htdocs\structured-study-planner
   ```

2. The folder structure should look like:
   ```
   C:\xampp\htdocs\
   └── structured-study-planner/
       ├── index.php
       ├── register.php
       ├── login.php
       ├── dashboard.php
       ├── config.php
       ├── database.sql
       ├── style.css
       └── README.md
   ```

## Step 4: Create and Setup Database

### Method 1: Using phpMyAdmin (Recommended)

1. Open browser and go to: `http://localhost/phpmyadmin`
2. You should see the phpMyAdmin interface
3. Click "New" button on the left sidebar
4. Enter database name: `study_planner`
5. Click "Create"
6. Now click on the `study_planner` database (in left sidebar)
7. Click the "Import" tab
8. Click "Choose File"
9. Select `database.sql` from your project folder
10. Click "Go" at the bottom
11. You should see successful import messages

### Method 2: Using MySQL Command Line

1. Open Command Prompt
2. Navigate to XAMPP MySQL:
   ```cmd
   cd C:\xampp\mysql\bin
   ```
3. Login to MySQL:
   ```cmd
   mysql -u root
   ```
4. Run these commands:
   ```sql
   CREATE DATABASE study_planner;
   USE study_planner;
   SOURCE C:/xampp/htdocs/structured-study-planner/database.sql;
   EXIT;
   ```

## Step 5: Verify Database Setup

1. Go to `http://localhost/phpmyadmin`
2. In left sidebar, you should see `study_planner` database
3. Click on it and verify these tables exist:
   - users
   - goals
   - tasks
   - templates

If you see all 4 tables, your database is ready!

## Step 6: Launch the Application

1. Open your browser
2. Go to: `http://localhost/structured-study-planner/`
3. You should see the home page
4. Click "Get Started" to register a new account

## First Time User Walkthrough

### Register
1. Click "Get Started"
2. Enter your name
3. Enter your email
4. Enter password (at least 6 characters)
5. Confirm password
6. Click "Register"
7. You'll see success message
8. Click "Login here" link

### Login
1. Enter your email
2. Enter your password
3. Click "Login"
4. You'll be taken to the dashboard

### Create Your First Goal
1. Click "+ Create New Goal"
2. Goal Title: "Learn AWS Basics"
3. Category: "AWS"
4. Deadline: Select a date 1-3 months away
5. Click "Create Goal"
6. You'll see 8 tasks auto-generated from the AWS template!

### Track Progress
1. On dashboard, see the goal card with progress bar
2. Click "View Tasks"
3. Click "Mark Complete" on tasks as you progress
4. Watch the progress bar update
5. Go back to dashboard - the goal card progress updates too!

## Troubleshooting

### "Cannot connect to database"
**Problem**: MySQL not running  
**Solution**: 
1. Open XAMPP Control Panel
2. Check MySQL status (should show green and "Running")
3. If not running, click "Start" button
4. Wait 10 seconds for MySQL to fully start
5. Refresh your browser

### "File not found" when accessing the app
**Problem**: Files not in correct location  
**Solution**:
1. Check files are in: `C:\xampp\htdocs\structured-study-planner\`
2. Verify you can see all PHP files there
3. Try accessing: `http://localhost/structured-study-planner/index.php`

### "Access Denied" error
**Problem**: Database credentials wrong or user doesn't exist  
**Solution**:
1. In `config.php`, verify:
   - DB_HOST is 'localhost'
   - DB_USER is 'root' (default for XAMPP)
   - DB_PASS is '' (empty string for default XAMPP)
   - DB_NAME is 'study_planner'

### phpMyAdmin won't open
**Problem**: Apache not running  
**Solution**:
1. Open XAMPP Control Panel
2. Click "Start" next to Apache
3. Wait for green highlight
4. Refresh browser on phpmyadmin page

### Can't login after registering
**Problem**: Account already exists or wrong email  
**Solution**:
1. Verify you're using the SAME email you registered with
2. Verify password is correct (case-sensitive)
3. Try registering with a different email if still having issues

## Stopping the Application

When you're done:

1. Open XAMPP Control Panel
2. Click "Stop" next to Apache
3. Click "Stop" next to MySQL
4. Close XAMPP

## Running the Application Again

Next time you want to use the app:

1. Open XAMPP Control Panel
2. Click "Start" next to Apache
3. Click "Start" next to MySQL
4. Go to: `http://localhost/structured-study-planner/`
5. Login with your account

## Additional Resources

- **XAMPP Official**: https://www.apachefriends.org/
- **PHP Docs**: https://www.php.net/manual/
- **MySQL Docs**: https://dev.mysql.com/doc/

## Need Help?

If you encounter any issues:

1. Check that Apache and MySQL are running (green status in XAMPP)
2. Verify database exists in phpMyAdmin
3. Make sure all PHP files are in the correct folder
4. Try restarting Apache and MySQL
5. Clear your browser cache and try again
6. Check the browser console for JavaScript errors (F12 key)

---

**You're all set! Enjoy the Structured Study Planner!** 🎓
