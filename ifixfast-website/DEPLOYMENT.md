# IFixFast Website - Deployment Guide

## 📦 Deployment Options

### Option 1: cPanel Hosting (Recommended for Beginners)

#### Step 1: Prepare Files
1. Download the entire `ifixfast-website` folder
2. Create a ZIP file of all contents

#### Step 2: Upload to cPanel
1. Login to your cPanel
2. Go to **File Manager**
3. Navigate to `public_html` directory
4. Click **Upload** and upload the ZIP file
5. Right-click the ZIP file and select **Extract**
6. Move all files from extracted folder to `public_html` root

#### Step 3: Create Database
1. Go to **MySQL Databases** in cPanel
2. Create a new database:
   - Database name: `cpanel_username_ifixfast`
   - Click **Create Database**
3. Create a database user:
   - Username: `cpanel_username_admin`
   - Password: Generate strong password
   - Click **Create User**
4. Add user to database:
   - Select the user and database
   - Grant **ALL PRIVILEGES**
   - Click **Add**

#### Step 4: Configure Database
1. In File Manager, edit `config/config.php`
2. Update these lines:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'cpanel_username_ifixfast');
   define('DB_USER', 'cpanel_username_admin');
   define('DB_PASS', 'your_generated_password');
   ```
3. Save the file

#### Step 5: Set Permissions
1. Right-click `uploads` folder
2. Select **Change Permissions**
3. Set to `755` or `777`
4. Check "Recurse into subdirectories"
5. Click **Change Permissions**

#### Step 6: Test Website
1. Visit: `http://yourdomain.com`
2. Database tables will auto-create on first visit
3. Admin panel: `http://yourdomain.com?page=admin`
4. Login: admin@ifixfast.com / admin123

#### Step 7: Install SSL Certificate
1. In cPanel, go to **SSL/TLS Status**
2. Click **Run AutoSSL** (if available)
3. Or use **Let's Encrypt** from cPanel
4. After SSL is installed, edit `.htaccess`:
   - Uncomment the HTTPS redirect lines
   ```apache
   RewriteCond %{HTTPS} off
   RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
   ```

---

### Option 2: VPS/Cloud Server (Ubuntu/Debian)

#### Step 1: Install LAMP Stack
```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install Apache
sudo apt install apache2 -y

# Install MySQL
sudo apt install mysql-server -y

# Install PHP and extensions
sudo apt install php php-mysql php-gd php-mbstring php-xml php-curl -y

# Enable Apache modules
sudo a2enmod rewrite
sudo systemctl restart apache2
```

#### Step 2: Secure MySQL
```bash
sudo mysql_secure_installation
```
Follow prompts to set root password and secure installation.

