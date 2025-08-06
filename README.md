# 🚀 Laravel Request Logging Middleware

A comprehensive Laravel middleware solution for logging all incoming HTTP requests and their response times to an SQLite database with easy configuration management.

## 📋 **Project Overview**

This Laravel application implements a custom middleware that captures detailed information about every HTTP request made to your application, including:

- **Request details** (method, URL, headers, body)
- **Response information** (status code, response time, body)
- **User context** (IP address, user agent, session, authentication)
- **Performance metrics** (response time in milliseconds)

All data is stored in a dedicated SQLite database for efficient querying and analysis.

## ✨ **Key Features**

### 🔧 **Easy Configuration Toggle**
- **One-command enable/disable**: `php artisan request-logging:config enable/disable`
- **Environment-based configuration** via `.env` variables
- **Real-time configuration updates** without code changes
- **Multiple configuration methods** (Artisan commands, .env, config files)

### 📊 **Comprehensive Data Capture**
- **HTTP Method** (GET, POST, PUT, DELETE, etc.)
- **Request URL** and path
- **IP Address** and User Agent
- **Request/Response Bodies** (configurable)
- **Response Time** in milliseconds
- **Status Codes** and error information
- **Session Data** and User Authentication
- **Custom Headers** and metadata

### 🛡️ **Security & Performance**
- **SQLite-only logging** (as per requirements)
- **Configurable exclusions** (paths, methods, status codes)
- **Sensitive data protection** (body logging optional)
- **Performance filtering** (minimum response time thresholds)
- **Automatic cleanup** of old logs

### 🎛️ **Advanced Configuration**
- **15+ configuration options** available
- **Environment-specific** settings
- **Filtering and exclusion** rules
- **Database connection** management
- **Cleanup scheduling** and retention policies

## 🏗️ **Project Structure**

```
laravel_test/
├── app/
│   ├── Console/Commands/
│   │   ├── CleanupRequestLogs.php          # Log cleanup command
│   │   └── RequestLoggingConfig.php        # Configuration management
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── RequestLogController.php    # API endpoints for logs
│   │   ├── Middleware/
│   │   │   └── RequestLoggingMiddleware.php # Core logging middleware
│   │   └── Kernel.php                      # Middleware registration
│   └── Models/
│       └── RequestLog.php                  # Eloquent model for logs
├── config/
│   ├── request-logging.php                 # Main configuration
│   ├── request-logging.example.php         # Example configuration
│   └── database.php                        # Database connections
├── database/
│   ├── database.sqlite                     # Main application database
│   ├── logs.sqlite                         # Dedicated logs database
│   └── migrations/
│       └── create_request_logs_table.php   # Logs table schema
├── routes/
│   ├── api.php                             # API routes for log management
│   └── web.php                             # Test endpoints
├── docker/                                 # Docker configuration
├── CONFIGURATION.md                        # Detailed configuration guide
├── Dockerfile                              # Application container
├── docker-compose.yml                      # Multi-container setup
├── deploy.sh                               # Deployment script
└── README.md                               # This file
```

## 🚀 **Quick Start**

### **Prerequisites**
- PHP 8.1+ with SQLite extensions
- Composer
- Laravel 10.x
- Docker (for containerized deployment)

### **1. Clone and Setup**
```bash
# Clone the repository
git clone <repository-url>
cd laravel_test

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### **2. Database Setup**
```bash
# Create SQLite databases
touch database/database.sqlite
touch database/logs.sqlite

# Run migrations
php artisan migrate
php artisan migrate --database=sqlite_logs
```

### **3. Enable Request Logging**
```bash
# Enable logging via Artisan command
php artisan request-logging:config enable

# Start the development server
php artisan serve
```

### **4. Test the Application**
```bash
# Make test requests
curl http://localhost:8000/test
curl http://localhost:8000/slow
curl http://localhost:8000/error

# Check logs
php artisan tinker --execute="echo 'Total logs: ' . App\Models\RequestLog::count();"
```

## 📊 **API Endpoints**

### **Log Management API**
```bash
# Get all logs with pagination and filters
GET /api/logs?page=1&method=GET&status_code=200

# Get log statistics
GET /api/logs/stats

# Get specific log by ID
GET /api/logs/{id}

# Clear all logs
DELETE /api/logs/clear
```

### **Test Endpoints**
```bash
# Basic test endpoint
GET /test

# Slow endpoint (2s delay)
GET /slow

# Error endpoint (500 status)
GET /error

# POST test endpoint
POST /test
```

## 🔧 **Configuration Management**

### **Method 1: Artisan Commands (Recommended)**
```bash
# Show current configuration
php artisan request-logging:config show

# Enable/disable logging
php artisan request-logging:config enable
php artisan request-logging:config disable

# Set specific values
php artisan request-logging:config set --key=REQUEST_LOGGING_MAX_BODY_LENGTH --value=5000
```

### **Method 2: Environment Variables**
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
```

### **Method 3: Direct Config File**
```php
// config/request-logging.php
'enabled' => true,  // Set to false to disable
'log_request_body' => false,
'log_response_body' => false,
'max_body_length' => 10000,
```

## 🐳 **Docker Deployment**

### **Local Docker Setup**
```bash
# Build and start containers
docker-compose up -d

# View logs
docker-compose logs -f laravel-app

# Access application
open http://localhost:8080
```

### **Production Deployment**
```bash
# Use deployment script
./deploy.sh

# Or manual deployment
docker-compose -f docker-compose.yml up -d --build
```

