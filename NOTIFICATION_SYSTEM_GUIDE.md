# Notification System Implementation Guide

## Overview

The notification system provides real-time alerts for new survey responses and customer feedback in the admin dashboard. It includes both visual notifications and real-time updates using Server-Sent Events (SSE).

## Features

### 🔔 Real-time Notifications
- **Notification Bell**: Displays in the admin header with a count badge
- **Real-time Updates**: Uses Server-Sent Events for instant notifications
- **Visual Indicators**: Different colors for urgent, high priority, and normal notifications
- **Toast Messages**: Pop-up notifications for new activity

### 📊 Notification Widget
- **Activity Dashboard**: Shows recent notifications in a widget format
- **Statistics**: Displays counts for different notification types
- **Quick Actions**: Direct links to relevant admin pages

### 🎯 Notification Types

#### Survey Responses
- New survey submissions
- Real-time count updates
- Direct links to survey response details

#### Customer Feedback
- New feedback submissions
- Priority-based notifications (urgent, high, medium, low)
- Status-based filtering
- Direct links to feedback details

## File Structure

```
admin/
├── src/
│   ├── notification_bell.js          # Main notification bell component
│   └── notification_widget.php        # Notification widget for dashboards
api/admin/
├── notifications.php                  # REST API for notifications
└── notifications_stream.php          # Server-Sent Events stream
```

## Implementation Details

### 1. Notification Bell Component

**File**: `admin/src/notification_bell.js`

The notification bell is a JavaScript class that provides:
- Real-time notification updates
- Dropdown notification list
- Toast message system
- Auto-refresh functionality

**Key Methods**:
- `init()`: Initialize the notification system
- `connectToNotificationStream()`: Establish SSE connection
- `updateNotificationCount()`: Update the notification badge
- `showToast()`: Display pop-up notifications

### 2. Notification API

**File**: `api/admin/notifications.php`

REST API endpoints:
- `GET ?action=get_notifications`: Retrieve recent notifications
- `GET ?action=get_counts`: Get notification counts
- `POST ?action=mark_read`: Mark notifications as read

**Response Format**:
```json
{
    "success": true,
    "message": "Notifications retrieved successfully",
    "data": {
        "notifications": [...],
        "total": 5
    },
    "timestamp": "2024-01-15 10:30:00"
}
```

### 3. Real-time Stream

**File**: `api/admin/notifications_stream.php`

Server-Sent Events implementation:
- Continuous connection to the server
- Real-time count updates
- New notification alerts
- Heartbeat mechanism

**Event Types**:
- `connection`: Initial connection established
- `count_update`: Notification count changed
- `new_notifications`: New notifications received
- `heartbeat`: Connection alive signal

### 4. Notification Widget

**File**: `admin/src/notification_widget.php`

Dashboard widget that displays:
- Recent activity statistics
- Latest notifications
- Quick action buttons
- Auto-refresh functionality

## Usage

### Adding to Admin Pages

1. **Include in admin header** (already done):
```php
<script src="src/notification_bell.js"></script>
```

2. **Add widget to dashboard pages**:
```php
<?php include 'src/notification_widget.php'; ?>
```

### Customization

#### Notification Colors
```css
.notification-item.urgent {
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    border-left: 4px solid #ef4444;
}

.notification-item.high {
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    border-left: 4px solid #f59e0b;
}
```

#### Auto-refresh Interval
```javascript
// Change refresh interval (default: 30 seconds)
this.refreshInterval = setInterval(() => {
    this.loadInitialNotifications();
}, 60000); // 60 seconds
```

## Database Integration

The notification system queries these tables:
- `survey_responses`: For new survey submissions
- `customer_feedback`: For new feedback submissions
- `surveys`: For survey titles
- `feedback_responses`: For admin responses

### Key Queries

**Recent Survey Responses**:
```sql
SELECT 
    'survey_response' as type,
    sr.response_id as id,
    s.title as title,
    sr.respondent_email as email,
    sr.submitted_at as created_at,
    'New survey response received' as message,
    'info' as priority
FROM survey_responses sr
JOIN surveys s ON s.survey_id = sr.survey_id
WHERE sr.submitted_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
ORDER BY sr.submitted_at DESC
```

**Recent Customer Feedback**:
```sql
SELECT 
    'customer_feedback' as type,
    cf.feedback_id as id,
    cf.subject as title,
    cf.email as email,
    cf.created_at as created_at,
    CASE 
        WHEN cf.priority = 'urgent' THEN 'Urgent feedback received'
        WHEN cf.priority = 'high' THEN 'High priority feedback received'
        ELSE 'New customer feedback received'
    END as message,
    cf.priority as priority
FROM customer_feedback cf
WHERE cf.created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
ORDER BY cf.created_at DESC
```

## Security Considerations

1. **Authentication Required**: All notification endpoints require user authentication
2. **Rate Limiting**: Prevents excessive API calls
3. **Input Validation**: All inputs are sanitized and validated
4. **SQL Injection Protection**: Uses prepared statements

## Performance Optimization

1. **Caching**: Notification counts are cached for 30 seconds
2. **Lazy Loading**: Notifications are loaded only when needed
3. **Connection Management**: SSE connections are properly closed
4. **Database Indexing**: Proper indexes on timestamp columns

## Browser Compatibility

- **Modern Browsers**: Full SSE support
- **Fallback**: Polling mechanism for older browsers
- **Mobile Responsive**: Optimized for mobile devices

## Troubleshooting

### Common Issues

1. **Notifications not updating**:
   - Check browser console for errors
   - Verify SSE connection status
   - Check database connectivity

2. **High server load**:
   - Adjust refresh intervals
   - Implement connection pooling
   - Add rate limiting

3. **Mobile display issues**:
   - Check responsive CSS
   - Test on different screen sizes
   - Verify touch interactions

### Debug Mode

Enable debug logging:
```javascript
// Add to notification_bell.js
console.log('Notification system debug mode enabled');
```

## Future Enhancements

1. **Push Notifications**: Browser push notifications
2. **Email Alerts**: Email notifications for urgent items
3. **Sound Alerts**: Audio notifications
4. **Custom Filters**: User-defined notification filters
5. **Notification History**: Persistent notification log
6. **Mobile App**: Dedicated mobile notification app

## API Reference

### GET /api/admin/notifications.php

**Parameters**:
- `action`: `get_notifications|get_counts|mark_read`
- `limit`: Number of notifications to retrieve (default: 10)
- `offset`: Pagination offset (default: 0)

**Response**:
```json
{
    "success": true,
    "message": "Success message",
    "data": {
        "notifications": [...],
        "total": 5,
        "counts": {
            "survey_responses": 3,
            "customer_feedback": 2,
            "urgent_feedback": 1,
            "total_new": 5
        }
    }
}
```

### Server-Sent Events

**Endpoint**: `/api/admin/notifications_stream.php`

**Events**:
- `connection`: Connection established
- `count_update`: Count changed
- `new_notifications`: New notifications
- `heartbeat`: Keep-alive signal

## Support

For issues or questions about the notification system:
1. Check the browser console for errors
2. Verify database connectivity
3. Test API endpoints directly
4. Review server logs for PHP errors
