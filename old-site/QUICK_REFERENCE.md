# MCC Alumni Portal - Quick Reference Guide

## 🎯 Quick Links

| Feature | URL | Description |
|---------|-----|-------------|
| **Email Verification** | `/verify_email.php` | Start email verification |
| **Verify Code** | `/verify_code.php` | Enter verification code |
| **Forgot Password** | `/forgot_password.php` | Request password reset |
| **Reset Password** | `/reset_password.php?token=[TOKEN]` | Set new password |
| **Update Profile** | `/alumni_profile.php` | Update employment & info |
| **Alumni Search** | `/alumni_search.php` | Search registered alumni |
| **Analytics** | `/alumni_analytics.php` | View analytics dashboard |
| **Management** | `/alumni_management.php` | Admin management panel |

---

## 🚀 Quick Start

### For Alumni

#### 1. Verify Email
```
1. Go to /verify_email.php
2. Enter your registered email
3. Click "Send Verification Code"
4. Check your email for 6-digit code
5. Go to /verify_code.php
6. Enter the code
7. Done! Email verified ✅
```

#### 2. Update Profile
```
1. Log in to your account
2. Go to /alumni_profile.php
3. Fill in employment details:
   - Employment Status
   - Current Company
   - Job Title
   - Work Email
4. Click "Save Changes"
5. Done! Profile updated ✅
```

#### 3. Reset Password
```
1. Go to /forgot_password.php
2. Enter your email
3. Check email for reset link
4. Click link in email
5. Enter new password
6. Confirm password
7. Click "Reset Password"
8. Done! Password reset ✅
```

#### 4. Search Alumni
```
1. Go to /alumni_search.php
2. Type name, email, or company
3. Choose search field (optional)
4. Click "Search"
5. View results in table
6. Export as CSV if needed
```

---

## 📊 Employment Fields

When updating your profile, provide:

| Field | Example | Notes |
|-------|---------|-------|
| Employment Status | Employed | Choose from dropdown |
| Current Company | Tech Corp | Your workplace |
| Job Title | Software Engineer | Your position |
| Work Email | user@company.com | Your work email |
| Phone | +1-234-567-8900 | Optional |
| Address | 123 Main St | Optional |
| City | Miami | Optional |
| State | Florida | Optional |
| Zip Code | 33101 | Optional |

---

## 🔐 Security Tips

✅ **DO:**
- Use strong passwords (mix of letters, numbers, symbols)
- Verify your email promptly (1-hour limit)
- Keep your work email updated
- Use personal device for sensitive operations
- Log out on public computers

❌ **DON'T:**
- Share your password
- Share verification codes
- Share reset links
- Use same password as other services
- Keep reset emails indefinitely

---

## 📱 Mobile Access

All pages are mobile-friendly:
- Responsive layout
- Touch-friendly buttons
- Mobile-optimized forms
- Easy navigation

---

## 🆘 Troubleshooting

### Issue: Didn't receive verification code
**Solution:**
- Check spam/junk folder
- Wait a few minutes (email can be slow)
- Use a different email provider
- Request a new code

### Issue: Forgot my verification code
**Solution:**
- Check your email again
- Request a new code from `/verify_email.php`
- Codes expire after 1 hour

### Issue: Reset link not working
**Solution:**
- Make sure link was not cut off in email
- Link expires after 1 hour
- Copy full URL from email
- Request new reset link

### Issue: Can't log in after password reset
**Solution:**
- Wait a minute for system to update
- Clear browser cache
- Try again with new password
- Use "Forgot Password" again if needed

### Issue: Work email not saving
**Solution:**
- Make sure email format is correct (user@company.com)
- Try removing special characters
- Check for typos
- Use shorter email if very long

---

## 📞 Contact Fields

When needed, you can reach:
- **Phone:** +1-234-567-8900 (optional)
- **Email:** alumni@mccollege.edu
- **Work Email:** your.work@company.com (for alumni connections)

---

## 📈 What Happens After Profile Update

Your employment information is used for:
1. **Alumni Analytics** - See employment statistics
2. **Alumni Directory** - Help others find you
3. **Job Opportunities** - Get relevant job postings
4. **Networking** - Connect with same industry alumni
5. **Events** - Get invitations to relevant events

---

## 🎁 Features Available After Verification

✅ Access alumni directory  
✅ Search other alumni  
✅ View analytics  
✅ Update profile  
✅ Export alumni list  
✅ Receive job opportunities  
✅ RSVP for events  
✅ Connect with alumni  

---

## 📊 Export Options

### From Alumni Search (`/alumni_search.php`)
- **CSV Export** - Open in Excel
- **PDF Export** - Print or share
- **Print** - Direct browser printing

### From Analytics (`/alumni_analytics.php`)
- **Summary Stats** - Overall numbers
- **Detailed List** - All alumni records
- **Charts** - Visual representations

---

## 🔍 Search Tips

**For best results:**
1. Use 3+ characters for searches
2. Spell names correctly (close matches shown)
3. Try different fields (Name vs Email)
4. Clear filters to reset

**Example searches:**
- "John Smith" (full name)
- "john@email.com" (email)
- "Tech Corp" (company)
- "Software Engineer" (job title)
- "2020" (graduation year)

---

## ⏱️ Important Timeouts

- **Verification Code:** 1 hour
- **Password Reset Link:** 1 hour
- **Session:** Based on server (usually 30 mins)
- **Code Delivery:** Usually 1-5 minutes

---

## 💾 Data Storage

All your data is securely stored:
- **Personal Info:** Encrypted
- **Email:** Verified and secure
- **Employment Data:** Searchable (with permission)
- **Password:** Bcrypt hashed
- **Backups:** Daily automatic

---

## 🌐 Browser Support

Works best on:
- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+
- Mobile browsers (iOS Safari, Chrome Mobile)

---

## 📋 Checklist Before First Use

- [ ] Read this guide
- [ ] Verify your email
- [ ] Update your profile
- [ ] Add employment details
- [ ] Check analytics
- [ ] Search for alumni
- [ ] Join networking events

---

## 🎓 Alumni Success Stories

By keeping your profile updated:
- Land job opportunities through connections
- Network with successful alumni
- Share your achievements
- Help current students
- Build professional relationships

---

**For more information, see:**
- `EMAIL_VERIFICATION_README.md` - Email system details
- `ALUMNI_ANALYTICS_README.md` - Analytics information
- `PROJECT_SUMMARY.md` - Full system overview

---

**Version:** 1.0  
**Last Updated:** 2026-06-08  
**Support:** Contact alumni@mccollege.edu
