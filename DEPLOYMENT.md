# Church Attendance System Deployment Guide

This system is designed to be hosted on **InfinityFree**. Follow these steps to set it up:

## 1. Database Setup
1. Log in to your InfinityFree Control Panel.
2. Go to **MySQL Databases**.
3. Create a new database named `if0_41736045_churchms` (if not already created).
4. Open **phpMyAdmin** for that database.
5. Click the **Import** tab and upload the `schema.sql` file provided in this package.

## 2. Configuration
1. Open the `config.php` file.
2. Update the `DB_PASS` value with your actual MySQL password (you can find this in your InfinityFree client area).
3. If your database name is different, update `DB_NAME`.

## 3. Upload Files
1. Use the InfinityFree **Online File Manager** or an FTP client (like FileZilla).
2. Upload all files from the `church_attendance` folder into the `htdocs` directory of your website.
   - **IMPORTANT:** Ensure you upload the files **inside** the `htdocs` folder, not the folder itself. Your `index.php` should be at `htdocs/index.php`.
   - **403 Forbidden Fix:** If you see a 403 error, make sure the `.htaccess` file was uploaded. Also, ensure your file permissions are set correctly (usually 644 for files and 755 for folders).

## 4. Initial Login
- **URL:** `http://your-domain.infinityfreeapp.com/login.php`
- **Username:** `admin`
- **Password:** `admin123`
- *Note: Please change your password immediately after logging in for security.*

## Features
- **Admin Panel:** Manage Groups, Leaders, and Members. View comprehensive attendance reports.
- **Leader Panel:** Group leaders can log in to see their members and mark daily attendance.
- **Majestic UI:** Responsive design that works on mobile and desktop.
