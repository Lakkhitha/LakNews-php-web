# Security Guidelines for LakNews

## Overview
This document outlines the security measures and best practices implemented in the LakNews application.

## Security Features

### 1. Input Validation & Sanitization
- All user inputs are validated using dedicated validation functions
- HTML entities are escaped to prevent XSS attacks
- Emails are validated using PHP's FILTER_VALIDATE_EMAIL
- URLs are validated using PHP's FILTER_VALIDATE_URL

```php
validateEmail($email);        // Email validation
validateUrl($url);            // URL validation
validateInteger($value);      // Integer validation
sanitize($data);              // HTML sanitization
```

### 2. Database Security
- Database class uses prepared statements for safer queries
- Integer casting for numeric parameters
- SQL injection prevention through input validation
- Connection charset set to utf8mb4 for proper encoding

### 3. Session Security
- SessionManager class provides secure session handling
- Session timeout after 1 hour of inactivity
- Session ID regeneration every 5 minutes
- HttpOnly and Secure cookie flags (when using HTTPS)
- Strict session mode enabled

### 4. Error Handling
- ErrorHandler class captures and logs all errors
- Errors are logged to files instead of displayed to users
- Debug mode can be toggled via APP_ENV environment variable
- Detailed error information only shown in development mode

### 5. Authentication
- Password hashing using bcrypt (password_hash/password_verify)
- Admin access restricted through checkAdmin() function
- Login attempts tracked to prevent brute force attacks
- Failed login attempts can be logged and monitored

## Configuration

### Environment Variables
```env
APP_ENV=development    # Set to 'production' for production deployment
DEBUG_MODE=false       # Disable debug mode in production
```

### Database Configuration
Edit `config/database.php` with your database credentials:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'password');
define('DB_NAME', 'laknews');
```

## Best Practices

### For Developers

1. **Always validate user input**
   ```php
   $email = sanitize($_POST['email']);
   if (!validateEmail($email)) {
       ErrorHandler::addError('Invalid email format');
   }
   ```

2. **Use prepared statements for custom queries**
   ```php
   $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
   $stmt->bind_param("s", $email);
   $stmt->execute();
   ```

3. **Log important actions**
   ```php
   ErrorHandler::addWarning("User login failed for: " . $username);
   ```

4. **Check authentication before sensitive operations**
   ```php
   if (!SessionManager::isAdmin()) {
       redirect(SITE_URL . '/admin/login.php');
   }
   ```

5. **Use Cache class for frequently accessed data**
   ```php
   $categories = Cache::get('categories');
   if (!$categories) {
       $categories = getCategories();
       Cache::set('categories', $categories, 3600);
   }
   ```

### For System Administrators

1. **Keep PHP and dependencies updated**
   - Regularly update PHP version
   - Keep all libraries current

2. **Use HTTPS in production**
   - Install valid SSL certificate
   - Force HTTPS redirects
   - Enable HSTS headers

3. **Secure file permissions**
   ```bash
   chmod 755 /path/to/laknews
   chmod 644 /path/to/laknews/config/*.php
   chmod 700 /path/to/laknews/logs
   ```

4. **Database security**
   - Use strong database passwords
   - Restrict database user privileges
   - Backup database regularly
   - Encrypt database backups

5. **Server security**
   - Disable directory listing
   - Hide PHP version
   - Configure firewall rules
   - Monitor access logs

6. **Regular backups**
   - Backup database daily
   - Backup application files
   - Store backups securely off-site
   - Test restore procedures

## Common Vulnerabilities & Prevention

### SQL Injection
**Prevention**: Use parameterized queries and input validation
```php
// ✗ Bad
$query = "SELECT * FROM users WHERE username = '$username'";

// ✓ Good
$stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
```

### Cross-Site Scripting (XSS)
**Prevention**: Escape output and use Content Security Policy
```php
// ✓ Good
echo htmlspecialchars($user_input, ENT_QUOTES, 'UTF-8');
```

### Cross-Site Request Forgery (CSRF)
**Prevention**: Implement CSRF tokens in forms
```php
// Generate token
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

// Validate in form
if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    ErrorHandler::addError('Invalid CSRF token');
}
```

### Insecure Direct Object References (IDOR)
**Prevention**: Always validate ownership before allowing access
```php
// ✓ Good
$news = getNewsById($id);
if ($news['author_id'] !== $_SESSION['user_id']) {
    ErrorHandler::addError('Unauthorized access');
}
```

## Reporting Security Issues

If you discover a security vulnerability:
1. **Do not** publicly disclose the vulnerability
2. Email details to: security@laknews.local
3. Include: vulnerability description, steps to reproduce, impact
4. Allow 48 hours for initial response

## Resources

- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [PHP Security Guide](https://www.php.net/manual/en/security.php)
- [MySQL/MySQLi Security](https://www.php.net/manual/en/mysqlinfo.php)

## Version History

| Version | Date | Changes |
|---------|------|---------|
| 1.0.0 | 2026-03-08 | Initial security guidelines |

