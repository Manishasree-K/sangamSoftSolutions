# SANGAM SOFT SOLUTIONS - Dashboard Setup Guide

## Problem: MySQL Port 3306 Conflict

The error "Access denied for user 'root'@'localhost'" occurs because MySQL in XAMPP cannot start due to **Port 3306 being used by another application**.

## Solution Steps:

### Step 1: Stop Conflicting Application

**Find what's using port 3306:**

1. Press `Windows + R`
2. Type `cmd` and press Enter
3. Run this command:
   ```
   netstat -ano | findstr :3306
   ```
4. You'll see output like:
   ```
   TCP    0.0.0.0:3306           0.0.0.0:0               LISTENING       12345
   ```
5. Note the last number (PID) - in this example: **12345**

**Stop the conflicting process:**

1. Press `Ctrl + Shift + Esc` to open Task Manager
2. Go to "Details" tab
3. Find the process with PID 12345
4. Common culprits:
   - MySQL Workbench
   - WAMP Server
   - Another MySQL installation
   - Docker containers
5. Right-click → "End task"

### Step 2: Start MySQL in XAMPP

1. Open **XAMPP Control Panel**
2. Click **"Start"** next to MySQL
3. It should now show green "Running" status
4. If it still fails, try Option 2 below

### Option 2: Change MySQL Port (Alternative)

If you can't stop the conflicting application:

1. In XAMPP Control Panel, click **"Config"** next to MySQL
2. Select **"my.ini"**
3. Find all lines with `port=3306` (use Ctrl+F)
4. Change them to `port=3307`
5. Save the file
6. Stop and Start MySQL in XAMPP
7. Update `config.php`:
   ```php
   define('DB_HOST', 'localhost:3307');
   ```

### Step 3: Create Database

1. Open browser: http://localhost/phpmyadmin
2. Click **"Import"** tab
3. Click **"Choose File"**
4. Select `database.sql` from your project folder
5. Click **"Go"**
6. You should see: "Database created successfully"

### Step 4: Access Dashboard

1. Go to: http://localhost/sangham_soft_solutions/dashboard.php
2. Login password: **admin123**
3. You should now see the dashboard!

### Step 5: Test Contact Form

1. Visit your website's contact page
2. Fill out and submit the form
3. Check dashboard - message will appear
4. You'll receive email at info@sangamsoft.com

## Troubleshooting:

### Error: "Database 'sangam_soft_solutions' doesn't exist"
**Solution:** Import database.sql via phpMyAdmin (Step 3)

### Error: "Access denied for user 'root'@'localhost'"
**Solution:** 
- Make sure MySQL is running (green in XAMPP)
- Check if you set a MySQL password
- If yes, update config.php: `define('DB_PASS', 'your_password');`

### Error: "Could not find driver"
**Solution:** Enable PHP MySQL extension in php.ini:
1. Open XAMPP → PHP → php.ini
2. Find: `;extension=mysqli`
3. Remove the semicolon: `extension=mysqli`
4. Restart Apache

## Files Overview:

- **config.php** - Database configuration (edit if needed)
- **database.sql** - Database schema (import this)
- **submit_form.php** - Handles form submissions
- **dashboard.php** - Admin dashboard (view messages)
- **index.html** - Home page with contact form
- **contact.html** - Contact page with form

## Security Notes:

1. **Change admin password** in config.php:
   ```php
   define('ADMIN_PASSWORD', 'your_secure_password');
   ```

2. **Change email addresses** in config.php:
   ```php
   define('ADMIN_EMAIL', 'your-email@example.com');
   define('FROM_EMAIL', 'noreply@yourdomain.com');
   ```

3. **Protect dashboard.php** - Consider adding IP whitelist or .htaccess protection

## Quick Test:

After setup, test the complete flow:
1. Submit contact form → Should show success message
2. Check dashboard → Should see the message
3. Check email → Should receive notification
4. Mark as "Read" in dashboard → Status should update
5. Mark as "Replied" → Status should update

## Support:

If you still face issues:
1. Check XAMPP error logs (click "Logs" button)
2. Ensure PHP version is 7.4 or higher
3. Verify MySQL service is actually running
4. Try restarting XAMPP completely

---

**Default Login Credentials:**
- Dashboard URL: http://localhost/sangham_soft_solutions/dashboard.php
- Username: Not required (password only)
- Password: admin123