### **Docker Configuration Files**
- **`Dockerfile`**: PHP-FPM with Nginx setup
- **`docker-compose.yml`**: Multi-container orchestration
- **`docker/nginx.conf`**: Nginx server configuration
- **`docker/supervisord.conf`**: Process management
- **`docker/start.sh`**: Container startup script

## 📊 **Database Schema**

### **Request Logs Table**
```sql
CREATE TABLE request_logs (
    id BIGINT PRIMARY KEY AUTOINCREMENT,
    method VARCHAR(10) NOT NULL,
    url TEXT NOT NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    response_time_ms INTEGER NOT NULL,
    status_code INTEGER NOT NULL,
    request_body TEXT NULL,
    response_body TEXT NULL,
    session_id VARCHAR(255) NULL,
    user_id BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Indexes for performance
CREATE INDEX idx_request_logs_created_at ON request_logs(created_at);
CREATE INDEX idx_request_logs_method ON request_logs(method);
CREATE INDEX idx_request_logs_status_code ON request_logs(status_code);
CREATE INDEX idx_request_logs_user_id ON request_logs(user_id);
```

## 🛠️ **Artisan Commands**

### **Configuration Management**
```bash
php artisan request-logging:config show      # Display current config
php artisan request-logging:config enable    # Enable logging
php artisan request-logging:config disable   # Disable logging
php artisan request-logging:config set       # Set specific values
```

### **Log Management**
```bash
php artisan logs:cleanup                     # Clean old logs
php artisan logs:cleanup --days=7            # Clean logs older than 7 days
```

## 📈 **Monitoring and Analysis**

### **View Logs in Database**
```bash
# Direct SQLite access
sqlite3 database/logs.sqlite

# Recent logs
SELECT * FROM request_logs ORDER BY created_at DESC LIMIT 10;

# Performance statistics
SELECT 
    COUNT(*) as total_requests,
    AVG(response_time_ms) as avg_response_time,
    MAX(response_time_ms) as max_response_time,
    COUNT(CASE WHEN status_code >= 400 THEN 1 END) as error_count
FROM request_logs;
```

### **API Statistics**
```bash
# Get overall statistics
curl http://localhost:8000/api/logs/stats

# Get logs with filters
curl "http://localhost:8000/api/logs?method=GET&status_code=200&page=1"
```


### **Useful Queries**
```sql
-- Recent requests
SELECT * FROM request_logs ORDER BY created_at DESC LIMIT 20;

-- Performance analysis
SELECT 
    method,
    COUNT(*) as count,
    AVG(response_time_ms) as avg_time,
    MAX(response_time_ms) as max_time
FROM request_logs 
GROUP BY method;

-- Error analysis
SELECT 
    status_code,
    COUNT(*) as count,
    AVG(response_time_ms) as avg_time
FROM request_logs 
WHERE status_code >= 400
GROUP BY status_code;
```

## 🛡️ **Security Considerations**

### **Production Configuration**
```env
# Disable body logging in production
REQUEST_LOGGING_REQUEST_BODY=false
REQUEST_LOGGING_RESPONSE_BODY=false

# Set minimum response time to reduce noise
REQUEST_LOGGING_MIN_RESPONSE_TIME=100

# Configure exclusions for sensitive endpoints
# Add to config/request-logging.php exclude_paths array
```

### **Data Protection**
- **No sensitive data logging** by default
- **Configurable body length limits**
- **Exclusion patterns** for sensitive endpoints
- **Automatic cleanup** of old logs

## 🎯 **Use Cases**

### **Development & Debugging**
- **Request tracing** and debugging
- **Performance monitoring** during development
- **API testing** and validation
- **Error tracking** and analysis

### **Production Monitoring**
- **Performance analytics** and optimization
- **Error rate monitoring**
- **User behavior analysis**
- **API usage statistics**

### **Security & Compliance**
- **Audit trails** for compliance
- **Security incident investigation**
- **Access pattern analysis**
- **Rate limiting validation**

## 🔧 **Troubleshooting**

### **Common Issues**

#### **SQLite Driver Not Found**
```bash
# Enable SQLite extensions in php.ini
extension=pdo_sqlite
extension=sqlite3

# Or use the provided PowerShell script
./enable_sqlite.ps1
```

#### **Logging Not Working**
```bash
# Check configuration
php artisan request-logging:config show

# Verify database connection
php artisan tinker --execute="echo 'DB connected: ' . (DB::connection('sqlite_logs')->getPdo() ? 'Yes' : 'No');"

# Check middleware registration
php artisan route:list
```

#### **Performance Issues**
```bash
# Increase minimum response time
php artisan request-logging:config set --key=REQUEST_LOGGING_MIN_RESPONSE_TIME --value=100

# Add more exclusions
# Edit config/request-logging.php exclude_paths array

# Run cleanup
php artisan logs:cleanup
```

## 📚 **Documentation**

- **[CONFIGURATION.md](CONFIGURATION.md)** - Detailed configuration guide
- **[Docker Documentation](https://docs.docker.com/)** - Container deployment
- **[Laravel Documentation](https://laravel.com/docs)** - Framework reference

## 🤝 **Contributing**

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## 📄 **License**

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🆘 **Support**

For issues and questions:
1. Check the troubleshooting section
2. Review the configuration documentation
3. Open an issue on GitHub
4. Contact the development team

---

**Built with ❤️ using Laravel Framework**
