# 📊 Referral Data Storage - Complete Details

## ✅ What's Stored in the `referrals` Table

Your database now stores **COMPLETE INFORMATION** about both parties in every referral:

---

## 👤 **REFERRER (Who is Referring)**

The person making the referral:

```
✅ referrer_user_id    - Link to users table
✅ referrer_name       - Full name (e.g., "John Doe")
✅ referrer_phone      - Phone number (e.g., "9876543210")
```

---

## 👥 **REFEREE (To Whom He is Referring)**

The person being referred:

```
✅ referee_user_id     - Link to users table
✅ referee_name        - Full name (e.g., "Jane Smith")
✅ referee_phone       - Phone number (e.g., "9876543211")
```

---

## 📋 **Complete Referral Record**

Every referral stores:

```sql
referrals table:
┌─────────────────────────────────────────────────┐
│ REFERRAL INFORMATION                            │
├─────────────────────────────────────────────────┤
│ referral_id          - Unique ID                │
│ referral_code        - Unique code (REF...)     │
│ referral_status      - pending/contacted/etc    │
│ referral_date        - When submitted           │
│ conversion_date      - When converted           │
├─────────────────────────────────────────────────┤
│ WHO IS REFERRING (REFERRER)                     │
├─────────────────────────────────────────────────┤
│ ✅ referrer_user_id   - User ID                 │
│ ✅ referrer_name      - Full Name               │
│ ✅ referrer_phone     - Phone Number            │
├─────────────────────────────────────────────────┤
│ TO WHOM REFERRING (REFEREE)                     │
├─────────────────────────────────────────────────┤
│ ✅ referee_user_id    - User ID                 │
│ ✅ referee_name       - Full Name               │
│ ✅ referee_phone      - Phone Number            │
├─────────────────────────────────────────────────┤
│ PROJECT DETAILS                                 │
├─────────────────────────────────────────────────┤
│ project_type_id      - Type of project          │
├─────────────────────────────────────────────────┤
│ ADDITIONAL INFO                                 │
├─────────────────────────────────────────────────┤
│ consent_given        - Privacy consent          │
│ ip_address           - Submitter IP             │
│ user_agent           - Browser info             │
│ notes                - Additional notes         │
└─────────────────────────────────────────────────┘
```

---

## 📝 **Example Referral Record**

Here's what a complete referral looks like:

```sql
SELECT * FROM referrals WHERE referral_id = 1;
```

**Result:**

```
referral_id:      1
referral_code:    REF0000120260214001

WHO IS REFERRING:
├─ referrer_user_id:   1
├─ referrer_name:      "Rajesh Kumar"
└─ referrer_phone:     "9876543210"

TO WHOM REFERRING:
├─ referee_user_id:    2
├─ referee_name:       "Priya Sharma"
└─ referee_phone:      "9876543211"

PROJECT:
└─ project_type:       "Residential Design"

STATUS:
├─ referral_status:    "pending"
├─ referral_date:      "2026-02-14 16:24:00"
└─ conversion_date:    NULL

ADDITIONAL:
├─ consent_given:      TRUE
├─ ip_address:         "192.168.1.100"
└─ user_agent:         "Mozilla/5.0..."
```

---

## 🔍 **Query Examples**

### **Get All Referrer Information:**

```sql
SELECT
    referral_id,
    referrer_name,
    referrer_phone,
    referral_date
FROM referrals
ORDER BY referral_date DESC;
```

### **Get All Referee Information:**

```sql
SELECT
    referral_id,
    referee_name,
    referee_phone,
    referral_status
FROM referrals
ORDER BY referral_date DESC;
```

### **Get Complete Referral Details:**

```sql
SELECT
    -- Referral Info
    referral_id,
    referral_code,
    referral_status,

    -- Who is Referring
    referrer_name AS 'Referrer Name',
    referrer_phone AS 'Referrer Phone',

    -- To Whom Referring
    referee_name AS 'Referee Name',
    referee_phone AS 'Referee Phone',

    -- Project
    pt.project_name AS 'Project Type',

    -- Dates
    referral_date,
    conversion_date
FROM referrals r
LEFT JOIN project_types pt ON r.project_type_id = pt.project_type_id
ORDER BY referral_date DESC;
```

---

## 📊 **Dashboard Display**

The admin dashboard shows both:

| ID  | Code   | **Referrer**                   | **Referee**                    | Project     | Status    | Date   |
| --- | ------ | ------------------------------ | ------------------------------ | ----------- | --------- | ------ |
| 1   | REF001 | **Rajesh Kumar**<br>9876543210 | **Priya Sharma**<br>9876543211 | Residential | Pending   | Feb 14 |
| 2   | REF002 | **Amit Patel**<br>9876543212   | **Neha Gupta**<br>9876543213   | Commercial  | Contacted | Feb 14 |

---

## 🎯 **What Gets Stored When Form is Submitted**

When someone submits the referral form:

```javascript
Form Data Submitted:
{
  "referrerName": "Rajesh Kumar",      // WHO IS REFERRING
  "referrerPhone": "9876543210",       // REFERRER PHONE
  "refereeName": "Priya Sharma",       // TO WHOM REFERRING
  "refereePhone": "9876543211",        // REFEREE PHONE
  "projectType": "Residential Design",
  "consent": true
}
```

**Stored in Database:**

```sql
INSERT INTO referrals (
    referrer_name,    -- "Rajesh Kumar" ✅
    referrer_phone,   -- "9876543210" ✅
    referee_name,     -- "Priya Sharma" ✅
    referee_phone,    -- "9876543211" ✅
    project_type_id,
    referral_code,
    consent_given,
    ...
)
```

---

## ✅ **Verification**

### **Check Current Data:**

Run this query to see all stored data:

```sql
SELECT
    referral_id,
    CONCAT('Referrer: ', referrer_name, ' (', referrer_phone, ')') AS who_is_referring,
    CONCAT('Referee: ', referee_name, ' (', referee_phone, ')') AS to_whom_referring,
    referral_status,
    referral_date
FROM referrals
ORDER BY referral_id DESC;
```

---

## 📧 **Email Notifications Include Both**

When emails are sent, they include:

**Admin Notification:**

```
New Referral Received!

REFERRER (Who is Referring):
Name: Rajesh Kumar
Phone: +91 9876543210

REFEREE (To Whom Referring):
Name: Priya Sharma
Phone: +91 9876543211
Project: Residential Design
```

---

## 🎉 **Summary**

Your database stores **COMPLETE DETAILS** of:

✅ **WHO IS REFERRING:**

- Name
- Phone
- User ID

✅ **TO WHOM REFERRING:**

- Name
- Phone
- User ID

✅ **REFERRAL DETAILS:**

- Unique code
- Project type
- Status
- Dates
- Consent
- IP & Browser info

**Everything is stored and accessible!** 🚀

---

**Test it now:**

1. Submit a referral at `http://localhost/refer_page_2/`
2. View in dashboard at `http://localhost/refer_page_2/admin/dashboard.html`
3. See both referrer and referee details displayed!
