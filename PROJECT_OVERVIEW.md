# Architects Hive Referral Program - Complete Project Overview

## 📋 Project Summary

A complete referral management system for Architects Hive with:

- ✅ MySQL database with 6 tables
- ✅ RESTful API endpoints (PHP)
- ✅ Frontend form integration (JavaScript)
- ✅ Admin dashboard for managing referrals
- ✅ Automated setup scripts

---

## 📁 Project Structure

```
refer_page_2/
├── index.html              # Main referral page
├── roadmap.html            # Project roadmap page
├── style.css               # Styles
├── script.js               # Frontend JavaScript (UPDATED)
├── im.avif                 # Hero image
│
├── config/
│   └── database.php        # Database configuration & connection class
│
├── database/
│   ├── schema.sql          # Complete database schema
│   └── README.md           # Database documentation
│
├── api/
│   ├── submit_referral.php # POST endpoint for form submission
│   ├── get_stats.php       # GET endpoint for referrer statistics
│   └── get_referrals.php   # GET endpoint for all referrals
│
├── admin/
│   └── dashboard.html      # Admin dashboard for viewing referrals
│
└── setup_database.ps1      # Automated database setup script
```

---

## 🗄️ Database Schema

### Tables Created

1. **users** - All users (referrers and referees)
   - user_id, full_name, phone_number, email, user_type, created_at

2. **project_types** - Project categories
   - project_type_id, project_name, description
   - Pre-populated with 8 project types

3. **referrals** - Main referral records
   - referral_id, referrer_user_id, referee_user_id, project_type_id
   - referral_code, referral_status, referral_date, conversion_date

4. **referral_rewards** - Reward tracking
   - reward_id, referral_id, referrer_user_id, reward_type, reward_value

5. **referral_analytics** - Click tracking & analytics
   - analytics_id, referrer_user_id, event_type, event_date, ip_address

6. **consultations** - Consultation bookings
   - consultation_id, referral_id, user_id, consultation_date, status

### Views Created

- **v_active_referrals** - Active referrals summary
- **v_referrer_performance** - Referrer performance metrics
- **v_project_analytics** - Project type analytics

### Stored Procedures

- **sp_create_referral** - Creates referral with automatic user management
- **sp_get_referrer_stats** - Gets statistics for a referrer

### Triggers

- **trg_create_reward_on_conversion** - Auto-creates rewards on conversion

---

## 🚀 Setup Instructions

### Quick Setup (Recommended)

1. **Ensure XAMPP is running**
   - Start Apache
   - Start MySQL

2. **Run the setup script**

   ```powershell
   cd C:\xampp\htdocs\refer_page_2
   .\setup_database.ps1
   ```

3. **Enter MySQL password** when prompted (press Enter if no password)

4. **Done!** Database is ready to use.

### Manual Setup

1. **Open phpMyAdmin**
   - Navigate to: `http://localhost/phpmyadmin`

2. **Import schema**
   - Click "Import" tab
   - Choose file: `database/schema.sql`
   - Click "Go"

3. **Verify**
   - Check that database `architects_hive_referral` exists
   - Verify 6 tables are created

---

## 🔌 API Endpoints

### 1. Submit Referral

**Endpoint:** `POST /api/submit_referral.php`

**Request Body:**

```json
{
  "referrerName": "John Doe",
  "referrerPhone": "9876543210",
  "refereeName": "Jane Smith",
  "refereePhone": "9876543211",
  "projectType": "Residential Design",
  "consent": true
}
```

**Response:**

```json
{
  "success": true,
  "message": "Referral registered successfully",
  "data": {
    "referral_id": 1,
    "referrer_name": "John Doe",
    "referee_name": "Jane Smith"
  }
}
```

### 2. Get Referrer Statistics

**Endpoint:** `GET /api/get_stats.php?phone=9876543210`

**Response:**

```json
{
  "success": true,
  "data": {
    "statistics": {
      "full_name": "John Doe",
      "total_referrals": 5,
      "successful_referrals": 2,
      "pending_referrals": 3,
      "total_rewards": 1000.00
    },
    "recent_referrals": [...]
  }
}
```

### 3. Get All Referrals

**Endpoint:** `GET /api/get_referrals.php?status=pending&limit=20&offset=0`

**Query Parameters:**

- `status` (optional): pending, contacted, converted, rejected, expired
- `limit` (optional): Records per page (max 100, default 50)
- `offset` (optional): Pagination offset (default 0)

**Response:**

```json
{
  "success": true,
  "data": {
    "referrals": [...],
    "pagination": {
      "total": 100,
      "limit": 20,
      "offset": 0,
      "has_more": true
    }
  }
}
```

---

## 🎨 Frontend Integration

### Form Submission (Updated)

The referral form in `index.html` now connects to the API:

```javascript
// Form handler in script.js
async function handleRegistrySubmit(e) {
  e.preventDefault();

  // Collect form data
  const formData = {
    referrerName: document.getElementById("referrerNameHero").value,
    referrerPhone: document.getElementById("referrerIdHero").value,
    // ... other fields
  };

  // Submit to API
  const response = await fetch("/refer_page_2/api/submit_referral.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(formData),
  });

  const result = await response.json();
  // Handle success/error
}
```

---

## 📊 Admin Dashboard

**URL:** `http://localhost/refer_page_2/admin/dashboard.html`

### Features:

- ✅ Real-time statistics (Total, Pending, Contacted, Converted)
- ✅ Filter by status
- ✅ Search by phone number
- ✅ Pagination (20 records per page)
- ✅ Beautiful gradient UI
- ✅ Responsive design

