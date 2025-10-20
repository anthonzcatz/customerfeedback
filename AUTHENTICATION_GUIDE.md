# Authentication System Guide

This guide explains how to use the authentication system implemented for the customer feedback application.

## 🔐 Overview

The authentication system provides secure user login, registration, and session management using:
- **Encrypted sessions** with AES-128-CTR encryption
- **Password hashing** using PHP's `password_hash()` function
- **Input validation and sanitization**
- **SQL injection protection** with prepared statements
- **Session management** with automatic logout

## 📁 Files Structure

```
├── signin.php                    # User login page
├── signup.php                    # User registration page
├── logout.php                    # Logout functionality
├── src/
│   ├── auth_helper.php          # Authentication helper functions
│   └── db_config.php            # Database configuration (existing)
└── protected_page_example.php    # Example of protected page
```

## 🚀 Quick Start

### 1. Database Setup

The system uses the existing `users` table with the following schema:
```sql
CREATE TABLE users (
    user_id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    bio_id INT(11) NOT NULL,
    user_name VARCHAR(191) NOT NULL,
    email VARCHAR(250) NOT NULL,
    bio VARCHAR(1000) NOT NULL,
    pass VARCHAR(191) NOT NULL
);
```

### 2. User Registration

Users can register at `/signup.php` with:
- Username (unique)
- Email (unique, validated)
- Password (with strength requirements)
- Bio (optional)

**Password Requirements:**
- Minimum 8 characters
- At least one uppercase letter
- At least one lowercase letter
- At least one number
- At least one special character

### 3. User Login

Users can sign in at `/signin.php` using:
- Username OR email
- Password

## 🛠️ Helper Functions

The `src/auth_helper.php` file provides utility functions:

### Authentication Checks
```php
// Check if user is authenticated
if (isAuthenticated()) {
    // User is logged in
}

// Get current user ID
$user_id = getCurrentUserId();

// Get current user data
$current_user = getCurrentUser($conn);
```

### Protecting Pages
```php
// Require authentication - redirects to signin if not logged in
requireAuth();

// Require authentication with redirect after login
requireAuth('dashboard.php');
```

### Password Management
```php
// Hash a password
$hashed_password = hashPassword($password);

// Verify a password
if (verifyPassword($password, $hashed_password)) {
    // Password is correct
}
```

### Input Validation
```php
// Sanitize input
$clean_input = sanitizeInput($user_input);

// Validate email
if (isValidEmail($email)) {
    // Email is valid
}

// Check password strength
$strength = checkPasswordStrength($password);
if ($strength['valid']) {
    // Password meets requirements
} else {
    echo $strength['message'];
}
```

## 🔒 Security Features

### 1. Encrypted Sessions
- User IDs are encrypted using AES-128-CTR
- Each session uses a unique initialization vector (IV)
- Session data is stored securely

### 2. Password Security
- Passwords are hashed using `password_hash()` with default algorithm
- Password strength validation
- Secure password verification

### 3. Input Protection
- All user inputs are sanitized with `htmlspecialchars()`
- SQL injection protection with prepared statements
- XSS protection through input sanitization

### 4. Session Management
- Automatic session validation
- Secure logout functionality
- Session timeout handling

## 📝 Usage Examples

### Creating a Protected Page

```php
<?php
require_once 'src/db_config.php';
require_once 'src/auth_helper.php';

// Require authentication
requireAuth();

// Get current user
$user = getCurrentUser($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Protected Page</title>
</head>
<body>
    <h1>Welcome, <?php echo htmlspecialchars($user['user_name']); ?>!</h1>
    <a href="logout.php">Logout</a>
</body>
</html>
```

### Checking Authentication Status

```php
<?php
require_once 'src/auth_helper.php';

if (isAuthenticated()) {
    echo "User is logged in";
    $user_id = getCurrentUserId();
    echo "User ID: " . $user_id;
} else {
    echo "User is not logged in";
}
?>
```

### Custom Authentication Logic

```php
<?php
require_once 'src/db_config.php';
require_once 'src/auth_helper.php';

// Check if user is authenticated
if (!isAuthenticated()) {
    header("Location: signin.php");
    exit();
}

// Get user data
$user = getCurrentUser($conn);
if (!$user) {
    // User not found, logout
    header("Location: logout.php");
    exit();
}

// Continue with protected content
?>
```

## 🔧 Configuration

### Environment Variables

The system uses these environment variables (with defaults):
- `DB_HOST` (default: 'localhost')
- `DB_USER` (default: 'root')
- `DB_PASS` (default: '')
- `DB_NAME` (default: 'cstdc_main')
- `ENCRYPTION_KEY` (default: 'Syntaxerror123!!!')

### Session Configuration

Sessions are automatically started in `db_config.php`. The system uses:
- Encrypted session storage
- Secure session cookies
- Automatic session cleanup

## 🚨 Error Handling

The system includes comprehensive error handling:
- Database connection errors
- Authentication failures
- Input validation errors
- Session management errors

All errors are logged and user-friendly messages are displayed.

## 🔄 Integration with Existing System

The authentication system integrates seamlessly with the existing `db_config.php`:
- Uses the same database connection
- Follows the same session management pattern
- Compatible with existing global variables
- Maintains the same security standards

## 📋 Testing

To test the authentication system:

1. **Registration Test:**
   - Visit `/signup.php`
   - Create a new account
   - Verify user is created in database

2. **Login Test:**
   - Visit `/signin.php`
   - Sign in with created credentials
   - Verify session is created

3. **Protected Page Test:**
   - Try accessing a protected page without login
   - Verify redirect to signin page
   - Login and verify access

4. **Logout Test:**
   - Visit `/logout.php`
   - Verify session is destroyed
   - Verify redirect to signin page

## 🛡️ Security Best Practices

1. **Always use prepared statements** for database queries
2. **Sanitize all user inputs** before processing
3. **Validate all form data** on both client and server side
4. **Use HTTPS** in production environments
5. **Regularly update** encryption keys
6. **Monitor session activity** for suspicious behavior
7. **Implement rate limiting** for login attempts
8. **Use strong password policies**

## 🔧 Troubleshooting

### Common Issues

1. **"Database error" messages:**
   - Check database connection settings
   - Verify database credentials
   - Ensure database exists

2. **"Invalid credentials" errors:**
   - Verify user exists in database
   - Check password hashing
   - Ensure proper form submission

3. **Session issues:**
   - Check session configuration
   - Verify encryption key
   - Clear browser cookies

4. **Redirect loops:**
   - Check authentication logic
   - Verify session variables
   - Clear session data

### Debug Mode

To enable debug mode, add this to your PHP files:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## 📞 Support

For issues or questions about the authentication system:
1. Check the error logs
2. Verify database connectivity
3. Test with simple credentials
4. Review the helper functions
5. Check session configuration

---

**Note:** This authentication system is designed to be secure and production-ready. Always test thoroughly before deploying to production environments.
