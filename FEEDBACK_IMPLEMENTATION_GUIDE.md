# Customer Feedback Implementation Guide

## Overview
This guide explains how to implement the customer feedback system in your application.

## Files Created

### 1. Database Schema
**File:** `src/migrations/create_feedback_table.sql`
- Creates `customer_feedback` table
- Creates `feedback_responses` table
- Creates `feedback_attachments` table

### 2. API Endpoint
**File:** `api/submit_feedback.php`
- Handles POST requests for feedback submission
- Validates input data
- Implements rate limiting (3 submissions per hour per email)
- Returns JSON responses

### 3. JavaScript Handler
**File:** `src/feedback_handler.js`
- Handles AJAX form submission
- Shows success/error messages
- Manages button states during submission

### 4. Admin Dashboard
**File:** `admin/feedback_dashboard.php`
- View all customer feedback
- Filter by status, priority, search
- Pagination support
- Statistics dashboard

## Implementation Steps

### Step 1: Create Database Tables
Run the SQL script to create the necessary tables:

```bash
mysql -u root -p citistar < src/migrations/create_feedback_table.sql
```

Or execute the SQL directly in your database management tool (phpMyAdmin, MySQL Workbench, etc.)

### Step 2: Update Contact Form (contact_start.php)

Add the following changes to `structure/contact_start.php`:

#### A. Add message container (before the form):
```html
<!-- Success/Error Message -->
<div id="feedbackMessage" class="fb" style="display: none;">
    <div id="feedbackAlert" class="ph sg zk xm ch pm hm dm dn em xi mi" style="padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
        <p id="feedbackText" style="margin: 0;"></p>
    </div>
</div>
```

#### B. Update the form tag:
```html
<!-- Change from: -->
<form>

<!-- To: -->
<form id="feedbackForm">
```

#### C. Add required attributes and asterisks to labels:
```html
<!-- Full name -->
<label class="rc ac" for="fullname">Full name <span style="color: red;">*</span></label>
<input type="text" name="fullname" id="fullname" placeholder="Devid Wonder" required
    class="vd ph sg zk xm _g ch pm hm dm dn em pl/50 xi mi" />

<!-- Email -->
<label class="rc ac" for="email">Email address <span style="color: red;">*</span></label>
<input type="email" name="email" id="email" placeholder="example@gmail.com" required
    class="vd ph sg zk xm _g ch pm hm dm dn em pl/50 xi mi" />

<!-- Subject -->
<label class="rc ac" for="subject">Subject <span style="color: red;">*</span></label>
<input type="text" name="subject" id="subject" placeholder="Type your subject" required
    class="vd ph sg zk xm _g ch pm hm dm dn em pl/50 xi mi" />

<!-- Message -->
<label class="rc ac" for="message">Message <span style="color: red;">*</span></label>
<textarea placeholder="Message" rows="4" name="message" id="message" required
    class="vd ph sg zk xm _g ch pm hm dm dn em pl/50 ci"></textarea>
```

#### D. Update the submit button:
```html
<!-- Change from: -->
<button class="vc rg lk gh ml il hi gi _l">Send Message</button>

<!-- To: -->
<button type="submit" id="submitBtn" class="vc rg lk gh ml il hi gi _l">
    <span id="btnText">Send Message</span>
    <span id="btnLoader" style="display: none;">Sending...</span>
</button>
```

### Step 3: Include JavaScript Handler

Add this line in your `index.php` or in the `structure/footer.php` before the closing `</body>` tag:

```html
<script src="src/feedback_handler.js"></script>
```

### Step 4: Test the Implementation

