<?php

namespace App\Http\Middleware;

use App\Models\RequestLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Symfony\Component\HttpFoundation\Response;

class RequestLoggingMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if request logging is enabled
        if (!Config::get('request-logging.enabled', false)) {
            return $next($request);
        }

        // Check if request should be excluded
        if ($this->shouldExcludeRequest($request)) {
            return $next($request);
        }

        $startTime = microtime(true);

        // Capture request data
        $requestData = [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'request_body' => $this->getRequestBody($request),
            'session_id' => $request->session()->getId(),
            'user_id' => Auth::id(),
        ];

        // Process the request
        $response = $next($request);

        // Calculate response time
        $endTime = microtime(true);
        $responseTime = round(($endTime - $startTime) * 1000); // Convert to milliseconds

        // Capture response data
        $responseData = [
            'response_time_ms' => $responseTime,
            'status_code' => $response->getStatusCode(),
            'response_body' => $this->getResponseBody($response),
        ];

        // Check if response should be logged based on status code and response time
        if ($this->shouldLogResponse($responseData)) {
            // Log the request asynchronously to avoid blocking the response
            $this->logRequestAsync(array_merge($requestData, $responseData));
        }

        return $response;
    }

    /**
     * Get request body content safely.
     */
    private function getRequestBody(Request $request): ?string
    {
        if (!Config::get('request-logging.log_request_body', false)) {
            return null;
        }

        try {
            $content = $request->getContent();
            
            // Limit content length to prevent database issues
            $maxLength = Config::get('request-logging.max_body_length', 10000);
            if (strlen($content) > $maxLength) {
                $content = substr($content, 0, $maxLength) . '... [truncated]';
            }
            
            return $content;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get response body content safely.
     */
    private function getResponseBody(Response $response): ?string
    {
        if (!Config::get('request-logging.log_response_body', false)) {
            return null;
        }

        try {
            $content = $response->getContent();
            
            // Limit content length to prevent database issues
            $maxLength = Config::get('request-logging.max_body_length', 10000);
            if (strlen($content) > $maxLength) {
                $content = substr($content, 0, $maxLength) . '... [truncated]';
            }
            
            return $content;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Log request asynchronously to avoid blocking the response.
     */
    private function logRequestAsync(array $data): void
    {
        try {
            // Log synchronously for debugging
            RequestLog::create($data);
        } catch (\Exception $e) {
            // Log error but don't break the application
            \Log::error('Failed to log request: ' . $e->getMessage());
        }
    }

    /**
     * Check if the request should be excluded from logging.
     */
    private function shouldExcludeRequest(Request $request): bool
    {
        $excludePaths = Config::get('request-logging.exclude_paths', []);
        $excludeMethods = Config::get('request-logging.exclude_methods', []);

        // Check if path should be excluded
        foreach ($excludePaths as $path) {
            if (str_starts_with($request->path(), ltrim($path, '/'))) {
                return true;
            }
        }

        // Check if method should be excluded
        if (in_array($request->method(), $excludeMethods)) {
            return true;
        }

        return false;
    }

    /**
     * Check if the response should be logged based on status code and response time.
     */
    private function shouldLogResponse(array $responseData): bool
    {
        $excludeStatusCodes = Config::get('request-logging.exclude_status_codes', []);
        $minResponseTime = Config::get('request-logging.min_response_time_ms', 0);

        // Check if status code should be excluded
        if (in_array($responseData['status_code'], $excludeStatusCodes)) {
            return false;
        }

        // Check if response time meets minimum threshold
        if ($responseData['response_time_ms'] < $minResponseTime) {
            return false;
        }

        return true;
    }
}
