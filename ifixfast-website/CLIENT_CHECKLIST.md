# IFixFast Website - Client Checklist

## 📋 Before You Start

This checklist will help you get your website up and running smoothly.

---

## ✅ Step 1: Facebook Content Preparation

### What You Need to Do:
1. **Review Your Facebook Pages**
   - [ ] Visit https://www.facebook.com/IFixFastOfficial
   - [ ] Visit https://www.facebook.com/IFixFastTrainingCenter
   - [ ] Visit https://www.facebook.com/IFixFastTrainingCenterbd
   - [ ] Visit https://www.facebook.com/IFixFastUnlock

2. **Identify Content to Import**
   - [ ] Select 10-20 best photos of your repair work
   - [ ] Select 5-10 training session photos
   - [ ] Select 3-5 customer testimonial posts
   - [ ] Select 5-10 important announcements/posts for blog
   - [ ] Note down the Facebook post URLs for each

3. **Download Content**
   - [ ] Right-click and save images (or screenshot)
   - [ ] Download videos if any
   - [ ] Keep original quality
   - [ ] Organize in folders: repairs/, training/, testimonials/, blog/

### Important Notes:
- ✅ Only use content you own or have permission to use
- ✅ Always save the Facebook post URL for attribution
- ✅ Optimize images before upload (resize if very large)

---

## ✅ Step 2: Business Information

### Information Needed:
- [ ] **Business Name**: IFixFast (or update if different)
- [ ] **Tagline**: _______________________________
- [ ] **Phone Number**: _______________________________
- [ ] **Email Address**: _______________________________
- [ ] **Physical Address**: _______________________________
- [ ] **Business Hours**: _______________________________
- [ ] **Google Maps Location**: (Get embed code from Google Maps)

### Service Details:
For each service, provide:
1. **Mobile Repair Services**
   - [ ] Description: _______________________________
   - [ ] Price Range: _______________________________
   - [ ] Typical Duration: _______________________________

2. **Unlock Services**
   - [ ] Description: _______________________________
   - [ ] Price Range: _______________________________
   - [ ] Typical Duration: _______________________________

3. **Training Programs**
   - [ ] Course names: _______________________________
   - [ ] Duration: _______________________________
   - [ ] Fees: _______________________________
   - [ ] Next batch dates: _______________________________

---

## ✅ Step 3: Hosting & Domain

### Domain Name:
- [ ] Domain purchased: _______________________________
- [ ] Domain registrar: _______________________________
- [ ] Domain login credentials saved

### Hosting:
- [ ] Hosting purchased from: _______________________________
- [ ] Hosting type: cPanel / VPS / Other: _______________________________
- [ ] cPanel/Admin URL: _______________________________
- [ ] Username: _______________________________
- [ ] Password: (saved securely)

### Requirements Check:
- [ ] PHP 7.4 or higher
- [ ] MySQL 5.7 or higher
- [ ] At least 500MB storage
- [ ] SSL certificate available (free with most hosts)

---

## ✅ Step 4: Installation

### Follow These Steps:
1. [ ] Upload website files to hosting
2. [ ] Create MySQL database
3. [ ] Update config/config.php with database details
4. [ ] Set uploads/ folder permissions to 777
5. [ ] Visit website URL to test
6. [ ] Visit ?page=admin to access admin panel

### Default Admin Login:
- Email: admin@ifixfast.com
- Password: admin123
- [ ] **IMPORTANT**: Change password immediately after first login!

---

## ✅ Step 5: Content Import

### Using Admin Panel:
1. [ ] Login to admin panel
2. [ ] Go to "Import from Facebook" section
3. [ ] For each piece of content:
   - [ ] Select content type (Gallery/Blog/Testimonial)
   - [ ] Upload the file
   - [ ] Paste Facebook post URL
   - [ ] Fill in title and description
   - [ ] Submit

### Content to Import:
- [ ] 10-20 gallery images (repair work)
- [ ] 5-10 training photos
- [ ] 3-5 testimonials
- [ ] 5-10 blog posts
- [ ] Service images (if available)

---

## ✅ Step 6: Customization

