# Request Logging Configuration Guide

## 🔧 **Easy Toggle Configuration System**

The Laravel Request Logging Middleware includes a comprehensive configuration system that can be easily toggled on and off via multiple methods.

## 📋 **Configuration Methods**

### **Method 1: Environment Variables (.env file)**

Add these variables to your `.env` file:

```env
# Basic Settings
REQUEST_LOGGING_ENABLED=true
REQUEST_LOGGING_REQUEST_BODY=false
REQUEST_LOGGING_RESPONSE_BODY=false
REQUEST_LOGGING_MAX_BODY_LENGTH=10000

# Advanced Settings
REQUEST_LOGGING_MIN_RESPONSE_TIME=0
REQUEST_LOGGING_CLEANUP_DAYS=30
REQUEST_LOGGING_DB_CONNECTION=sqlite
REQUEST_LOGGING_DEBUG=false
```

### **Method 2: Artisan Commands (Recommended)**

Use the built-in configuration management commands:

```bash
# Show current configuration
php artisan request-logging:config show

# Enable request logging
php artisan request-logging:config enable

# Disable request logging
php artisan request-logging:config disable

# Set specific configuration values
php artisan request-logging:config set --key=REQUEST_LOGGING_MAX_BODY_LENGTH --value=5000
```

### **Method 3: Direct Config File Editing**

Edit `config/request-logging.php` directly:

```php
return [
    'enabled' => true,  // Set to false to disable
    'log_request_body' => false,
    'log_response_body' => false,
    'max_body_length' => 10000,
    // ... other settings
];
```

## 🎛️ **Available Configuration Options**

### **Basic Settings**
| Option | Type | Default | Description |
|--------|------|---------|-------------|
| `enabled` | boolean | `false` | Enable/disable request logging globally |
| `log_request_body` | boolean | `false` | Log request body content |
| `log_response_body` | boolean | `false` | Log response body content |
| `max_body_length` | integer | `10000` | Maximum length for body content |

### **Filtering Settings**
| Option | Type | Default | Description |
|--------|------|---------|-------------|
| `exclude_paths` | array | `['/health', '/ping', '/metrics']` | Paths to exclude from logging |
| `exclude_methods` | array | `['OPTIONS']` | HTTP methods to exclude |
| `exclude_status_codes` | array | `[404, 405]` | Status codes to exclude |
| `min_response_time_ms` | integer | `0` | Minimum response time to log |

### **Database Settings**
| Option | Type | Default | Description |
|--------|------|---------|-------------|
| `database_connection` | string | `'sqlite'` | Database connection to use |
| `cleanup_after_days` | integer | `30` | Days to keep logs before cleanup |

### **Advanced Settings**
| Option | Type | Default | Description |
|--------|------|---------|-------------|
| `log_user_info` | boolean | `true` | Log user information if authenticated |
| `log_session_info` | boolean | `true` | Log session information |
| `log_ip_address` | boolean | `true` | Log IP address |
| `log_user_agent` | boolean | `true` | Log user agent |
| `debug_mode` | boolean | `false` | Enable debug mode for detailed logging |

## 🚀 **Quick Start Examples**

### **Enable Logging for Development**
```bash
php artisan request-logging:config enable
php artisan request-logging:config set --key=REQUEST_LOGGING_DEBUG --value=true
```

### **Configure for Production**
```bash
php artisan request-logging:config set --key=REQUEST_LOGGING_REQUEST_BODY --value=false
php artisan request-logging:config set --key=REQUEST_LOGGING_RESPONSE_BODY --value=false
php artisan request-logging:config set --key=REQUEST_LOGGING_MIN_RESPONSE_TIME --value=100
```

### **Disable Logging Completely**
```bash
php artisan request-logging:config disable
```

## 📊 **Configuration Verification**

### **Check Current Settings**
```bash
php artisan request-logging:config show
```

### **Verify in Application**
```php
// In your Laravel application
if (config('request-logging.enabled')) {
    // Logging is enabled
}

// Check specific settings
$maxLength = config('request-logging.max_body_length');
$excludePaths = config('request-logging.exclude_paths');
```

## 🔄 **Environment-Specific Configuration**

