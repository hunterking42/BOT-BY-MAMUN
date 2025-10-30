# IFixFast Website - Quick Start Guide

## 🚀 Get Started in 5 Minutes!

This guide will help you get the IFixFast website up and running quickly.

---

## 📦 What You Have

You have received a complete, production-ready website with:
- ✅ 8 fully functional pages
- ✅ Admin panel for content management
- ✅ Facebook content import system
- ✅ Responsive mobile-first design
- ✅ Complete documentation

**Archive File**: `ifixfast-website.tar.gz` (37KB compressed)

---

## ⚡ Quick Installation (cPanel)

### Step 1: Extract Files (1 minute)
```bash
# On your computer
tar -xzf ifixfast-website.tar.gz
# Or use WinRAR/7-Zip on Windows
```

### Step 2: Upload to Hosting (2 minutes)
1. Login to cPanel
2. Open File Manager
3. Go to `public_html`
4. Upload all files from `ifixfast-website` folder
5. Or upload ZIP and extract in cPanel

### Step 3: Create Database (1 minute)
1. cPanel → MySQL Databases
2. Create database: `yourusername_ifixfast`
3. Create user with strong password
4. Add user to database with ALL PRIVILEGES

### Step 4: Configure (1 minute)
1. Edit `config/config.php`
2. Update these lines:
```php
define('DB_NAME', 'yourusername_ifixfast');
define('DB_USER', 'yourusername_dbuser');
define('DB_PASS', 'your_password');
```
3. Save file

### Step 5: Done! ✅
Visit your website: `http://yourdomain.com`

---

## 🔐 Admin Access

**URL**: `http://yourdomain.com?page=admin`

**Default Login**:
- Email: `admin@ifixfast.com`
- Password: `admin123`

⚠️ **IMPORTANT**: Change password immediately after first login!

---

## 📱 Import Facebook Content

### Quick Import Process:
1. Login to admin panel
2. Click "Import from Facebook"
3. Visit your Facebook page
4. Download image/video
5. Copy Facebook post URL
6. Upload in admin panel
7. Paste Facebook URL
8. Submit

**Facebook Pages**:
- https://www.facebook.com/IFixFastOfficial
- https://www.facebook.com/IFixFastTrainingCenter
- https://www.facebook.com/IFixFastTrainingCenterbd
- https://www.facebook.com/IFixFastUnlock

---

## 📋 Essential Customization

### Update Your Information:
Edit `config/config.php`:
```php
define('SITE_NAME', 'IFixFast');
define('SITE_EMAIL', 'your@email.com');
define('SITE_PHONE', '+880 1XXX-XXXXXX');
define('SITE_ADDRESS', 'Your Address');
```

---

## 📚 Documentation Files

| File | Purpose |
|------|---------|
| **README.md** | Complete documentation |
| **DEPLOYMENT.md** | Detailed deployment guide |
| **CLIENT_CHECKLIST.md** | Step-by-step client guide |
| **PROJECT_SUMMARY.md** | Project overview |
| **content_sources.json** | Content attribution tracking |

---

## ✅ Quick Checklist

- [ ] Files uploaded to hosting
- [ ] Database created and configured
- [ ] Website loads at your domain
- [ ] Admin panel accessible
- [ ] Admin password changed
- [ ] Site information updated
- [ ] Facebook content imported
- [ ] Contact form tested
- [ ] Mobile responsive verified
- [ ] SSL certificate installed

---

## 🆘 Need Help?

### Common Issues:

**Database Connection Error?**
→ Check credentials in `config/config.php`

**Blank Page?**
→ Check PHP version (need 7.4+)

**Upload Errors?**
→ Set `uploads/` folder to 777 permissions

**Can't Login to Admin?**
→ Clear browser cache, try incognito mode

### Full Documentation:
- Read **README.md** for complete guide
- Check **DEPLOYMENT.md** for detailed steps
- Follow **CLIENT_CHECKLIST.md** for setup

---

## 🎯 Next Steps

1. **Customize** - Update your business information
2. **Import** - Add content from Facebook
3. **Test** - Try all forms and features
4. **Secure** - Install SSL certificate
5. **Launch** - Announce on social media!

---

## 📞 Support

For detailed help, refer to:
- README.md (main documentation)
- DEPLOYMENT.md (deployment guide)
- CLIENT_CHECKLIST.md (client guide)

---

**Your website is ready to go! 🎉**

Follow the steps above and you'll be live in minutes!

---

*IFixFast Website v1.0 - Built with PHP*
