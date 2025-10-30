# IFixFast Website

A complete, responsive website for IFixFast brand - Mobile Repair, Training & Unlock Services.

## 🌟 Features

- **8 Complete Pages**: Home, Services, Training, Unlock Request, Gallery, About, Contact, Blog
- **Admin Panel**: Full content management system
- **Facebook Content Import**: Import content from Facebook pages with proper attribution
- **Responsive Design**: Mobile-first, works on all devices
- **SEO Optimized**: Meta tags, Schema.org structured data
- **Secure**: Password hashing, SQL injection protection, XSS prevention
- **Attribution System**: Automatic Facebook source attribution for all content

## 📋 Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- mod_rewrite enabled (for clean URLs)

## 🚀 Installation

### Option 1: cPanel/Shared Hosting

1. **Upload Files**
   - Download the project ZIP
   - Extract and upload all files to your `public_html` or `www` directory
   - Or upload ZIP and extract via cPanel File Manager

2. **Create Database**
   - Go to cPanel > MySQL Databases
   - Create a new database (e.g., `ifixfast_db`)
   - Create a database user and assign to the database
   - Note down: database name, username, password

3. **Configure Database**
   - Edit `config/config.php`
   - Update database credentials:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'your_database_name');
     define('DB_USER', 'your_database_user');
     define('DB_PASS', 'your_database_password');
     ```

4. **Set Permissions**
   - Set `uploads/` directory to 755 or 777
   - Ensure PHP can write to this directory

5. **Access Website**
   - Visit: `http://yourdomain.com`
   - Admin Panel: `http://yourdomain.com?page=admin`

### Option 2: Local Development (XAMPP/WAMP/MAMP)

1. **Install XAMPP/WAMP/MAMP**
   - Download and install from official website

2. **Copy Project**
   - Copy `ifixfast-website` folder to:
     - XAMPP: `C:\xampp\htdocs\`
     - WAMP: `C:\wamp64\www\`
     - MAMP: `/Applications/MAMP/htdocs/`

3. **Start Services**
   - Start Apache and MySQL

4. **Create Database**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Create database: `ifixfast_db`
   - Database will auto-populate on first visit

5. **Configure**
   - Edit `config/config.php` if needed
   - Default settings work for localhost

6. **Access**
   - Website: `http://localhost/ifixfast-website`
   - Admin: `http://localhost/ifixfast-website?page=admin`

### Option 3: VPS/Cloud Server

1. **Install LAMP Stack**
   ```bash
   sudo apt update
   sudo apt install apache2 mysql-server php php-mysql php-gd php-mbstring
   ```

2. **Upload Files**
   ```bash
   cd /var/www/html
   sudo git clone [your-repo] ifixfast
   # Or upload via FTP/SFTP
   ```

3. **Set Permissions**
   ```bash
   sudo chown -R www-data:www-data /var/www/html/ifixfast
   sudo chmod -R 755 /var/www/html/ifixfast
   sudo chmod -R 777 /var/www/html/ifixfast/uploads
   ```

4. **Create Database**
   ```bash
   sudo mysql -u root -p
   CREATE DATABASE ifixfast_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'ifixfast_user'@'localhost' IDENTIFIED BY 'strong_password';
   GRANT ALL PRIVILEGES ON ifixfast_db.* TO 'ifixfast_user'@'localhost';
   FLUSH PRIVILEGES;
   EXIT;
   ```

5. **Configure Apache**
   ```bash
   sudo nano /etc/apache2/sites-available/ifixfast.conf
   ```
   Add:
   ```apache
   <VirtualHost *:80>
       ServerName yourdomain.com
       DocumentRoot /var/www/html/ifixfast
       <Directory /var/www/html/ifixfast>
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```
   Enable site:
   ```bash
   sudo a2ensite ifixfast
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   ```

## 🔐 Admin Panel

### Default Credentials
- **Email**: admin@ifixfast.com
- **Password**: admin123

⚠️ **IMPORTANT**: Change password immediately after first login!

### Admin Features
- Dashboard with statistics
- Manage Services
- Manage Training Courses
- Manage Gallery
- Manage Blog Posts
- Manage Testimonials
- View Contact Messages
- View Unlock Requests
- Import Facebook Content

## 📱 Facebook Content Import

### How to Import Content

1. **Login to Admin Panel**
   - Go to `?page=admin`
   - Login with credentials

2. **Navigate to Import Section**
   - Click "Import from Facebook" in sidebar