### Dashboard Sections:

1. **Statistics Cards** - Quick overview of referral metrics
2. **Filters** - Filter by status and search
3. **Referrals Table** - Detailed list of all referrals
4. **Pagination** - Navigate through records

---

## 🧪 Testing

### Test the Form Submission

1. Open: `http://localhost/refer_page_2/`
2. Fill in the referral form:
   - Your Name: Test User
   - Your Number: 9876543210
   - Friend Name: Test Friend
   - Friend Number: 9876543211
   - Project Type: Residential Design
   - ✓ Check consent
3. Click "Register Connection"
4. Should see success overlay

### Verify in Database

```sql
USE architects_hive_referral;

-- Check users
SELECT * FROM users;

-- Check referrals
SELECT * FROM referrals;

-- Check active referrals view
SELECT * FROM v_active_referrals;
```

### Test Admin Dashboard

1. Open: `http://localhost/refer_page_2/admin/dashboard.html`
2. Should see statistics and referral list
3. Try filtering by status
4. Test pagination

---

## 🔒 Security Features

### Implemented:

- ✅ PDO prepared statements (SQL injection prevention)
- ✅ Input validation and sanitization
- ✅ Phone number format validation
- ✅ CORS headers configured
- ✅ Error logging
- ✅ Consent tracking

### Recommended for Production:

- 🔐 Change MySQL root password
- 🔐 Create dedicated database user
- 🔐 Enable HTTPS
- 🔐 Add rate limiting
- 🔐 Add authentication for admin dashboard
- 🔐 Add CSRF protection
- 🔐 Implement API key authentication

---

## 📈 Database Features

### Automatic Features:

1. **Auto User Management** - Creates users if they don't exist
2. **Referral Code Generation** - Unique codes for each referral
3. **Reward Creation** - Automatic rewards on conversion
4. **Timestamps** - Auto-tracking of creation/update times

### Analytics Capabilities:

- Track referral performance by user
- Monitor conversion rates by project type
- View referral trends over time
- Calculate total rewards earned

---

## 🛠️ Troubleshooting

### Database Connection Issues

**Error:** "Database connection failed"

- ✅ Check MySQL is running in XAMPP
- ✅ Verify credentials in `config/database.php`
- ✅ Check database name is correct

### API Returns 404

**Error:** "Not Found"

- ✅ Ensure Apache is running
- ✅ Check file paths are correct
- ✅ Verify URL is correct: `/refer_page_2/api/...`

### Form Submission Fails

**Error:** "Failed to submit referral"

- ✅ Check browser console for errors
- ✅ Verify API endpoint is accessible
- ✅ Check database connection
- ✅ Review PHP error logs: `C:\xampp\apache\logs\error.log`

### No Data in Dashboard

**Issue:** Dashboard shows "No referrals found"

- ✅ Submit a test referral first
- ✅ Check database has data: `SELECT * FROM referrals;`
- ✅ Check browser console for API errors

---

## 📝 Common SQL Queries

### Get all pending referrals

```sql
SELECT * FROM v_active_referrals WHERE referral_status = 'pending';
```

### Get top 10 referrers

```sql
SELECT * FROM v_referrer_performance
ORDER BY total_referrals DESC
LIMIT 10;
```

### Update referral status to converted

```sql
UPDATE referrals
SET referral_status = 'converted',
    conversion_date = NOW()
WHERE referral_id = 1;
```

### Get referrals for specific phone number

```sql
CALL sp_get_referrer_stats('9876543210');
```

### Get conversion rate by project

```sql
SELECT * FROM v_project_analytics
ORDER BY conversion_rate_percent DESC;
```

---

## 🎯 Next Steps / Enhancements

### Immediate:

- [ ] Test all API endpoints
- [ ] Submit test referrals
- [ ] Verify admin dashboard
- [ ] Review database data

### Future Enhancements:

- [ ] Email notifications on referral submission
- [ ] SMS notifications to referees
- [ ] Referrer dashboard (public-facing)
- [ ] Reward redemption system
- [ ] Advanced analytics and charts
- [ ] Export referrals to CSV/Excel
- [ ] Automated follow-up reminders
- [ ] Integration with CRM system

---

## 📞 Support

### Log Files:

- **Apache Errors:** `C:\xampp\apache\logs\error.log`
- **MySQL Errors:** `C:\xampp\mysql\data\mysql_error.log`
- **PHP Errors:** Check Apache error.log

### Useful Commands:

```sql
-- Check database size
SELECT
    table_name,
    ROUND(((data_length + index_length) / 1024 / 1024), 2) AS "Size (MB)"
FROM information_schema.TABLES
WHERE table_schema = "architects_hive_referral";

-- Count records in all tables
SELECT 'users' AS table_name, COUNT(*) AS count FROM users
UNION ALL
SELECT 'referrals', COUNT(*) FROM referrals
UNION ALL
SELECT 'referral_rewards', COUNT(*) FROM referral_rewards;
```

---

## ✅ Checklist

### Setup Complete When:

- [x] Database schema imported successfully
- [x] All 6 tables created
- [x] Project types populated
- [x] API endpoints accessible
- [x] Form submission works
- [x] Admin dashboard loads
- [x] Test referral created

---

## 📄 License

© 2026 Architects Hive. All rights reserved.

---

**Created:** February 14, 2026  
**Version:** 1.0  
**Database:** architects_hive_referral  
**Framework:** PHP + MySQL + Vanilla JavaScript
