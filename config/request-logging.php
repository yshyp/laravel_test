<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Request Logging Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the configuration options for request logging.
    | You can enable/disable logging and configure various aspects
    | of the logging behavior.
    |
    */

    // Enable or disable request logging globally
    'enabled' => env('REQUEST_LOGGING_ENABLED', false),

    // Log request body content
    'log_request_body' => env('REQUEST_LOGGING_REQUEST_BODY', false),

    // Log response body content
    'log_response_body' => env('REQUEST_LOGGING_RESPONSE_BODY', false),

    // Maximum length for request/response body content
    'max_body_length' => env('REQUEST_LOGGING_MAX_BODY_LENGTH', 10000),

    // Exclude specific paths from logging
    'exclude_paths' => [
        '/health',
        '/ping',
        '/metrics',
    ],

    // Exclude specific HTTP methods from logging
    'exclude_methods' => [
        'OPTIONS',
    ],

    // Exclude requests with specific status codes
    'exclude_status_codes' => [
        404, // Not Found
        405, // Method Not Allowed
    ],

    // Minimum response time to log (in milliseconds)
    // Set to 0 to log all requests
    'min_response_time_ms' => env('REQUEST_LOGGING_MIN_RESPONSE_TIME', 0),

    // Database connection to use for logging
    'database_connection' => env('REQUEST_LOGGING_DB_CONNECTION', 'sqlite'),

    // Clean up old logs after specified days
    'cleanup_after_days' => env('REQUEST_LOGGING_CLEANUP_DAYS', 30),

    // Log user information (if authenticated)
    'log_user_info' => env('REQUEST_LOGGING_USER_INFO', true),

    // Log session information
    'log_session_info' => env('REQUEST_LOGGING_SESSION_INFO', true),

    // Log IP address
    'log_ip_address' => env('REQUEST_LOGGING_IP_ADDRESS', true),

    // Log user agent
    'log_user_agent' => env('REQUEST_LOGGING_USER_AGENT', true),

    // Enable debug mode for detailed logging
    'debug_mode' => env('REQUEST_LOGGING_DEBUG', false),

    // Log only specific environments (null = all environments)
    'environments' => env('REQUEST_LOGGING_ENVIRONMENTS', null),

    // Rate limiting for logging (requests per minute)
    'rate_limit' => env('REQUEST_LOGGING_RATE_LIMIT', null),
]; 