3. **Visit Facebook Pages**
   - IFixFast Official: https://www.facebook.com/IFixFastOfficial
   - Training Center: https://www.facebook.com/IFixFastTrainingCenter
   - Training Center BD: https://www.facebook.com/IFixFastTrainingCenterbd
   - Unlock Services: https://www.facebook.com/IFixFastUnlock

4. **Download Content**
   - Right-click and save images/videos
   - Or take screenshots
   - Copy the Facebook post URL

5. **Upload via Admin Panel**
   - Select content type (Gallery, Blog, Testimonial)
   - Fill in details
   - **IMPORTANT**: Paste Facebook post URL for attribution
   - Upload file
   - Submit

### Attribution Rules
- ✅ Always provide original Facebook post URL
- ✅ Only import publicly accessible content
- ✅ Check "Requires Permission" if unsure about copyright
- ✅ Each content item will display source attribution automatically

## 🎨 Customization

### Update Site Information
Edit `config/config.php`:
```php
define('SITE_NAME', 'Your Business Name');
define('SITE_TAGLINE', 'Your Tagline');
define('SITE_EMAIL', 'your@email.com');
define('SITE_PHONE', '+880 1XXX-XXXXXX');
define('SITE_ADDRESS', 'Your Address');
```

### Update Colors
Edit `assets/css/style.css`:
```css
:root {
    --primary: #2563eb;  /* Change primary color */
    --secondary: #10b981; /* Change secondary color */
}
```

### Add Logo
1. Upload logo to `assets/images/logo.png`
2. Edit `includes/header.php` to replace text logo with image

### Update Google Maps
Edit `pages/about.php` and `pages/contact.php`:
- Replace Google Maps embed URL with your location

## 📄 Pages Overview

1. **Home** - Hero section, featured services, gallery carousel, testimonials
2. **Services** - Detailed service information with quote form
3. **Training** - Course listings, registration form, student testimonials
4. **Unlock Request** - Device unlock request form with file upload
5. **Gallery** - Filterable image/video gallery with lightbox
6. **About** - Company information, team, location map
7. **Contact** - Contact form, business information, map
8. **Blog** - News and updates from Facebook posts

## 🔒 Security Features

- Password hashing with bcrypt
- SQL injection protection (PDO prepared statements)
- XSS prevention (input sanitization)
- CSRF protection ready
- Secure file upload validation
- Admin authentication required

## 📊 Database Structure

The database auto-creates with these tables:
- `services` - Service listings
- `courses` - Training courses
- `unlock_requests` - Unlock service requests
- `gallery` - Images and videos
- `blog_posts` - Blog content
- `testimonials` - Customer reviews
- `contact_messages` - Contact form submissions
- `settings` - Site settings
- `admin_users` - Admin accounts

## 🐛 Troubleshooting

### Database Connection Error
- Check database credentials in `config/config.php`
- Ensure MySQL service is running
- Verify database exists

### Upload Errors
- Check `uploads/` directory permissions (755 or 777)
- Verify PHP `upload_max_filesize` and `post_max_size` in php.ini
- Ensure directory is writable by web server

### Blank Page
- Enable error reporting in `config/config.php`
- Check PHP error logs
- Verify all files uploaded correctly

### Admin Login Not Working
- Clear browser cache and cookies
- Check if sessions are enabled in PHP
- Verify admin user exists in database

## 📞 Support

For issues or questions:
- Email: info@ifixfast.com
- Facebook: https://www.facebook.com/IFixFastOfficial

## 📝 License & Attribution

- This website displays content from IFixFast Facebook pages
- All content includes proper attribution to original sources
- Privacy policy included at `?page=privacy`
- Copyright disclaimer in footer

## ✅ Checklist Before Going Live

- [ ] Change admin password
- [ ] Update site information in config.php
- [ ] Add your logo
- [ ] Update Google Maps location
- [ ] Import content from Facebook
- [ ] Test all forms
- [ ] Test on mobile devices
- [ ] Set up SSL certificate (HTTPS)
- [ ] Configure email settings
- [ ] Test admin panel features
- [ ] Review privacy policy
- [ ] Add Google Analytics (optional)

## 🚀 Deployment Checklist

1. ✅ Database configured
2. ✅ Admin password changed
3. ✅ Site information updated
4. ✅ Facebook content imported
5. ✅ All forms tested
6. ✅ Mobile responsive verified
7. ✅ SSL certificate installed
8. ✅ Backup system in place

---

**Built with ❤️ for IFixFast**

Version: 1.0.0  
Last Updated: October 2024
