# OneSignal Notification Setup Guide

## Overview
This guide will help you set up and test OneSignal notifications in your Laravel application using email-based targeting.

## Files Created/Modified

### 1. Database
- ✅ `database/migrations/2024_11_25_170900_create_notifications_table.php` (existing)

### 2. Models
- ✅ `app/Models/Notification.php` (existing)
- ✅ `app/Models/User.php` (existing)

### 3. Controllers
- ✅ `app/Http\Controllers/OneSignalWebhookController.php` (fixed)
- ✅ `app/Http\Controllers/TestNotificationController.php` (new)

### 4. Services
- ✅ `app/Services/NotificationService.php` (improved)

### 5. Commands
- ✅ `app/Console/Commands/CheckFailedNotifications.php` (improved)
- ✅ `app/Console/Kernel.php` (scheduled command)

### 6. Configuration
- ✅ `config/logging.php` (added onesignal channel)
- ✅ `config/onesignal.php` (existing)

### 7. Routes
- ✅ `routes/api.php` (added test routes)
- ✅ `routes/admin.php` (existing webhook route)
- ✅ `routes/agent.php` (existing webhook route)

## Setup Instructions

### 1. Configure Environment Variables
Add these to your `.env` file:
```env
ONESIGNAL_APP_ID=your_onesignal_app_id
ONESIGNAL_REST_API_KEY=your_onesignal_rest_api_key
ONESIGNAL_REST_API_URL=https://api.onesignal.com
USER_AUTH_KEY=your_user_auth_key
```

### 2. Test the Setup
Run the test script:
```bash
php test_notification.php
```

### 3. API Testing Endpoints

#### Send Single Notification (by User ID)
```bash
curl -X POST http://your-domain/api/test/notification \
  -H "Content-Type: application/json" \
  -d '{
    "user_id": 1,
    "message": "Test notification message",
    "data": {"type": "test", "order_id": 123}
  }'
```

#### Send Single Notification (by Email)
```bash
curl -X POST http://your-domain/api/test/notification-by-email \
  -H "Content-Type: application/json" \
  -d '{
    "email": "user@example.com",
    "message": "Test notification message",
    "data": {"type": "test", "order_id": 123}
  }'
```

#### Send Bulk Notifications (by User IDs)
```bash
curl -X POST http://your-domain/api/test/bulk-notification \
  -H "Content-Type: application/json" \
  -d '{
    "user_ids": [1, 2, 3],
    "message": "Bulk test notification",
    "data": {"type": "bulk_test"}
  }'
```

#### Send Bulk Notifications (by Emails)
```bash
curl -X POST http://your-domain/api/test/bulk-notification-by-emails \
  -H "Content-Type: application/json" \
  -d '{
    "emails": ["user1@example.com", "user2@example.com"],
    "message": "Bulk test notification",
    "data": {"type": "bulk_test"}
  }'
```

#### Check Notification Status
```bash
curl -X GET http://your-domain/api/test/notification/1/status
```

### 4. Webhook Testing
Test the webhook endpoints:
```bash
curl -X POST http://your-domain/admin/onesignal/webhook \
  -H "Content-Type: application/json" \
  -d '{
    "notification": {
      "id": "test-notification-id",
      "status": "delivered",
      "data": {
        "notification_id": 1,
        "user_id": 1
      }
    }
  }'
```

### 5. Command Testing
Check for failed notifications:
```bash
php artisan notifications:check-failed
```

Retry failed notifications:
```bash
php artisan notifications:check-failed --retry
```

## OneSignal Configuration

### 1. OneSignal Dashboard Setup
1. Go to [OneSignal Dashboard](https://app.onesignal.com)
2. Create a new app or use existing
3. Get your App ID and REST API Key
4. Configure webhook URL: `https://your-domain.com/admin/onesignal/webhook`

### 2. User Management in OneSignal
1. Go to **Audience > Users** in OneSignal dashboard
2. Add users with their email addresses
3. Users will be automatically targeted by email when sending notifications

### 3. Frontend Integration
For web applications, include OneSignal SDK:

```html
<script src="https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js" defer></script>
<script>
  window.OneSignal = window.OneSignal || [];
  OneSignal.push(function() {
    OneSignal.init({
      appId: "YOUR_ONESIGNAL_APP_ID",
    });
  });
</script>
```

### 4. Email-Based Targeting
This implementation uses OneSignal's email-based targeting:
- Users are identified by their email addresses
- No need to store OneSignal player IDs
- OneSignal automatically handles device management
- Users must be added to OneSignal Audience with their email addresses

## Database Structure

The system uses your existing `users` table with email addresses:
- `users.email` - Used for OneSignal targeting
- `notifications` table - Stores notification history

## Troubleshooting

### 1. Check Logs
OneSignal logs are stored in:
```
storage/logs/onesignal.log
storage/logs/notification-checks.log
```

### 2. Common Issues

#### No email found for user
- Make sure users have email addresses in the database
- Check if email field is not null or empty

#### Notifications not sending
- Verify OneSignal credentials in `.env`
- Check if user email exists in OneSignal Audience
- Review OneSignal dashboard for delivery status

#### Webhook not receiving updates
- Verify webhook URL is correct in OneSignal dashboard
- Check if webhook endpoint is accessible
- Review webhook logs for errors

### 3. Testing Checklist
- [ ] Environment variables configured
- [ ] Test script runs without errors
- [ ] API endpoints respond correctly
- [ ] Webhook receives OneSignal updates
- [ ] Failed notification command works
- [ ] Logs are being written
- [ ] Users have email addresses in database
- [ ] Users are added to OneSignal Audience

## Production Considerations

1. **Security**: Add authentication to webhook endpoints
2. **Rate Limiting**: Implement rate limiting for notification sending
3. **Monitoring**: Set up alerts for failed notifications
4. **Backup**: Regular backup of notification data
5. **Cleanup**: Implement cleanup for old notifications
6. **Email Validation**: Ensure all users have valid email addresses

## Support
If you encounter issues:
1. Check the logs in `storage/logs/onesignal.log`
2. Verify OneSignal dashboard configuration
3. Test with the provided test endpoints
4. Review the troubleshooting section above
5. Ensure users are properly added to OneSignal Audience
