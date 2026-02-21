# 🔗 Unique Referral Link System

## Overview

Every referrer now gets a **unique referral link** based on their **Referrer ID**. This link is personalized and can be shared to track referrals.

---

## 🎯 How It Works

### **1. First-Time User**

```
User visits page
    ↓
Enters phone number in form
    ↓
System checks if user exists
    ↓
NO → Generates unique Referrer ID (e.g., AH3F7A9B2C)
    ↓
Creates referral link: https://architectshive.com/ref/AH3F7A9B2C
    ↓
Link displayed and stored in localStorage
```

### **2. Returning User**

```
User visits page
    ↓
System checks localStorage for Referrer ID
    ↓
YES → Displays saved referral link
    ↓
User can immediately copy and share
```

### **3. After Submitting Referral**

```
User submits referral form
    ↓
API returns Referrer ID
    ↓
Referral link updated automatically
    ↓
Link stored in localStorage for future visits
```

---

## 🔑 Referrer ID Format

**Format:** `AH` + 8 random alphanumeric characters

**Examples:**

- `AH3F7A9B2C`
- `AH8D2E5F1A`
- `AH9C4B7E3D`

**Characteristics:**

- ✅ Unique (no duplicates)
- ✅ Permanent (never changes)
- ✅ Automatic (generated on first referral)
- ✅ Memorable (short and simple)

---

## 📱 User Experience

### **Step 1: Enter Phone Number**

When a user enters their phone number in the "Your Number" field and clicks away (blur event):

1. System calls API: `/api/get_stats.php?phone=9876543210`
2. If user exists, API returns their Referrer ID
3. Referral link updates to: `https://architectshive.com/ref/AH3F7A9B2C`
4. Toast notification: "Your unique referral link is ready!"

### **Step 2: Copy and Share**

User can:

- Click "Copy" button to copy the link
- Share via WhatsApp, Facebook, Instagram, or Email
- Link is personalized to them

### **Step 3: Submit Referral**

After submitting a referral:

- Success message shows their Referrer ID
- Link is saved in localStorage
- Link persists across browser sessions

---

## 💾 Data Storage

### **Database (users table)**

```sql
user_id | referrer_id  | full_name    | phone_number | user_type
--------|--------------|--------------|--------------|----------
1       | AH3F7A9B2C   | Rajesh Kumar | 9876543210   | referrer
2       | NULL         | Priya Sharma | 9876543211   | referee
3       | AH8D2E5F1A   | Amit Patel   | 9876543212   | referrer
```

### **localStorage (Browser)**

```javascript
{
  "referrerId": "AH3F7A9B2C",
  "referrerPhone": "9876543210"
}
```

---

## 🔄 API Integration

### **1. Get Referrer ID**

**Endpoint:** `GET /api/get_stats.php?phone={phone}`

**Response:**

```json
{
  "success": true,
  "data": {
    "statistics": {
      "full_name": "Rajesh Kumar",
      "phone_number": "9876543210",
      "referrer_id": "AH3F7A9B2C",
      "total_referrals": 5,
      "successful_referrals": 2,
      "pending_referrals": 3
    }
  }
}
```

### **2. Submit Referral**

**Endpoint:** `POST /api/submit_referral.php`

**Response:**

```json
{
  "success": true,
  "message": "Referral registered successfully",
  "data": {
    "referral_id": 1,
    "referrer_id": "AH3F7A9B2C",
    "referrer_name": "Rajesh Kumar",
    "referee_name": "Priya Sharma",
    "referral_code": "REF0000120260214001"
  }
}
```

---

## 🎨 Frontend Implementation

### **JavaScript Functions**

#### **1. fetchReferrerId(phone)**

```javascript
// Fetches referrer ID from API when user enters phone number
// Stores in localStorage and updates referral link
```

#### **2. updateReferralLink(referrerId)**

```javascript
// Updates the referral link input field
// Format: https://architectshive.com/ref/{referrerId}
```

#### **3. handleRegistrySubmit(e)**

```javascript
// Submits referral form
// Stores referrer ID from response
// Updates referral link automatically
```

### **Event Listeners**