#### Step 3: Create Database
```bash
sudo mysql -u root -p
```
In MySQL prompt:
```sql
CREATE DATABASE ifixfast_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'ifixfast_user'@'localhost' IDENTIFIED BY 'StrongPassword123!';
GRANT ALL PRIVILEGES ON ifixfast_db.* TO 'ifixfast_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### Step 4: Upload Files
```bash
# Using SCP from local machine
scp -r ifixfast-website/* user@your-server-ip:/var/www/html/

# Or using Git
cd /var/www/html
sudo git clone [your-repository-url] ifixfast
```

#### Step 5: Set Permissions
```bash
sudo chown -R www-data:www-data /var/www/html/ifixfast
sudo chmod -R 755 /var/www/html/ifixfast
sudo chmod -R 777 /var/www/html/ifixfast/uploads
```

#### Step 6: Configure Apache Virtual Host
```bash
sudo nano /etc/apache2/sites-available/ifixfast.conf
```

Add:
```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
    DocumentRoot /var/www/html/ifixfast
    
    <Directory /var/www/html/ifixfast>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/ifixfast_error.log
    CustomLog ${APACHE_LOG_DIR}/ifixfast_access.log combined
</VirtualHost>
```

Enable site:
```bash
sudo a2ensite ifixfast.conf
sudo systemctl reload apache2
```

#### Step 7: Install SSL with Let's Encrypt
```bash
# Install Certbot
sudo apt install certbot python3-certbot-apache -y

# Get SSL certificate
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com

# Auto-renewal is set up automatically
# Test renewal:
sudo certbot renew --dry-run
```

#### Step 8: Configure Firewall
```bash
sudo ufw allow 'Apache Full'
sudo ufw enable
```

---

### Option 3: Shared Hosting (FTP Upload)

#### Step 1: Connect via FTP
1. Use FileZilla or any FTP client
2. Connect with credentials from hosting provider:
   - Host: ftp.yourdomain.com
   - Username: your_ftp_username
   - Password: your_ftp_password
   - Port: 21

#### Step 2: Upload Files
1. Navigate to `public_html` or `www` directory
2. Upload all files from `ifixfast-website` folder
3. Maintain directory structure

#### Step 3: Create Database
1. Login to hosting control panel
2. Find MySQL Databases section
3. Create database and user
4. Note down credentials

#### Step 4: Configure
1. Download `config/config.php` via FTP
2. Edit locally with database credentials
3. Upload back to server

#### Step 5: Set Permissions
1. In FTP client, right-click `uploads` folder
2. Set permissions to `755` or `777`

---

## 🔧 Post-Deployment Configuration

### 1. Change Admin Password
```
1. Visit: http://yourdomain.com?page=admin
2. Login with: admin@ifixfast.com / admin123
3. Go to admin settings (to be implemented)
4. Change password immediately
```

### 2. Update Site Information
Edit `config/config.php`:
```php
define('SITE_NAME', 'IFixFast');
define('SITE_TAGLINE', 'Your actual tagline');
define('SITE_EMAIL', 'your-actual-email@domain.com');
define('SITE_PHONE', '+880 1XXX-XXXXXX');
define('SITE_ADDRESS', 'Your actual address');
```

### 3. Configure Email
For contact form emails to work:
- Ensure PHP `mail()` function is enabled
- Or configure SMTP (requires additional setup)
- Test by submitting contact form

### 4. Import Facebook Content
1. Login to admin panel
2. Go to "Import from Facebook"
3. Follow instructions to import:
   - Gallery images/videos
   - Blog posts
   - Testimonials
4. Always provide Facebook post URLs for attribution

### 5. Add Google Analytics (Optional)
Edit `includes/header.php` before `</head>`:
```html
<!-- Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=GA_MEASUREMENT_ID"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'GA_MEASUREMENT_ID');
</script>
```

---

## 🔍 Testing Checklist

After deployment, test:

- [ ] Homepage loads correctly
- [ ] All navigation links work
- [ ] Services page displays
- [ ] Training page and registration form
- [ ] Unlock request form submission
- [ ] Gallery displays (after importing content)
- [ ] Blog page (after importing posts)
- [ ] About page with map
- [ ] Contact form submission
- [ ] Admin login works
- [ ] Admin dashboard displays
- [ ] Content import functionality
- [ ] Mobile responsive design
- [ ] SSL certificate (HTTPS)
- [ ] Facebook attribution links work

---

## 🐛 Common Issues & Solutions

### Issue: Database Connection Error
**Solution:**
- Verify database credentials in `config/config.php`
- Ensure MySQL service is running
- Check if database exists
- Verify user has proper privileges

### Issue: 500 Internal Server Error
**Solution:**
- Check `.htaccess` file syntax
- Verify PHP version (7.4+)
- Check Apache error logs
- Ensure `mod_rewrite` is enabled

### Issue: Upload Directory Not Writable
**Solution:**
```bash
sudo chmod -R 777 /var/www/html/ifixfast/uploads
# Or via FTP: Set permissions to 777
```

### Issue: Blank White Page
**Solution:**
- Enable error reporting in `config/config.php`:
  ```php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  ```
- Check PHP error logs
- Verify all files uploaded correctly

### Issue: Admin Login Not Working
**Solution:**
- Clear browser cache and cookies
- Check if PHP sessions are enabled
- Verify `admin_users` table exists in database
- Try resetting admin password in database

### Issue: Images Not Displaying
**Solution:**
- Check file paths in database
- Verify `uploads/` directory exists
- Check file permissions
- Ensure images were uploaded correctly

---

## 📊 Performance Optimization

### 1. Enable Caching
Already configured in `.htaccess` for:
- Browser caching
- GZIP compression

### 2. Optimize Images
Before uploading to gallery:
- Resize to appropriate dimensions
- Convert to WebP format
- Compress using tools like TinyPNG

### 3. Enable OPcache
Edit `php.ini`:
```ini
opcache.enable=1
opcache.memory_consumption=128
opcache.max_accelerated_files=10000
```

### 4. Use CDN (Optional)
- Sign up for Cloudflare (free)
- Point domain to Cloudflare
- Enable caching and optimization

---

## 🔐 Security Hardening

### 1. Change Database Prefix
In `database/schema.sql`, add prefix to table names:
```sql
CREATE TABLE IF NOT EXISTS wp_services ...
```

### 2. Disable Directory Listing
Already configured in `.htaccess`:
```apache
Options -Indexes
```

### 3. Hide PHP Version
Edit `php.ini`:
```ini
expose_php = Off
```

### 4. Regular Backups
Set up automated backups:
- Database: Daily
- Files: Weekly
- Use cPanel backup or custom script

### 5. Update Regularly
- Keep PHP updated
- Monitor security advisories
- Update dependencies

---

## 📞 Support & Maintenance

### Regular Maintenance Tasks
- [ ] Weekly: Check for new messages/requests
- [ ] Weekly: Import new Facebook content
- [ ] Monthly: Review and update services/courses
- [ ] Monthly: Check for broken links
- [ ] Monthly: Review analytics
- [ ] Quarterly: Update testimonials
- [ ] Quarterly: Backup database and files

### Getting Help
- Check README.md for documentation
- Review error logs for issues
- Contact hosting support for server issues
- Email: info@ifixfast.com

---

## ✅ Go-Live Checklist

Before making site public:

- [ ] SSL certificate installed and working
- [ ] Admin password changed from default
- [ ] Site information updated in config
- [ ] Logo and branding added
- [ ] Facebook content imported
- [ ] All forms tested and working
- [ ] Email notifications working
- [ ] Mobile responsive verified
- [ ] All pages reviewed for content
- [ ] Privacy policy reviewed
- [ ] Google Maps location updated
- [ ] Social media links verified
- [ ] Analytics installed (optional)
- [ ] Backup system configured
- [ ] 404 page tested
- [ ] Performance tested
- [ ] Security headers verified

---

**Deployment Complete! 🎉**

Your IFixFast website is now live and ready to serve customers!

For questions or support, refer to README.md or contact the development team.