### **Development Environment**
```env
REQUEST_LOGGING_ENABLED=true
REQUEST_LOGGING_DEBUG=true
REQUEST_LOGGING_REQUEST_BODY=true
REQUEST_LOGGING_RESPONSE_BODY=true
```

### **Production Environment**
```env
REQUEST_LOGGING_ENABLED=true
REQUEST_LOGGING_DEBUG=false
REQUEST_LOGGING_REQUEST_BODY=false
REQUEST_LOGGING_RESPONSE_BODY=false
REQUEST_LOGGING_MIN_RESPONSE_TIME=100
```

### **Testing Environment**
```env
REQUEST_LOGGING_ENABLED=false
```

## 🛡️ **Security Considerations**

### **Sensitive Data Protection**
- Set `log_request_body` and `log_response_body` to `false` in production
- Use `max_body_length` to limit logged content
- Configure `exclude_paths` to avoid logging sensitive endpoints

### **Performance Optimization**
- Use `min_response_time_ms` to log only slow requests
- Configure `exclude_status_codes` to avoid logging 404s
- Set appropriate `cleanup_after_days` to manage storage

## 📝 **Configuration File Structure**

The main configuration file is located at `config/request-logging.php`:

```php
<?php

return [
    // Basic Settings
    'enabled' => env('REQUEST_LOGGING_ENABLED', false),
    'log_request_body' => env('REQUEST_LOGGING_REQUEST_BODY', false),
    'log_response_body' => env('REQUEST_LOGGING_RESPONSE_BODY', false),
    'max_body_length' => env('REQUEST_LOGGING_MAX_BODY_LENGTH', 10000),

    // Filtering Settings
    'exclude_paths' => [
        '/health',
        '/ping',
        '/metrics',
    ],
    'exclude_methods' => [
        'OPTIONS',
    ],
    'exclude_status_codes' => [
        404, // Not Found
        405, // Method Not Allowed
    ],
    'min_response_time_ms' => env('REQUEST_LOGGING_MIN_RESPONSE_TIME', 0),

    // Database Settings
    'database_connection' => env('REQUEST_LOGGING_DB_CONNECTION', 'sqlite'),
    'cleanup_after_days' => env('REQUEST_LOGGING_CLEANUP_DAYS', 30),

    // Advanced Settings
    'log_user_info' => env('REQUEST_LOGGING_USER_INFO', true),
    'log_session_info' => env('REQUEST_LOGGING_SESSION_INFO', true),
    'log_ip_address' => env('REQUEST_LOGGING_IP_ADDRESS', true),
    'log_user_agent' => env('REQUEST_LOGGING_USER_AGENT', true),
    'debug_mode' => env('REQUEST_LOGGING_DEBUG', false),
];
```

## ✅ **Verification Commands**

### **Test Configuration**
```bash
# Show current configuration
php artisan request-logging:config show

# Test with a request
curl http://localhost:8000/test

# Check if logs were created
php artisan tinker --execute="echo 'Logs: ' . App\Models\RequestLog::count();"
```

### **Monitor Logs**
```bash
# View recent logs
sqlite3 database/logs.sqlite "SELECT * FROM request_logs ORDER BY created_at DESC LIMIT 5;"

# Check log statistics
sqlite3 database/logs.sqlite "SELECT COUNT(*) as total, AVG(response_time_ms) as avg_time FROM request_logs;"
```

## 🎯 **Best Practices**

1. **Use Artisan Commands** for easy configuration management
2. **Disable body logging** in production to protect sensitive data
3. **Set appropriate exclusions** to avoid logging noise
4. **Configure cleanup** to manage database size
5. **Monitor performance** impact in production environments
6. **Use environment-specific** configurations

## 🔧 **Troubleshooting**

### **Logging Not Working**
1. Check if `REQUEST_LOGGING_ENABLED=true`
2. Verify database connection
3. Check middleware is registered
4. Restart application after config changes

### **Performance Issues**
1. Increase `min_response_time_ms`
2. Add more paths to `exclude_paths`
3. Disable body logging
4. Configure cleanup schedule

### **Storage Issues**
1. Run cleanup command: `php artisan logs:cleanup`
2. Reduce `cleanup_after_days`
3. Increase exclusions to reduce log volume 