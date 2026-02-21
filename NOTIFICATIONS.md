# 🔔 Notification System Documentation

## Overview

A complete notification system for the Architects Hive Referral Program with:

- ✅ **Email Notifications** - Automated emails for referrals
- ✅ **Browser Notifications** - Real-time desktop notifications
- ✅ **Toast Notifications** - In-app notification popups
- ✅ **Polling System** - Checks for new referrals every 30 seconds

---

## 📧 Email Notifications

### Features

1. **Admin Notification** - Sent when a new referral is submitted
2. **Thank You Email** - Sent to the referrer
3. **Welcome Email** - Sent to the referee

### Configuration

Edit `config/email.php` to configure email settings:

```php
// Update these values
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-app-password');
define('ADMIN_EMAIL', 'admin@architectshive.com');
```

### Email Templates

#### 1. Admin Notification Email

- **Subject:** "New Referral Received - {Referee Name}"
- **Contains:**
  - Referrer details (name, phone)
  - Referee details (name, phone, project type)
  - Referral code and date
  - Next steps for follow-up

#### 2. Thank You Email (Referrer)

- **Subject:** "Thank You for Your Referral!"
- **Contains:**
  - Acknowledgment of referral
  - Referral code
  - What happens next
  - Timeline expectations

#### 3. Welcome Email (Referee)

- **Subject:** "Welcome to Architects Hive!"
- **Contains:**
  - Welcome message
  - Who referred them
  - Free consultation details
  - Call-to-action button

### Testing Email Notifications

By default, emails are in **DEBUG MODE** and will be logged instead of sent:

```php
// In config/email.php
define('EMAIL_DEBUG', true); // Set to false for production
```

**Check logs:**

- Apache error log: `C:\xampp\apache\logs\error.log`
- Look for lines starting with `=== EMAIL DEBUG ===`

### Production Setup

For production, you have two options:

#### Option 1: PHP mail() Function

```php
// Set EMAIL_DEBUG to false
define('EMAIL_DEBUG', false);

// Ensure your server has mail() configured
```

#### Option 2: PHPMailer (Recommended)

```bash
composer require phpmailer/phpmailer
```

Update `config/email.php` to use PHPMailer for better deliverability.

---

## 🌐 Browser Notifications

### Features

- **Desktop Notifications** - Native OS notifications
- **Permission Request** - Automatic permission prompt
- **Auto-close** - Notifications close after 5 seconds
- **Click Actions** - Click to focus dashboard
- **Sound & Vibration** - Optional alerts

### How It Works

1. **On Dashboard Load:**
   - Checks if browser supports notifications
   - Requests permission if not granted
   - Shows welcome notification

2. **On New Referral:**
   - Shows desktop notification
   - Displays referrer and referee names
   - Shows project type
   - Stays visible until clicked

### Browser Support

| Browser | Support |
| ------- | ------- |
| Chrome  | ✅ Yes  |
| Firefox | ✅ Yes  |
| Edge    | ✅ Yes  |
| Safari  | ✅ Yes  |
| Opera   | ✅ Yes  |

### Usage

```javascript
// Initialize
const notif = new BrowserNotification();

// Show custom notification
notif.show("Title", {
  body: "Message body",
  icon: "/path/to/icon.png",
  onClick: () => console.log("Clicked!"),
});

// Show new referral notification
notif.showNewReferral({
  referral_id: 1,
  referee_name: "John Doe",
  referrer_name: "Jane Smith",
  project_name: "Residential Design",
});
```

---

## 🍞 Toast Notifications

### Features

- **In-App Popups** - Slide-in notifications
- **4 Types** - Success, Error, Warning, Info
- **Auto-dismiss** - Closes after 5 seconds
- **Manual Close** - Click × to dismiss
- **Stacking** - Multiple toasts stack vertically

### Types

#### Success (Green)

```javascript
toast.success("Referral submitted successfully!");
```

#### Error (Red)

```javascript
toast.error("Failed to load data");
```

#### Warning (Orange)

```javascript
toast.warning("Browser notifications not supported");
```

#### Info (Blue)

```javascript
toast.info("Notification system initialized");
```

### Customization

```javascript
// Custom duration (in milliseconds)
toast.success("Message", 10000); // 10 seconds

// Default is 5000ms (5 seconds)
```

---

## 🔄 Polling System

### How It Works

1. **Initial Check** - Gets current timestamp on page load
2. **Periodic Polling** - Checks every 30 seconds
3. **New Referral Detection** - Compares timestamps
4. **Notification Trigger** - Shows notifications for new referrals
5. **Auto-refresh** - Reloads dashboard data

### API Endpoint

**URL:** `GET /api/check_new_referrals.php`

**Parameters:**

- `last_check` (optional) - ISO timestamp of last check

**Response:**

```json
{
  "success": true,
  "data": {
    "has_new": true,
    "count": 2,
    "referrals": [...],
    "timestamp": "2026-02-14 16:09:20"
  }
}
```

### Polling Interval

Default: **30 seconds**

To change:

```javascript
// In admin/dashboard.html
setInterval(checkForNewReferrals, 60000); // 60 seconds
```

---

## 📁 File Structure

```
refer_page_2/
├── config/
│   └── email.php              # Email configuration & templates
│
├── js/
│   └── notifications.js       # Browser & toast notifications
│
├── api/
│   ├── submit_referral.php    # Sends emails on submission
│   └── check_new_referrals.php # Polling endpoint
│
└── admin/
    └── dashboard.html         # Includes notification system
```

