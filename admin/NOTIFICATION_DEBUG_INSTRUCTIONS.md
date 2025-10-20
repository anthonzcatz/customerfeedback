# Notification System Debug Instructions

## ✅ Current Status

The notification bell is **working correctly**! The console logs confirm:
- Notification bell HTML is inserted
- API call returns data successfully
- Notification count badge shows "1"

## 🔍 Testing the Notification Dropdown

Now that the count badge is working, test the notification dropdown:

### Step 1: Click the Notification Bell
Click the purple bell icon in the top-right corner (next to your user avatar).

### Step 2: Check Console Logs
Open the browser console (F12 → Console) and look for these messages:
```
[NotificationBell] Toggle dropdown called, isOpen: false
[NotificationBell] New isOpen state: true
[NotificationBell] Opening dropdown...
[NotificationBell] Loading notifications...
[NotificationBell] Fetching notifications from: ../api/admin/notifications.php?action=get_notifications&limit=10
[NotificationBell] Notifications response status: 200
[NotificationBell] Notifications API response: {...}
[NotificationBell] Processing notifications: [...]
[NotificationBell] Rendering notifications...
```

### Step 3: Verify API Response
The API should return data like this:
```json
{
  "success": true,
  "message": "Notifications retrieved successfully",
  "data": {
    "notifications": [
      {
        "type": "customer_feedback",
        "id": "123",
        "title": "Subject of feedback",
        "email": "customer@example.com",
        "created_at": "2025-10-20 11:27:13",
        "message": "New customer feedback received",
        "priority": "normal",
        "time_ago": "just now"
      }
    ],
    "total": 1,
    "statistics": {...}
  }
}
```

## 🐛 Common Issues

### Issue 1: Dropdown doesn't appear
**Symptom**: Bell icon shows count, but clicking it doesn't show dropdown

**Debug steps**:
1. Check if dropdown element exists: `document.getElementById('notificationDropdown')`
2. Check if CSS class is added: Look for `class="notification-dropdown open"`
3. Check for JavaScript errors in console

### Issue 2: Dropdown appears but shows "No notifications"
**Symptom**: Dropdown opens but shows empty message

**Debug steps**:
1. Check API response: Look for `[NotificationBell] Notifications API response`
2. Verify `data.notifications` is an array with items
3. Check if notifications have required fields: `type`, `id`, `title`

### Issue 3: API returns empty notifications array
**Symptom**: API succeeds but `notifications: []`

**Possible causes**:
1. No feedback in database within time range (default: last 24 hours)
2. Database query issue
3. Time filter too restrictive

**Solution**: Check the database directly:
```sql
-- Check customer feedback
SELECT * FROM customer_feedback WHERE created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR);

-- Check survey responses
SELECT * FROM survey_responses WHERE submitted_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR);
```

## 🧪 Test Pages

### Simple Test Page
Visit: `admin/simple_notification_test.html`
- Standalone page to test notification system
- No dependencies on admin pages

### PHP Debug Test Page
Visit: `admin/notification_debug_test.php`
- Integrated with admin system
- Test API calls and bell updates

## 📋 API Endpoints

### Get Notification Counts
```
GET ../api/admin/notifications.php?action=get_counts
```
Returns: Total counts by type

### Get Notification List
```
GET ../api/admin/notifications.php?action=get_notifications&limit=10
```
Returns: Array of notification objects

### Mark as Read
```
POST ../api/admin/notifications.php?action=mark_read
```
Marks all notifications as read

## 🔧 Disable Debug Mode

Once you've verified everything is working, disable debug mode:

Edit `admin/src/notification_config.js`:
```javascript
debug: false,
logLevel: 'error'
```

## 📊 Expected Behavior

1. **On page load**: 
   - Bell icon appears with count badge
   - Badge shows number of new notifications

2. **On bell click**:
   - Dropdown appears below bell
   - Loading spinner shows briefly
   - Notifications appear in list

3. **Notification items**:
   - Show icon (chart for surveys, comment for feedback)
   - Show title and message
   - Show time ago (e.g., "just now", "5 minutes ago")

4. **Auto-refresh**:
   - Count updates every 5 minutes automatically
   - Only when page is visible (pauses when tab is hidden)

