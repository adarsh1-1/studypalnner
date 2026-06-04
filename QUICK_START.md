# Quick Start Guide

Get the Structured Study Planner running in 5 minutes!

## 📋 Pre-requisites
- XAMPP installed with Apache and MySQL
- Project files in `C:\xampp\htdocs\structured-study-planner\`

## 🚀 Quick Setup (5 Steps)

### Step 1: Start Services
- Open XAMPP Control Panel
- Click "Start" next to Apache
- Click "Start" next to MySQL
- Wait for both to show green status

### Step 2: Create Database
- Open browser → `http://localhost/phpmyadmin`
- Click "New" in left sidebar
- Enter name: `study_planner`
- Click "Create"
- Click on `study_planner` database
- Go to "Import" tab
- Choose file: `database.sql`
- Click "Go"
- Wait for completion message

### Step 3: Launch Application
- Open browser → `http://localhost/structured-study-planner/`
- You should see the home page

### Step 4: Register Account
- Click "Get Started"
- Fill in your details
- Click "Register"
- Wait for success message

### Step 5: Start Learning!
- Click "Login here"
- Enter your credentials
- Click "Create New Goal"
- Fill in goal details
- Select a category (AWS, DevOps, or PHP)
- Click "Create Goal"
- Watch tasks auto-generate! ✨

## 📊 Dashboard Features

**Your Learning Goals** - Shows all your goals with:
- ✅ Progress bars (visual % complete)
- 🎯 Task count (X/Y completed)
- 📅 Deadline countdown
- 🏷️ Category badges

**Quick Actions**:
- View Tasks - See all tasks for a goal
- Mark Complete - Finish individual tasks
- Back to Dashboard - Return to overview

## 📁 File Guide

| File | Purpose |
|------|---------|
| `index.php` | Home page entry point |
| `register.php` | User registration |
| `login.php` | User authentication |
| `dashboard.php` | Goal overview & progress |
| `create_goal.php` | Create new learning goal |
| `tasks.php` | View & manage tasks |
| `update_task.php` | Mark tasks complete |
| `config.php` | Database configuration |
| `style.css` | App styling |
| `database.sql` | Database schema & data |

## 🔧 If Something Goes Wrong

### MySQL Connection Error
```
→ Check MySQL is running in XAMPP (green status)
→ Restart MySQL: Stop then Start
→ Refresh your browser
```

### 404 Page Not Found
```
→ Check files are in: C:\xampp\htdocs\structured-study-planner\
→ URL should be: http://localhost/structured-study-planner/
→ Make sure index.php exists in folder
```

### Can't Login
```
→ Verify email is exact (case-sensitive)
→ Check password is correct and case-sensitive
→ Try registering with a different email first
```

### Tasks Show as 0 Tasks
```
→ Very first goal creation takes 1-2 seconds
→ Refresh the page
→ Click View Tasks again from dashboard
```

## 🎯 Example Workflow

1. **Register**: john@example.com / password123
2. **Login**: john@example.com / password123
3. **Create Goal**:
   - Title: "Learn AWS in 3 months"
   - Category: AWS
   - Deadline: 3 months from today
4. **See Dashboard**: 8 AWS tasks auto-generated!
5. **Track Progress**:
   - Click "View Tasks"
   - Mark "Set up AWS account" as complete
   - Progress bar updates to 12.5%
   - Back to dashboard, goal card shows 1/8 tasks

## 🔒 Security Highlights

✅ Passwords hashed with bcrypt  
✅ SQL injection prevented with PDO  
✅ Session-based authentication  
✅ Email validation  
✅ Input sanitization

## 📚 Learning Paths Available

### AWS Path (8 tasks)
Account setup → IAM → EC2 → RDS → S3 → CloudFront → CloudWatch → Auto-scaling

### DevOps Path (8 tasks)
Docker → Dockerfile → Compose → Kubernetes → K8s Manifests → CI/CD → Monitoring → Logging

### PHP Path (8 tasks)
Setup → Basics → OOP → PDO → Auth → MVC → Testing → Deployment

## 💡 Pro Tips

- 💾 Progress is auto-saved to database
- ↩️ Can mark done tasks as pending again
- 🎨 Dashboard shows color-coded progress
- 📱 Mobile responsive - works on phones
- ⚡ All pages load instantly (no delays)

## 📞 Support Resources

- **See README.md** for detailed documentation
- **See XAMPP_SETUP.md** for detailed XAMPP setup
- Check **troubleshooting sections** in README

## ⏱️ Typical Usage Time

- Setup: 5 minutes
- Register: 1 minute
- Create goal: 1 minute
- Daily tracking: 2-5 minutes

---

**That's it! You're ready to start learning! 🎓**

Next steps:
1. Create a learning goal
2. Create 2-3 more goals in different categories
3. Mark some tasks as complete daily
4. Watch your progress grow!

Happy learning! 🚀