```javascript
// On page load: Check localStorage for saved referrer ID
document.addEventListener("DOMContentLoaded", () => {
  const storedReferrerId = localStorage.getItem("referrerId");
  if (storedReferrerId) {
    updateReferralLink(storedReferrerId);
  }
});

// On phone number blur: Fetch referrer ID
referrerPhoneInput.addEventListener("blur", async function () {
  const phone = this.value.trim();
  if (phone.length === 10) {
    await fetchReferrerId(phone);
  }
});
```

---

## 🔐 Security Features

### **Implemented:**

- ✅ Phone number validation (10 digits)
- ✅ Unique ID generation with collision checking
- ✅ localStorage for client-side persistence
- ✅ API validation and sanitization
- ✅ SQL injection prevention (prepared statements)

### **Future Enhancements:**

- 🔐 Link expiration (optional)
- 🔐 Click tracking and analytics
- 🔐 Referral attribution
- 🔐 Fraud detection

---

## 📊 Benefits

### **For Users:**

- ✅ **Personalized** - Unique link for each referrer
- ✅ **Easy to share** - One-click copy
- ✅ **Persistent** - Saved across sessions
- ✅ **Professional** - Clean, branded URL

### **For Business:**

- ✅ **Trackable** - Know who referred whom
- ✅ **Scalable** - Millions of unique combinations
- ✅ **Analytics-ready** - Track link performance
- ✅ **Reward-ready** - Link rewards to referrer ID

---

## 🧪 Testing

### **Test Scenario 1: New User**

1. Open: `http://localhost/refer_page_2/`
2. Enter phone: `9876543210`
3. Click outside the phone field
4. **Expected:** Link updates to `https://architectshive.com/ref/AH...`

### **Test Scenario 2: Returning User**

1. Visit page again (same browser)
2. **Expected:** Link already shows your referrer ID
3. Phone number pre-filled

### **Test Scenario 3: Submit Referral**

1. Fill out complete form
2. Submit referral
3. **Expected:** Success message shows referrer ID
4. Link updated and saved

### **Test Scenario 4: Copy Link**

1. Click "Copy" button
2. **Expected:** Toast notification "Link copied!"
3. Paste in browser to verify

---

## 📁 Files Modified

```
✅ index.html                                    - Updated referral link placeholder
✅ script.js                                     - Added link generation logic
✅ database/add_referrer_id_column.sql          - Add referrer_id to users table
✅ database/update_procedure_with_referrer_id.sql - Updated sp_create_referral
✅ database/update_get_stats_with_referrer_id.sql - Updated sp_get_referrer_stats
✅ update_database_for_referral_links.ps1       - Database update script
```

---

## 🚀 Setup Instructions

### **Step 1: Update Database**

Run the PowerShell script:

```powershell
cd C:\xampp\htdocs\refer_page_2
.\update_database_for_referral_links.ps1
```

Enter your MySQL password when prompted.

### **Step 2: Test the Feature**

1. Open: `http://localhost/refer_page_2/`
2. Enter your phone number
3. Watch your unique referral link appear!

### **Step 3: Share Your Link**

- Copy the link
- Share via social media
- Start referring!

---

## 🎯 Future Features

### **Planned Enhancements:**

- [ ] **QR Code** - Generate QR code for referral link
- [ ] **Link Analytics** - Track clicks and conversions
- [ ] **Custom URLs** - Allow users to customize their link
- [ ] **Referral Dashboard** - View all referrals by link
- [ ] **Leaderboard** - Top referrers by link clicks
- [ ] **Email Integration** - Send link via email
- [ ] **SMS Integration** - Send link via SMS

---

## ✅ Summary

**Every referrer now gets a unique referral link:**

- ✅ Format: `https://architectshive.com/ref/{REFERRER_ID}`
- ✅ Generated automatically
- ✅ Stored in database and localStorage
- ✅ Easy to copy and share
- ✅ Trackable and analytics-ready

**Example:** `https://architectshive.com/ref/AH3F7A9B2C`

---

**Status:** ✅ **ACTIVE**  
**Created:** February 14, 2026  
**Version:** 1.0

**Your unique referral link system is ready! 🎉**
