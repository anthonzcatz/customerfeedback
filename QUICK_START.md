# Customer Feedback System - Quick Start

## 🚀 Implementation Flow

```
┌─────────────────────────────────────────────────────────────────┐
│                     CUSTOMER FEEDBACK FLOW                       │
└─────────────────────────────────────────────────────────────────┘

1. CUSTOMER SIDE (Frontend)
   ├── index.php (Contact Section)
   │   └── structure/contact_start.php (Form)
   │       └── src/feedback_handler.js (AJAX Handler)
   │           └── POST → api/submit_feedback.php
   │
2. API PROCESSING
   ├── Validate Input
   ├── Check Rate Limit
   ├── Insert to Database
   └── Return JSON Response
   │
3. DATABASE
   └── customer_feedback table
       ├── feedback_id
       ├── full_name, email, phone
       ├── subject, message
       ├── status, priority
       └── timestamps
   │
4. ADMIN SIDE (Backend)
   ├── admin/feedback_dashboard.php (List View)
   │   ├── Filter by status/priority
   │   ├── Search functionality
   │   └── Statistics cards
   │
   └── admin/feedback_detail.php (Detail View)
       ├── View full feedback
       ├── Update status/priority
       └── Add internal notes
```

## ⚡ 3-Step Setup

### Step 1: Database Setup (2 minutes)
```bash
# Option A: Command line
mysql -u root -p citistar < src/migrations/create_feedback_table.sql

# Option B: phpMyAdmin
# - Open phpMyAdmin
# - Select 'citistar' database
# - Go to SQL tab
# - Copy/paste content from src/migrations/create_feedback_table.sql
# - Click 'Go'
```

### Step 2: Update Contact Form (5 minutes)
Edit `structure/contact_start.php` and make these changes:

**Line 95-96:** Add message container BEFORE the form
```html
<!-- Add this -->
<div id="feedbackMessage" class="fb" style="display: none;">
    <div id="feedbackAlert" class="ph sg zk xm ch pm hm dm dn em xi mi" style="padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
        <p id="feedbackText" style="margin: 0;"></p>
    </div>
</div>

<!-- Then the form starts -->
<form id="feedbackForm">
```

**Line 96:** Change `<form>` to `<form id="feedbackForm">`

**Lines 99, 105, 119, 126:** Add `required` attribute and red asterisk to labels:
```html
<!-- Full name -->
<label class="rc ac" for="fullname">Full name <span style="color: red;">*</span></label>
<input type="text" name="fullname" id="fullname" placeholder="Devid Wonder" required class="..." />

<!-- Email -->
<label class="rc ac" for="email">Email address <span style="color: red;">*</span></label>
<input type="email" name="email" id="email" placeholder="example@gmail.com" required class="..." />

<!-- Subject -->
<label class="rc ac" for="subject">Subject <span style="color: red;">*</span></label>
<input type="text" name="subject" id="subject" placeholder="Type your subject" required class="..." />

<!-- Message -->
<label class="rc ac" for="message">Message <span style="color: red;">*</span></label>
<textarea placeholder="Message" rows="4" name="message" id="message" required class="..."></textarea>
```

**Line 132:** Update submit button:
```html
<button type="submit" id="submitBtn" class="vc rg lk gh ml il hi gi _l">
    <span id="btnText">Send Message</span>
    <span id="btnLoader" style="display: none;">Sending...</span>
</button>
```

### Step 3: Include JavaScript (1 minute)
Add this line in `index.php` before `</body>` tag (around line 124):
```html
<script src="src/feedback_handler.js"></script>
<script defer src="bundle.js"></script>
</body>
```

## ✅ Testing Checklist

- [ ] Database tables created successfully
- [ ] Contact form has `id="feedbackForm"`
- [ ] JavaScript file is included
- [ ] Form submission shows loading state
- [ ] Success message appears after submission
- [ ] Data appears in database
- [ ] Admin dashboard accessible at `admin/feedback_dashboard.php`
- [ ] Can view feedback details
- [ ] Can update status and priority

## 📁 Files Created

```
customerfeedback/
├── src/
│   ├── migrations/
│   │   └── create_feedback_table.sql      ← Database schema
│   └── feedback_handler.js                ← AJAX form handler
├── api/
│   └── submit_feedback.php                ← API endpoint
├── admin/
│   ├── feedback_dashboard.php             ← Admin list view
│   └── feedback_detail.php                ← Admin detail view
├── FEEDBACK_IMPLEMENTATION_GUIDE.md       ← Full documentation
└── QUICK_START.md                         ← This file
```

## 🔗 URLs

- **Customer Form:** `http://yoursite.com/index.php#support`
- **Admin Dashboard:** `http://yoursite.com/admin/feedback_dashboard.php`
- **API Endpoint:** `http://yoursite.com/api/submit_feedback.php`

## 🎯 Key Features

✨ **Customer Side:**
- Clean, modern contact form
- Real-time validation
- AJAX submission (no page reload)
- Success/error notifications
- Loading states

✨ **Admin Side:**
- Dashboard with statistics
- Filter by status/priority
- Search functionality
- Pagination
- Detailed feedback view
- Status management
- Internal notes

✨ **Security:**
- Input sanitization
- SQL injection prevention
- XSS protection
- Rate limiting (3 per hour per email)
- Email validation

## 🆘 Common Issues

**Issue:** Form doesn't submit
- Check if `feedback_handler.js` is loaded (view page source)
- Check browser console for errors
- Verify form has `id="feedbackForm"`

**Issue:** Database error
- Run the SQL migration script
- Check database credentials in `src/db_config.php`
- Verify database name is 'citistar'

**Issue:** 404 on API
- Verify file exists at `api/submit_feedback.php`
- Check file permissions (should be readable)

**Issue:** No success message
- Check if message divs exist: `feedbackMessage`, `feedbackAlert`, `feedbackText`
- Check browser console for JavaScript errors

## 📞 Support

For detailed documentation, see: `FEEDBACK_IMPLEMENTATION_GUIDE.md`

---
**Ready to go!** Follow the 3 steps above and you're done. 🎉
