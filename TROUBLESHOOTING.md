# Troubleshooting Checklist

Use this checklist when something isn't working.

## ❌ Application Won't Load / Blank Page

- [ ] Apache is running in XAMPP (green status)?
- [ ] MySQL is running in XAMPP (green status)?
- [ ] Files are in: `C:\xampp\htdocs\structured-study-planner\`
- [ ] URL is: `http://localhost/structured-study-planner/`
- [ ] Did you wait 10 seconds after starting Apache?
- [ ] Try hard refresh (Ctrl+Shift+R or Cmd+Shift+R)
- [ ] Check browser console for errors (F12)

**Fix**: Restart Apache and MySQL, then refresh page

---

## ❌ Database Connection Failed

- [ ] MySQL shows as "Running" in XAMPP?
- [ ] Database `study_planner` exists in phpMyAdmin?
- [ ] Did you import `database.sql` file?
- [ ] Check `config.php` has correct database name

**Testing**:
1. Open `http://localhost/phpmyadmin`
2. Click on `study_planner` database
3. Should show 4 tables: users, goals, tasks, templates
4. If not visible, import database.sql again

**Fix**:
```
1. Open phpMyAdmin
2. Delete study_planner database (if exists)
3. Create new database: study_planner
4. Import database.sql
5. Refresh application
```

---

## ❌ Can't Register / Too Many Error Messages

- [ ] Email format is valid (contains @)?
- [ ] Password is at least 6 characters?
- [ ] Password and confirm match exactly?
- [ ] No special characters in fields?
- [ ] Email not already used?

**Test Registration**:
```
Name: Test User
Email: testuser123@example.com
Password: password123
Confirm: password123
```

---

## ❌ Can't Login / Invalid Credentials

- [ ] Email is exactly as registered (case-sensitive)?
- [ ] Password is exactly as entered (case-sensitive)?
- [ ] Account was successfully registered first?
- [ ] Check MySQL is running?

**Fix**:
1. Try registering with new email
2. Use simple password first: `test123`
3. Then try login immediately

---

## ❌ No Tasks When Creating Goal

- [ ] Goal was created successfully?
- [ ] Category was selected from dropdown?
- [ ] Did you press "Create Goal" button?
- [ ] Page didn't show error messages?

**Fix**:
1. Go back to dashboard
2. Refresh the page (F5)
3. Click "View Tasks" on the goal again
4. If still no tasks, check browser console (F12)

---

## ❌ Progress Bar Not Updating

- [ ] Clicked "Mark Complete" button?
- [ ] Button loads or shows immediately?
- [ ] Did you wait for page to fully load?
- [ ] Try refresh the page (F5)?

**Fix**: Every task update refreshes the page automatically. If blank, MySQL may have timed out. Restart MySQL.

---

## ❌ Dashboard Shows Empty / No Goals

- [ ] Are you logged in?
- [ ] Did you create any goals yet?
- [ ] Try creating a goal to test

**First time**: This is normal. Create a goal and it will appear.

---

## ❌ Logout Not Working

- [ ] Did you click the "Logout" button?
- [ ] Page should reload to login page
- [ ] Try clicking it again or refresh

**Fix**: Manually navigate to `http://localhost/structured-study-planner/login.php`

---

## ❌ Permission Denied / Access Denied Error

- [ ] Are you logged in? (Check navbar for your name)
- [ ] Each page needs login to function
- [ ] Going to pages directly may show errors

**Fix**: 
1. Login first at `http://localhost/structured-study-planner/login.php`
2. Then access dashboard and other pages

---

## ❌ "File Not Found" or 404 Error

| Check | Fix |
|-------|-----|
| Wrong URL? | Should be `http://localhost/structured-study-planner/` |
| Missing files? | Extract all files to folder again |
| XAMPP not started? | Start Apache in XAMPP Control Panel |
| Typo in folder name? | Should be exactly: `structured-study-planner` |

---

## ❌ Page Loads But Looks Broken

- [ ] CSS file loading? (Styled buttons and colors visible?)
- [ ] Try hard refresh (Ctrl+Shift+R)
- [ ] Check browser console for CSS errors (F12)
- [ ] All styles in `style.css`?

**Fix**: 
1. Hard refresh: Ctrl+Shift+R
2. Wait 3 seconds for page to load
3. Check if colors and styling appear

---

## ✅ Quick Health Check

**Step 1: Services Running?**
```
XAMPP Control Panel:
☐ Apache shows green "Running"
☐ MySQL shows green "Running"
```

**Step 2: Database OK?**
```
Go to: http://localhost/phpmyadmin
☐ Can access phpMyAdmin
☐ See "study_planner" database in left sidebar
☐ Click it → shows 4 tables
```

**Step 3: App Loads?**
```
Go to: http://localhost/structured-study-planner/
☐ See home page with "Structured Study Planner" title
☐ See "Get Started" and "Login" buttons
```

**Step 4: Can Register?**
```
☐ Click "Get Started"
☐ Enter test details
☐ Click "Register"
☐ See success message
```

**Step 5: Can Login?**
```
☐ Click "Login here" on success page
☐ Enter credentials
☐ Click "Login"
☐ See dashboard with "Create New Goal" button
```

If all 5 steps pass ✅ - Your app is working perfectly!

---

## 🔥 Nuclear Option (Complete Reset)

If nothing works, do a complete reset:

```
1. XAMPP Control Panel → Stop Apache
2. XAMPP Control Panel → Stop MySQL
3. Wait 5 seconds
4. Delete entire folder: C:\xampp\htdocs\structured-study-planner
5. Extract files again fresh to: C:\xampp\htdocs\structured-study-planner
6. Open phpMyAdmin → Delete "study_planner" database
7. Start Apache → Start MySQL
8. Create new database "study_planner"
9. Import database.sql
10. Access http://localhost/structured-study-planner/
```

---

## 📞 Still Having Issues?

1. **Check README.md** - Detailed documentation
2. **Check XAMPP_SETUP.md** - Installation steps
3. **Check QUICK_START.md** - Basic workflow
4. **Review error message carefully** - Copy exact error text
5. **Browser console (F12)** - Check for JavaScript errors
6. **phpMyAdmin** - Verify database structure

---

## 📝 Useful Shortcuts

| Task | Command/Action |
|------|-----------------|
| Check MySQL running | Open XAMPP Control Panel |
| Access database | `http://localhost/phpmyadmin` |
| Launch app | `http://localhost/structured-study-planner/` |
| Developer console | F12 in browser |
| Hard refresh | Ctrl+Shift+R (Windows) or Cmd+Shift+R (Mac) |
| View page source | Ctrl+U in browser |

---

**Most issues are solved by**: 
1. Restarting Apache and MySQL
2. Hard refresh (Ctrl+Shift+R)
3. Checking database in phpMyAdmin

Good luck! 🍀
