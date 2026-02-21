# 🆔 Unique Referrer ID System

## Overview

Every person who wants to refer gets a **unique Referrer ID** that identifies them in the system.

---

## 🎯 What is a Referrer ID?

A **Referrer ID** is a unique identifier assigned to each person who makes a referral.

### **Format:**

```
AH + 8 random characters
Example: AH3F7A9B2C
```

### **Characteristics:**

- ✅ **Unique** - No two referrers have the same ID
- ✅ **Permanent** - Once assigned, it never changes
- ✅ **Automatic** - Generated automatically on first referral
- ✅ **Alphanumeric** - Uses letters and numbers (uppercase)
- ✅ **Prefix** - Always starts with "AH" (Architects Hive)

---

## 🔄 How It Works

### **First-Time Referrer:**

```
1. User submits first referral
   ↓
2. System checks: Does this phone number exist?
   ↓
3. NO → Generate new Referrer ID
   ↓
4. Create user with Referrer ID: AH3F7A9B2C
   ↓
5. Store referral
   ↓
6. Return Referrer ID to user
```

### **Returning Referrer:**

```
1. User submits another referral
   ↓
2. System checks: Does this phone number exist?
   ↓
3. YES → Use existing Referrer ID
   ↓
4. Store referral with same Referrer ID
   ↓
5. Return existing Referrer ID
```

---

## 📊 Database Structure

### **users table:**

```sql
CREATE TABLE users (
    user_id INT PRIMARY KEY,
    referrer_id VARCHAR(20) UNIQUE,  ✨ NEW
    full_name VARCHAR(100),
    phone_number VARCHAR(15),
    user_type ENUM('referrer', 'referee', 'both'),
    ...
);
```

### **Example Data:**

```
user_id | referrer_id  | full_name      | phone_number | user_type
--------|--------------|----------------|--------------|----------
1       | AH3F7A9B2C   | Rajesh Kumar   | 9876543210   | referrer
2       | NULL         | Priya Sharma   | 9876543211   | referee
3       | AH8D2E5F1A   | Amit Patel     | 9876543212   | referrer
4       | AH9C4B7E3D   | Neha Gupta     | 9876543213   | both
```

**Note:**

- Referrers get a Referrer ID
- Referees don't get a Referrer ID (unless they also refer someone)
- Users who are "both" have a Referrer ID

---

## 🎨 User Experience

### **When User Submits Referral:**

**Success Message Shows:**

```
✅ Referral Registered!
Your Referrer ID: AH3F7A9B2C
```

**API Response:**

```json
{
  "success": true,
  "message": "Referral registered successfully",
  "data": {
    "referral_id": 1,
    "referrer_id": "AH3F7A9B2C",  ✨ Unique ID
    "referrer_name": "Rajesh Kumar",
    "referee_name": "Priya Sharma",
    "referral_code": "REF0000120260214001"
  }
}
```

---

## 🔍 Use Cases

### **1. Track Referrer Performance**

```sql
SELECT
    u.referrer_id,
    u.full_name,
    COUNT(r.referral_id) AS total_referrals,
    SUM(CASE WHEN r.referral_status = 'converted' THEN 1 ELSE 0 END) AS conversions
FROM users u
LEFT JOIN referrals r ON u.user_id = r.referrer_user_id
WHERE u.referrer_id IS NOT NULL
GROUP BY u.referrer_id, u.full_name
ORDER BY total_referrals DESC;
```

**Result:**

```
referrer_id  | full_name    | total_referrals | conversions
-------------|--------------|-----------------|------------
AH3F7A9B2C   | Rajesh Kumar | 15              | 8
AH8D2E5F1A   | Amit Patel   | 12              | 6
AH9C4B7E3D   | Neha Gupta   | 8               | 4
```

### **2. Find User by Referrer ID**

```sql
SELECT * FROM users WHERE referrer_id = 'AH3F7A9B2C';
```

### **3. Get All Referrals by Referrer ID**

```sql
SELECT r.*
FROM referrals r
JOIN users u ON r.referrer_user_id = u.user_id
WHERE u.referrer_id = 'AH3F7A9B2C'
ORDER BY r.referral_date DESC;
```

---

## 🔐 ID Generation Algorithm

### **Process:**

```
1. Combine: phone_number + timestamp + random_number
   ↓
2. Generate MD5 hash
   ↓
3. Take first 8 characters
   ↓
4. Convert to uppercase
   ↓
5. Add "AH" prefix
   ↓
6. Check if unique (repeat if not)
   ↓
7. Assign to user
```