---

## 🚀 Quick Start

### 1. Configure Email

```php
// Edit config/email.php
define('ADMIN_EMAIL', 'your-admin@email.com');
define('EMAIL_DEBUG', true); // false for production
```

### 2. Test Notifications

1. Open admin dashboard: `http://localhost/refer_page_2/admin/dashboard.html`
2. Allow browser notifications when prompted
3. Submit a test referral from main page
4. Watch for:
   - Toast notification in dashboard
   - Desktop notification (if allowed)
   - Email logs in Apache error.log

### 3. Verify

**Check Email Logs:**

```bash
# View Apache error log
Get-Content C:\xampp\apache\logs\error.log -Tail 50
```

**Check Browser Console:**

```javascript
// Open DevTools (F12) and look for:
// "Notification system initialized"
// "Notification permission granted"
```

---

## 🎯 Notification Flow

### When Referral is Submitted:

```
1. User submits form
   ↓
2. API creates referral in database
   ↓
3. Email notifications sent:
   - Admin notification ✉️
   - Thank you to referrer ✉️
   - Welcome to referee ✉️
   ↓
4. Success response returned
   ↓
5. Dashboard polls for new referrals (every 30s)
   ↓
6. New referral detected
   ↓
7. Notifications shown:
   - Toast notification 🍞
   - Browser notification 🔔
   ↓
8. Dashboard auto-refreshes
```

---

## 🔧 Customization

### Change Email Templates

Edit the template methods in `config/email.php`:

```php
private static function getReferralEmailTemplate($data) {
    return <<<HTML
    <!-- Your custom HTML here -->
HTML;
}
```

### Change Toast Styles

Edit `js/notifications.js`:

```javascript
const colors = {
  success: "#43e97b", // Change colors
  error: "#f5576c",
  warning: "#f093fb",
  info: "#4facfe",
};
```

### Change Notification Sound

```javascript
// In js/notifications.js
const defaultOptions = {
  vibrate: [200, 100, 200], // Vibration pattern
  // Add sound:
  sound: "/path/to/sound.mp3",
};
```

---

## 🐛 Troubleshooting

### Email Not Sending

**Issue:** Emails not being sent

**Solutions:**

1. Check `EMAIL_DEBUG` is set to `false`
2. Verify SMTP credentials in `config/email.php`
3. Check Apache error logs for email errors
4. Test with a simple PHP mail() test script

### Browser Notifications Not Working

**Issue:** Desktop notifications not appearing

**Solutions:**

1. Check browser supports notifications
2. Verify permission is granted (check browser settings)
3. Check browser console for errors
4. Try in incognito mode to reset permissions

### Toast Notifications Not Showing

**Issue:** In-app toasts not appearing

**Solutions:**

1. Check `notifications.js` is loaded
2. Verify no JavaScript errors in console
3. Check `toast` object exists: `console.log(toast)`
4. Ensure CSS animations are supported

### Polling Not Working

**Issue:** Dashboard not detecting new referrals

**Solutions:**

1. Check API endpoint is accessible
2. Verify polling interval is running
3. Check browser console for API errors
4. Test API manually: `/api/check_new_referrals.php`

---

## 📊 Monitoring

### Check Notification Status

```javascript
// In browser console on dashboard
console.log("Browser Notifications:", Notification.permission);
console.log("Last Check:", lastCheckTimestamp);
console.log("Toast System:", toast);
```

### View Email Logs

```powershell
# PowerShell
Get-Content C:\xampp\apache\logs\error.log | Select-String "EMAIL DEBUG"
```

---

## 🔒 Security Considerations

### Email Security

- ✅ Use environment variables for SMTP credentials
- ✅ Enable TLS/SSL for email sending
- ✅ Validate email addresses before sending
- ✅ Rate limit email sending

### API Security

- ✅ Add authentication for admin endpoints
- ✅ Implement rate limiting on polling
- ✅ Validate timestamps to prevent manipulation
- ✅ Use HTTPS in production

---

## 📈 Future Enhancements

- [ ] SMS notifications via Twilio
- [ ] WhatsApp notifications
- [ ] Slack integration
- [ ] Push notifications for mobile
- [ ] Email templates editor
- [ ] Notification preferences per user
- [ ] Notification history/logs
- [ ] Real-time WebSocket notifications

---

## 📝 API Reference

### Send Email Notification

```php
require_once 'config/email.php';

EmailNotification::sendReferralNotification([
    'referrer_name' => 'John Doe',
    'referee_name' => 'Jane Smith',
    'project_type' => 'Residential Design',
    // ... other fields
]);
```

### Show Browser Notification

```javascript
const notif = new BrowserNotification();
notif.show("Title", {
  body: "Message",
  icon: "/icon.png",
});
```

### Show Toast

```javascript
toast.success("Success message");
toast.error("Error message");
toast.warning("Warning message");
toast.info("Info message");
```

---

## ✅ Checklist

- [x] Email notification system created
- [x] Browser notification system created
- [x] Toast notification system created
- [x] Polling system implemented
- [x] Admin dashboard integrated
- [x] API endpoint for checking new referrals
- [x] Email templates designed
- [x] Documentation completed
- [ ] **Test all notifications** ← DO THIS NOW!

---

**Created:** February 14, 2026  
**Version:** 1.0  
**Status:** ✅ READY TO USE

---

**Test it now:**

1. Open admin dashboard
2. Allow browser notifications
3. Submit a test referral
4. Watch the magic happen! ✨