1. **Navigate to your homepage** (index.php)
2. **Scroll to the contact section** (#support)
3. **Fill out the form** with test data
4. **Click "Send Message"**
5. **Verify:**
   - Success message appears
   - Form clears on success
   - Data is saved in database

### Step 5: Access Admin Dashboard

Navigate to: `admin/feedback_dashboard.php`

**Features:**
- View all feedback submissions
- Filter by status (new, in_progress, resolved, closed)
- Filter by priority (low, medium, high, urgent)
- Search functionality
- Statistics cards
- Pagination

## Database Schema Details

### customer_feedback table
```sql
- feedback_id (Primary Key)
- full_name (VARCHAR 255)
- email (VARCHAR 255)
- phone (VARCHAR 50, nullable)
- subject (VARCHAR 500)
- message (TEXT)
- status (ENUM: new, in_progress, resolved, closed)
- priority (ENUM: low, medium, high, urgent)
- ip_address (VARCHAR 45)
- user_agent (TEXT)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
- resolved_at (TIMESTAMP, nullable)
- resolved_by (INT, Foreign Key to users.bio_id)
- notes (TEXT, nullable)
```

## API Endpoint Details

### POST /api/submit_feedback.php

**Request Parameters:**
- `fullname` (required, min 2 chars)
- `email` (required, valid email)
- `phone` (optional)
- `subject` (required, min 5 chars)
- `message` (required, min 10 chars)

**Response Format:**
```json
{
    "success": true/false,
    "message": "Response message",
    "data": {
        "feedback_id": 123,
        "errors": ["error1", "error2"]
    },
    "timestamp": "2025-10-02 10:00:00"
}
```

**Rate Limiting:**
- Maximum 3 submissions per hour per email address
- Returns 429 status code when limit exceeded

## Security Features

✅ **Input Sanitization** - All inputs are sanitized using htmlspecialchars()
✅ **SQL Injection Prevention** - Prepared statements used throughout
✅ **XSS Protection** - Output encoding applied
✅ **Rate Limiting** - Prevents spam submissions
✅ **Email Validation** - Server-side email format validation
✅ **CSRF Protection** - Can be added if needed

## Customization Options

### 1. Email Notifications
Uncomment this line in `api/submit_feedback.php` to send email notifications:
```php
mail($G_COMP_EMAIL, "New Feedback: $subject", $message, "From: $email");
```

### 2. Change Rate Limit
Modify the rate limit check in `api/submit_feedback.php`:
```php
// Change from 1 HOUR to your desired interval
WHERE email = ? AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)

// Change from 3 to your desired limit
if ($row['count'] >= 3) {
```

### 3. Customize Status Colors
Edit the CSS in `admin/feedback_dashboard.php`:
```css
.badge.new { background-color: #DBEAFE; color: #1E40AF; }
.badge.in-progress { background-color: #FEF3C7; color: #92400E; }
```

### 4. Add Auto-Response Email
Create an email template and send it after successful submission.

## Troubleshooting

### Issue: Form doesn't submit
**Solution:** 
- Check browser console for JavaScript errors
- Verify `feedback_handler.js` is loaded
- Ensure form has `id="feedbackForm"`

### Issue: Database connection error
**Solution:**
- Verify database credentials in `src/db_config.php`
- Ensure database tables are created
- Check database user permissions

### Issue: 404 error on API endpoint
**Solution:**
- Verify the API path is correct: `api/submit_feedback.php`
- Check file permissions
- Ensure mod_rewrite is not interfering

### Issue: Rate limit too strict
**Solution:**
- Adjust the time interval in the rate limit check
- Increase the maximum submissions count

## Next Steps

1. ✅ Create database tables
2. ✅ Update contact form HTML
3. ✅ Include JavaScript handler
4. ✅ Test form submission
5. ✅ Access admin dashboard
6. 🔄 Customize as needed
7. 🔄 Add email notifications (optional)
8. 🔄 Create feedback detail page (optional)
9. 🔄 Add status update functionality (optional)

## Support

For issues or questions, refer to:
- Database config: `src/db_config.php`
- API endpoint: `api/submit_feedback.php`
- JavaScript handler: `src/feedback_handler.js`
- Admin dashboard: `admin/feedback_dashboard.php`

---

**Created:** 2025-10-02
**Version:** 1.0
