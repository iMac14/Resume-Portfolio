# Portfolio Website - Hosting Deployment Guide

## **Step 1: Choose Your Hosting Provider**

### **Recommended Options:**
- **Shared Hosting** (Easiest): Bluehost, Namecheap, GoDaddy, SiteGround
- **Free Hosting** (Testing): Heroku (Node.js), InfinityFree, 000webhost
- **VPS** (More Control): DigitalOcean, Linode, Vultr

---

## **Step 2: Prepare Project for Hosting**

### **2.1 Update Database Credentials**
Edit `includes/config.php`:
```php
// HOSTING - Update these with your hosting provider's credentials
define('DB_HOST', 'your_host:3306');  // Usually "localhost" or IP
define('DB_NAME', 'your_database_name');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
```

### **2.2 Enable HTTPS (SSL Certificate)**
```php
// In includes/config.php, the session already checks for HTTPS
'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
```
✅ Most hosting providers offer **free SSL certificates** (Let's Encrypt)

### **2.3 Create .htaccess for URL Rewriting**
Create file: `.htaccess` in root directory
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /MarkPortfolio/
    
    # Redirect HTTP to HTTPS
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
    
    # Remove index.php from URLs
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php?/$1 [L]
</IfModule>
```

---

## **Step 3: Export Your Database**

### **Using phpMyAdmin (Easiest):**
1. Open phpMyAdmin
2. Select database: `mark_db`
3. Click **"Export"** tab
4. Click **"Go"** - downloads as `.sql` file

### **Command Line Alternative:**
```bash
mysqldump -h 127.0.0.1 -P 3307 -u root mark_db > backup_mark_db.sql
```

---

## **Step 4: Upload Project Files**

### **Using FTP/SFTP:**
1. Download **FileZilla** (free FTP client)
2. Connect with hosting credentials:
   - Host: `your_domain.com` or FTP host from provider
   - Username: FTP username
   - Password: FTP password
3. Upload all files to `public_html/MarkPortfolio/`

### **Using File Manager (cPanel):**
1. Login to cPanel
2. Go to **File Manager**
3. Create folder: `MarkPortfolio`
4. Upload all project files there

---

## **Step 5: Import Database on Hosting**

### **Using Hosting's phpMyAdmin:**
1. Login to phpMyAdmin (via cPanel or direct URL)
2. Create new database with your name
3. Click **"Import"** tab
4. Select your `.sql` backup file
5. Click **"Go"**

### **Update credentials after import:**
Edit `includes/config.php` with hosting database credentials

---

## **Step 6: Configure Admin Panel**

### **Create Admin User:**
1. Access `admin/login.php`
2. If no admin exists, create one via database:
```sql
INSERT INTO admins (username, password, email) 
VALUES ('admin', PASSWORD('your_password'), 'your_email@example.com');
```

---

## **Step 7: Test Everything**

✅ **Check these:**
- [ ] Home page loads: `yourdomain.com/MarkPortfolio/`
- [ ] Admin login works: `yourdomain.com/MarkPortfolio/admin/login.php`
- [ ] Database connects (no error messages)
- [ ] Images load correctly
- [ ] Forms submit properly
- [ ] HTTPS works (green lock icon)
- [ ] Messages are saved to database

---

## **Step 8: Security Checklist**

- [ ] Hide `config.php` database passwords from public view
- [ ] Remove `HOSTING_GUIDE.md` and other documentation
- [ ] Delete test/development files
- [ ] Ensure `assets/` folder permissions are correct (755)
- [ ] Enable HTTPS (SSL certificate)
- [ ] Set proper directory permissions:
  ```
  chmod 755 /admin/
  chmod 755 /assets/
  chmod 755 /includes/
  chmod 644 *.php files
  ```
- [ ] Keep backups of database regularly

---

## **Common Issues & Solutions**

### **"Database Connection Error"**
- ✓ Check database credentials in `includes/config.php`
- ✓ Ensure database exists on hosting server
- ✓ Verify MySQL is running on hosting

### **"404 Not Found" on pages**
- ✓ Check `.htaccess` file exists
- ✓ Verify `mod_rewrite` is enabled
- ✓ Adjust `RewriteBase` path in `.htaccess`

### **Images not loading**
- ✓ Check `assets/` folder is uploaded
- ✓ Verify image file paths in PHP
- ✓ Check directory permissions

### **HTTPS Mixed Content Warning**
- ✓ Update all URLs to use `https://`
- ✓ Update image/script URLs in code

---

## **Hosting Provider Examples**

### **Bluehost (Recommended)**
- Cost: ~$2.95/month
- Includes: 1-click WordPress, free domain, free SSL
- PHP 7.4+ ✓ MySQL ✓

### **Namecheap**
- Cost: ~$2.98/month
- Includes: Free SSL, 24/7 support
- Excellent for custom PHP projects

### **SiteGround**
- Cost: ~$2.99/month (promo)
- Best customer support
- Great for WordPress/PHP

---

## **Next Steps**

1. **Choose hosting provider**
2. **Buy domain** (optional - can use subdomain first)
3. **Follow this guide** step-by-step
4. **Test thoroughly** before going live
5. **Setup email** (for contact form replies)
6. **Monitor analytics** (add Google Analytics if desired)

---

**Questions? Check your hosting provider's documentation or contact their support!**