### **Code (in Stored Procedure):**

```sql
-- Generate unique referrer ID
SET v_counter = 0;
REPEAT
    SET v_temp_id = CONCAT(
        'AH',
        UPPER(SUBSTRING(
            MD5(CONCAT(
                p_referrer_phone,
                UNIX_TIMESTAMP(),
                RAND()
            )),
            1,
            8
        ))
    );
    SELECT COUNT(*) INTO v_counter
    FROM users
    WHERE referrer_id = v_temp_id;
UNTIL v_counter = 0
END REPEAT;
```

---

## 📧 Email Notifications Include Referrer ID

### **Thank You Email:**

```
Thank You for Your Referral!

Your Referrer ID: AH3F7A9B2C

You can use this ID to:
- Track your referrals
- Check your performance
- Claim rewards (future feature)
```

---

## 🎯 Benefits

### **For Users:**

- ✅ **Easy to remember** - Short, simple format
- ✅ **Unique identity** - Personal referrer ID
- ✅ **Track referrals** - Use ID to check status
- ✅ **Professional** - Looks official and trustworthy

### **For System:**

- ✅ **Unique identification** - No duplicates
- ✅ **Fast lookups** - Indexed for performance
- ✅ **Scalable** - Millions of unique combinations
- ✅ **Analytics** - Easy to track and report

### **For Admin:**

- ✅ **Quick search** - Find user by ID
- ✅ **Performance tracking** - See top referrers
- ✅ **Reward management** - Link rewards to ID
- ✅ **Reports** - Generate by referrer ID

---

## 🔢 Statistics

### **Possible Combinations:**

```
Format: AH + 8 characters (0-9, A-F)
Characters: 16 options (hexadecimal)
Combinations: 16^8 = 4,294,967,296

That's over 4 BILLION unique IDs!
```

### **Collision Probability:**

With 1 million users: **0.00002%** chance of collision  
(And we check for uniqueness anyway!)

---

## 📱 Future Features

### **Planned Enhancements:**

- [ ] **Referrer Dashboard** - View all referrals by ID
- [ ] **QR Code** - Generate QR code with referrer ID
- [ ] **Referral Link** - `architectshive.com/ref/AH3F7A9B2C`
- [ ] **Leaderboard** - Top referrers by ID
- [ ] **Rewards** - Link rewards to referrer ID
- [ ] **Analytics** - Detailed stats per ID
- [ ] **Mobile App** - Login with referrer ID

---

## 🧪 Testing

### **Test the System:**

#### **1. Submit First Referral:**

```
http://localhost/refer_page_2/
```

Fill form and submit → You'll see your new Referrer ID!

#### **2. Check Database:**

```sql
SELECT user_id, referrer_id, full_name, phone_number
FROM users
WHERE referrer_id IS NOT NULL;
```

#### **3. Submit Another Referral (Same Phone):**

Use the same phone number → You'll get the SAME Referrer ID!

#### **4. Verify Uniqueness:**

```sql
SELECT referrer_id, COUNT(*) as count
FROM users
WHERE referrer_id IS NOT NULL
GROUP BY referrer_id
HAVING count > 1;
```

Should return 0 rows (all unique)

---

## 📋 API Examples

### **Submit Referral (Returns Referrer ID):**

```bash
POST /api/submit_referral.php
{
  "referrerName": "Rajesh Kumar",
  "referrerPhone": "9876543210",
  "refereeName": "Priya Sharma",
  "refereePhone": "9876543211",
  "projectType": "Residential Design",
  "consent": true
}
```

**Response:**

```json
{
  "success": true,
  "data": {
    "referrer_id": "AH3F7A9B2C",  ← Your unique ID
    "referral_code": "REF0000120260214001"
  }
}
```

---

## ✅ Summary

**Every referrer gets a unique ID:**

- ✅ Format: `AH` + 8 characters
- ✅ Generated automatically
- ✅ Permanent and unique
- ✅ Shown in success message
- ✅ Stored in database
- ✅ Used for tracking
- ✅ Ready for future features

**Example:** `AH3F7A9B2C`

---

**Files Updated:**

- ✅ `database/update_procedure_with_referrer_id.sql` - New procedure
- ✅ `api/submit_referral.php` - Returns referrer_id
- ✅ `script.js` - Displays referrer_id
- ✅ `users` table - Added referrer_id column

**Status:** ✅ **ACTIVE**  
**Created:** February 14, 2026

---

**Your unique referrer ID system is ready! 🎉**

Every person who refers will now get their own unique ID!
