# Profile Management & Settings System

## Overview

The Stockly application now includes a comprehensive profile management and settings system that allows users to manage their personal information, preferences, and application settings. This system follows the existing Clean Architecture (DDD) pattern and integrates seamlessly with the current authentication and authorization system.

## Features

### Profile Management
- **Personal Information**: Name, email, phone number
- **Avatar Management**: Upload, update, and delete profile pictures
- **Preferences**: Custom user preferences (key-value pairs)
- **Localization**: Timezone and language settings
- **Password Management**: Secure password change functionality
- **Last Login Tracking**: Automatic tracking of user login timestamps

### User Settings
- **Notification Settings**: Email, push, and SMS notification preferences
- **UI Preferences**: Theme, dashboard layout, items per page
- **Security Settings**: Auto-logout timeout, currency display format
- **POS Settings**: Receipt printer configuration, auto-print options
- **Inventory Settings**: Low stock alerts, auto-reorder functionality
- **Sales Settings**: Tax inclusive pricing, discount percentage options

## Database Schema

### Users Table Updates
```sql
-- New columns added to users table
ALTER TABLE users ADD COLUMN phone VARCHAR(20) NULL;
ALTER TABLE users ADD COLUMN avatar_url VARCHAR(255) NULL;
ALTER TABLE users ADD COLUMN preferences JSON NULL;
ALTER TABLE users ADD COLUMN last_login_at TIMESTAMP NULL;
ALTER TABLE users ADD COLUMN timezone VARCHAR(50) DEFAULT 'UTC';
ALTER TABLE users ADD COLUMN language VARCHAR(10) DEFAULT 'en';
```

### User Settings Table
```sql
CREATE TABLE user_settings (
    id UUID PRIMARY KEY,
    user_id UUID NOT NULL,
    setting_key VARCHAR(255) NOT NULL,
    setting_value TEXT NULL,
    setting_type VARCHAR(50) DEFAULT 'string',
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    deleted_at TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE(user_id, setting_key)
);
```

## API Endpoints

### Profile Management

#### Get User Profile
```http
GET /api/v1/profile
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "id": "uuid",
        "name": "John Doe",
        "email": "john@example.com",
        "phone": "+1234567890",
        "avatar_url": "https://example.com/avatars/user.jpg",
        "role": "manager",
        "is_active": true,
        "timezone": "America/New_York",
        "language": "en",
        "preferences": {
            "dashboard_widgets": ["sales", "inventory"],
            "default_view": "grid"
        },
        "last_login_at": "2025-01-23T10:30:00Z",
        "company": {
            "id": "uuid",
            "name": "Company Name",
            "logo_url": "https://example.com/logo.png"
        },
        "branch": {
            "id": "uuid",
            "name": "Main Branch",
            "address": "123 Main St"
        }
    },
    "message": "Profile retrieved successfully"
}
```

#### Update User Profile
```http
PUT /api/v1/profile
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "Updated Name",
    "phone": "+1234567890",
    "timezone": "America/New_York",
    "language": "en",
    "preferences": {
        "dashboard_widgets": ["sales", "inventory", "reports"]
    }
}
```

#### Change Password
```http
POST /api/v1/profile/change-password
Authorization: Bearer {token}
Content-Type: application/json

{
    "current_password": "oldpassword",
    "new_password": "newpassword123",
    "new_password_confirmation": "newpassword123"
}
```

#### Upload Avatar
```http
POST /api/v1/profile/avatar
Authorization: Bearer {token}
Content-Type: multipart/form-data

avatar: [image file]
```

#### Delete Avatar
```http
DELETE /api/v1/profile/avatar
Authorization: Bearer {token}
```

### User Settings

#### Get All Settings
```http
GET /api/v1/settings
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "notifications_email": true,
        "notifications_push": true,
        "notifications_sms": false,
        "theme": "light",
        "dashboard_layout": "grid",
        "items_per_page": 20,
        "auto_logout_minutes": 30,
        "currency_display": "symbol",
        "date_format": "Y-m-d",
        "time_format": "H:i",
        "barcode_scanner_sound": true,
        "pos_receipt_printer": "thermal",
        "pos_receipt_auto_print": true,
        "pos_receipt_include_logo": true,
        "inventory_low_stock_alerts": true,
        "inventory_auto_reorder": false,
        "sales_tax_inclusive": true,
        "sales_discount_percentage": false
    },
    "message": "Settings retrieved successfully"
}
```

#### Update Settings
```http
PUT /api/v1/settings
Authorization: Bearer {token}
Content-Type: application/json

{
    "notifications_email": false,
    "theme": "dark",
    "items_per_page": 50,
    "auto_logout_minutes": 60
}
```

#### Get Specific Setting
```http
GET /api/v1/settings/{key}
Authorization: Bearer {token}
```

#### Update Specific Setting
```http
PUT /api/v1/settings/{key}
Authorization: Bearer {token}
Content-Type: application/json

{
    "value": "new_value"
}
```

#### Reset Setting to Default
```http
DELETE /api/v1/settings/{key}
Authorization: Bearer {token}
```

#### Reset All Settings
```http
DELETE /api/v1/settings
Authorization: Bearer {token}
```

#### Get Available Settings
```http
GET /api/v1/settings/available
Authorization: Bearer {token}
```

## Available Settings