### Update Site Information:
- [ ] Edit config/config.php with your business details
- [ ] Update phone number
- [ ] Update email address
- [ ] Update physical address
- [ ] Update business hours

### Add Your Branding:
- [ ] Upload your logo (if you have one)
- [ ] Update colors (optional)
- [ ] Add team member photos (optional)

### Update Google Maps:
- [ ] Get your location's Google Maps embed code
- [ ] Replace map embed in pages/about.php
- [ ] Replace map embed in pages/contact.php

---

## ✅ Step 7: Testing

### Test All Features:
- [ ] Homepage loads correctly
- [ ] All menu links work
- [ ] Services page displays correctly
- [ ] Training registration form works
- [ ] Unlock request form works
- [ ] Gallery displays your images
- [ ] Blog posts display
- [ ] Contact form sends messages
- [ ] Test on mobile phone
- [ ] Test on tablet
- [ ] Test on desktop

### Test Admin Panel:
- [ ] Can login to admin
- [ ] Can view dashboard
- [ ] Can see contact messages
- [ ] Can see unlock requests
- [ ] Can import new content

---

## ✅ Step 8: Security

### Important Security Steps:
- [ ] Change admin password from default
- [ ] Use strong password (12+ characters, mixed case, numbers, symbols)
- [ ] Install SSL certificate (HTTPS)
- [ ] Test HTTPS redirect works
- [ ] Keep database credentials secure
- [ ] Don't share admin login publicly

---

## ✅ Step 9: Go Live

### Final Checks:
- [ ] All content imported and displaying
- [ ] All forms tested and working
- [ ] Contact information is correct
- [ ] Facebook links work
- [ ] Mobile responsive verified
- [ ] SSL certificate active (HTTPS)
- [ ] Admin password changed
- [ ] Privacy policy reviewed

### Announce Your Website:
- [ ] Post on Facebook pages
- [ ] Update Facebook page "About" section with website URL
- [ ] Add website to Google My Business
- [ ] Share with existing customers
- [ ] Add to business cards/marketing materials

---

## ✅ Step 10: Ongoing Maintenance

### Weekly Tasks:
- [ ] Check for new contact messages
- [ ] Check for unlock requests
- [ ] Respond to inquiries

### Monthly Tasks:
- [ ] Import new Facebook content
- [ ] Update training course schedules
- [ ] Add new testimonials
- [ ] Review and update service prices if needed

### Quarterly Tasks:
- [ ] Backup website files
- [ ] Backup database
- [ ] Review analytics (if installed)
- [ ] Update content as needed

---

## 📞 Need Help?

### Common Questions:

**Q: How do I login to admin panel?**
A: Visit http://yourdomain.com?page=admin

**Q: I forgot my admin password, what do I do?**
A: Contact your hosting provider to reset it in the database, or use phpMyAdmin to update the password hash.

**Q: How do I add new services?**
A: Login to admin panel → Services section → Add new service

**Q: Can I change the website colors?**
A: Yes, edit assets/css/style.css and change the color values in :root section

**Q: How do I add my logo?**
A: Upload logo to assets/images/ and edit includes/header.php to replace text with image

**Q: The contact form isn't sending emails, why?**
A: Check with your hosting provider that PHP mail() function is enabled, or configure SMTP

**Q: How do I add more Facebook pages?**
A: Edit config/config.php and add to the FB_PAGES array

**Q: Can I remove the Facebook attribution?**
A: No, attribution is required for content sourced from Facebook. It's also good practice and legal requirement.

---

## 📚 Documentation Files

Refer to these files for detailed information:
- **README.md** - Complete documentation
- **DEPLOYMENT.md** - Deployment instructions
- **content_sources.json** - Content attribution tracking

---

## ✨ Congratulations!

Once you've completed this checklist, your IFixFast website will be fully operational and ready to serve your customers!

**Remember:**
- Keep your admin password secure
- Regularly backup your website
- Keep content fresh and updated
- Respond promptly to customer inquiries

**Good luck with your website! 🚀**

---

*For technical support, refer to README.md or contact your web developer.*
