<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Request Logging Configuration Example
    |--------------------------------------------------------------------------
    |
    | This is an example configuration file showing all available options
    | for the request logging middleware. Copy this to your .env file
    | or modify the config/request-logging.php file directly.
    |
    */

    // =========================================================================
    // BASIC SETTINGS
    // =========================================================================

    // Enable or disable request logging globally
    'enabled' => env('REQUEST_LOGGING_ENABLED', false),

    // Log request body content (be careful with sensitive data)
    'log_request_body' => env('REQUEST_LOGGING_REQUEST_BODY', false),

    // Log response body content (be careful with sensitive data)
    'log_response_body' => env('REQUEST_LOGGING_RESPONSE_BODY', false),

    // Maximum length for request/response body content
    'max_body_length' => env('REQUEST_LOGGING_MAX_BODY_LENGTH', 10000),

    // =========================================================================
    // FILTERING SETTINGS
    // =========================================================================

    // Exclude specific paths from logging
    'exclude_paths' => [
        '/health',
        '/ping',
        '/metrics',
        '/status',
        '/favicon.ico',
    ],

    // Exclude specific HTTP methods from logging
    'exclude_methods' => [
        'OPTIONS',
        'HEAD',
    ],

    // Exclude requests with specific status codes
    'exclude_status_codes' => [
        404, // Not Found
        405, // Method Not Allowed
        408, // Request Timeout
    ],

    // Minimum response time to log (in milliseconds)
    // Set to 0 to log all requests
    'min_response_time_ms' => env('REQUEST_LOGGING_MIN_RESPONSE_TIME', 0),

    // =========================================================================
    // DATA COLLECTION SETTINGS
    // =========================================================================

    // Log user information (if authenticated)
    'log_user_info' => env('REQUEST_LOGGING_USER_INFO', true),

    // Log session information
    'log_session_info' => env('REQUEST_LOGGING_SESSION_INFO', true),

    // Log IP address
    'log_ip_address' => env('REQUEST_LOGGING_IP_ADDRESS', true),

    // Log user agent
    'log_user_agent' => env('REQUEST_LOGGING_USER_AGENT', true),

    // =========================================================================
    // DATABASE SETTINGS
    // =========================================================================

    // Database connection to use for logging
    'database_connection' => env('REQUEST_LOGGING_DB_CONNECTION', 'sqlite'),

    // Clean up old logs after specified days
    'cleanup_after_days' => env('REQUEST_LOGGING_CLEANUP_DAYS', 30),

    // =========================================================================
    // ADVANCED SETTINGS
    // =========================================================================

    // Enable debug mode for detailed logging
    'debug_mode' => env('REQUEST_LOGGING_DEBUG', false),

    // Log only specific environments (null = all environments)
    // Example: ['production', 'staging']
    'environments' => env('REQUEST_LOGGING_ENVIRONMENTS', null),

    // Rate limiting for logging (requests per minute)
    // Set to null to disable rate limiting
    'rate_limit' => env('REQUEST_LOGGING_RATE_LIMIT', null),

    // =========================================================================
    // PERFORMANCE SETTINGS
    // =========================================================================

    // Use async logging to avoid blocking responses
    'async_logging' => env('REQUEST_LOGGING_ASYNC', true),

    // Batch size for bulk logging operations
    'batch_size' => env('REQUEST_LOGGING_BATCH_SIZE', 100),

    // =========================================================================
    // SECURITY SETTINGS
    // =========================================================================

    // Mask sensitive data in request/response bodies
    'mask_sensitive_data' => env('REQUEST_LOGGING_MASK_SENSITIVE', true),

    // Sensitive fields to mask (passwords, tokens, etc.)
    'sensitive_fields' => [
        'password',
        'password_confirmation',
        'token',
        'api_key',
        'secret',
        'authorization',
        'cookie',
    ],
]; 