| Setting Key | Type | Default | Description |
|-------------|------|---------|-------------|
| `notifications_email` | boolean | true | Email notifications |
| `notifications_push` | boolean | true | Push notifications |
| `notifications_sms` | boolean | false | SMS notifications |
| `theme` | string | "light" | Application theme |
| `dashboard_layout` | string | "grid" | Dashboard layout style |
| `items_per_page` | integer | 20 | Number of items per page |
| `auto_logout_minutes` | integer | 30 | Auto logout after inactivity |
| `currency_display` | string | "symbol" | Currency display format |
| `date_format` | string | "Y-m-d" | Date format |
| `time_format` | string | "H:i" | Time format |
| `barcode_scanner_sound` | boolean | true | Barcode scanner sound |
| `pos_receipt_printer` | string | "thermal" | POS receipt printer type |
| `pos_receipt_auto_print` | boolean | true | Auto print receipts |
| `pos_receipt_include_logo` | boolean | true | Include logo on receipts |
| `inventory_low_stock_alerts` | boolean | true | Low stock alerts |
| `inventory_auto_reorder` | boolean | false | Auto reorder when low stock |
| `sales_tax_inclusive` | boolean | true | Tax inclusive pricing |
| `sales_discount_percentage` | boolean | false | Discount as percentage |

## Architecture

### Domain Layer
- **User Model**: Extended with profile fields and settings relationship
- **UserSetting Model**: New model for user-specific settings
- **Enums**: UserRole enum for role management

### Application Layer
- **ProfileService**: Business logic for profile management
- **SettingsService**: Business logic for settings management
- **DTOs**: Data transfer objects for profile operations

### Infrastructure Layer
- **ImageStorageService**: Avatar upload and processing
- **Eloquent Repositories**: Data persistence for settings

### Interfaces Layer
- **ProfileController**: API endpoints for profile management
- **SettingsController**: API endpoints for settings management
- **Form Requests**: Validation for profile and settings updates
- **API Resources**: Data transformation for API responses

## Filament Admin Integration

The UserResource in Filament has been updated to include:

### Form Fields
- **Profile Settings Section**: Avatar upload, timezone, language, preferences
- **User Information**: Phone number field added
- **File Upload**: Avatar management with image processing

### Table Columns
- **Avatar**: Circular image display with default fallback
- **Phone**: Searchable phone number column
- **Timezone**: Badge display for timezone
- **Language**: Badge display for language preference
- **Last Login**: DateTime display with "Never" placeholder

## Security Features

### Authentication
- All profile and settings endpoints require authentication
- Users can only access their own profile and settings
- Password changes require current password verification

### Validation
- Comprehensive form validation for all inputs
- File upload validation for avatars (image types, size limits)
- Setting value validation based on type (boolean, integer, string, json)

### Data Protection
- Passwords are hashed using Laravel's built-in hashing
- Avatar files are processed and optimized
- Soft deletes for user settings to maintain audit trail

## Usage Examples

### Flutter Integration

```dart
// Get user profile
final response = await http.get(
  Uri.parse('$baseUrl/api/v1/profile'),
  headers: {'Authorization': 'Bearer $token'},
);

// Update profile
final response = await http.put(
  Uri.parse('$baseUrl/api/v1/profile'),
  headers: {
    'Authorization': 'Bearer $token',
    'Content-Type': 'application/json',
  },
  body: jsonEncode({
    'name': 'New Name',
    'phone': '+1234567890',
    'timezone': 'America/New_York',
  }),
);

// Update settings
final response = await http.put(
  Uri.parse('$baseUrl/api/v1/settings'),
  headers: {
    'Authorization': 'Bearer $token',
    'Content-Type': 'application/json',
  },
  body: jsonEncode({
    'theme': 'dark',
    'notifications_email': false,
  }),
);
```

### JavaScript/Web Integration

```javascript
// Get user profile
const profile = await fetch('/api/v1/profile', {
  headers: {
    'Authorization': `Bearer ${token}`,
  },
}).then(res => res.json());

// Update settings
const settings = await fetch('/api/v1/settings', {
  method: 'PUT',
  headers: {
    'Authorization': `Bearer ${token}`,
    'Content-Type': 'application/json',
  },
  body: JSON.stringify({
    theme: 'dark',
    notifications_email: false,
  }),
}).then(res => res.json());
```

## Testing

The system includes comprehensive tests covering:
- Profile retrieval and updates
- Password change functionality
- Settings management
- Avatar upload and deletion
- Validation and error handling

Run tests with:
```bash
php artisan test tests/Feature/ProfileManagementTest.php
```

## Migration and Setup

1. **Run Migrations**:
   ```bash
   php artisan migrate
   ```

2. **Clear Cache** (if needed):
   ```bash
   php artisan config:clear
   php artisan route:clear
   ```

3. **Test Endpoints**:
   Use the provided test file or test manually with API client

## Future Enhancements

- **Two-Factor Authentication**: Integration with 2FA for enhanced security
- **Profile Completion**: Gamification for profile completion
- **Settings Import/Export**: Bulk settings management
- **Audit Logging**: Track profile and settings changes
- **Advanced Preferences**: More granular preference options
- **Profile Templates**: Predefined profile templates for different roles

## Troubleshooting

### Common Issues

1. **Avatar Upload Fails**:
   - Check file size (max 2MB)
   - Verify image format (jpeg, png, jpg, gif)
   - Ensure storage directory is writable

2. **Settings Not Saving**:
   - Verify setting key exists in available settings
   - Check value type matches setting type
   - Ensure user is authenticated

3. **Password Change Fails**:
   - Verify current password is correct
   - Check new password meets requirements (min 8 characters)
   - Ensure password confirmation matches

### Debug Mode

Enable debug mode in `.env`:
```
APP_DEBUG=true
LOG_LEVEL=debug
```

Check logs in `storage/logs/laravel.log` for detailed error information.










