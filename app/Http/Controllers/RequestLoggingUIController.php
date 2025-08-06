<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use App\Models\RequestLog;

class RequestLoggingUIController extends Controller
{
    /**
     * Display the request logging configuration UI.
     */
    public function index()
    {
        $config = [
            'enabled' => Config::get('request-logging.enabled'),
            'log_request_body' => Config::get('request-logging.log_request_body'),
            'log_response_body' => Config::get('request-logging.log_response_body'),
            'max_body_length' => Config::get('request-logging.max_body_length'),
            'min_response_time_ms' => Config::get('request-logging.min_response_time_ms'),
            'cleanup_after_days' => Config::get('request-logging.cleanup_after_days'),
            'database_connection' => Config::get('request-logging.database_connection'),
            'exclude_paths' => implode(', ', Config::get('request-logging.exclude_paths')),
            'exclude_methods' => implode(', ', Config::get('request-logging.exclude_methods')),
            'exclude_status_codes' => implode(', ', Config::get('request-logging.exclude_status_codes')),
        ];

        $stats = [
            'total_logs' => RequestLog::count(),
            'today_logs' => RequestLog::whereDate('created_at', today())->count(),
            'avg_response_time' => RequestLog::avg('response_time_ms'),
            'error_count' => RequestLog::where('status_code', '>=', 400)->count(),
        ];

        $recentLogs = RequestLog::orderBy('created_at', 'desc')
            ->limit(10)
            ->get(['method', 'url', 'status_code', 'response_time_ms', 'created_at']);

        return view('request-logging.config', compact('config', 'stats', 'recentLogs'));
    }

    /**
     * Update the request logging configuration.
     */
    public function update(Request $request)
    {
        $request->validate([
            'enabled' => 'boolean',
            'log_request_body' => 'boolean',
            'log_response_body' => 'boolean',
            'max_body_length' => 'integer|min:100|max:100000',
            'min_response_time_ms' => 'integer|min:0|max:60000',
            'cleanup_after_days' => 'integer|min:1|max:365',
            'exclude_paths' => 'string|max:1000',
            'exclude_methods' => 'string|max:100',
            'exclude_status_codes' => 'string|max:100',
        ]);

        // Update configuration via Artisan commands
        $this->updateConfig('REQUEST_LOGGING_ENABLED', $request->enabled ? 'true' : 'false');
        $this->updateConfig('REQUEST_LOGGING_REQUEST_BODY', $request->log_request_body ? 'true' : 'false');
        $this->updateConfig('REQUEST_LOGGING_RESPONSE_BODY', $request->log_response_body ? 'true' : 'false');
        $this->updateConfig('REQUEST_LOGGING_MAX_BODY_LENGTH', $request->max_body_length);
        $this->updateConfig('REQUEST_LOGGING_MIN_RESPONSE_TIME', $request->min_response_time_ms);
        $this->updateConfig('REQUEST_LOGGING_CLEANUP_DAYS', $request->cleanup_after_days);

        // Update array-based configurations in the config file
        $this->updateArrayConfig('exclude_paths', $request->exclude_paths);
        $this->updateArrayConfig('exclude_methods', $request->exclude_methods);
        $this->updateArrayConfig('exclude_status_codes', $request->exclude_status_codes);

        return redirect()->route('request-logging.config')
            ->with('success', 'Configuration updated successfully!');
    }

    /**
     * Toggle the enabled status.
     */
    public function toggle()
    {
        $currentStatus = Config::get('request-logging.enabled');
        $newStatus = !$currentStatus;

        $this->updateConfig('REQUEST_LOGGING_ENABLED', $newStatus ? 'true' : 'false');

        $message = $newStatus ? 'Request logging enabled!' : 'Request logging disabled!';
        
        return redirect()->route('request-logging.config')
            ->with('success', $message);
    }

    /**
     * Clear all logs.
     */
    public function clearLogs()
    {
        RequestLog::truncate();

        return redirect()->route('request-logging.config')
            ->with('success', 'All logs have been cleared!');
    }

    /**
     * Run cleanup command.
     */
    public function cleanup()
    {
        Artisan::call('logs:cleanup');

        return redirect()->route('request-logging.config')
            ->with('success', 'Log cleanup completed!');
    }

    /**
     * Update environment variable in .env file.
     */
    private function updateConfig($key, $value)
    {
        $envPath = base_path('.env');
        
        if (!file_exists($envPath)) {
            return false;
        }

        $content = file_get_contents($envPath);
        
        if (strpos($content, $key . '=') !== false) {
            $content = preg_replace(
                "/^{$key}=.*$/m",
                "{$key}={$value}",
                $content
            );
        } else {
            $content .= "\n{$key}={$value}";
        }

        file_put_contents($envPath, $content);
        return true;
    }

    /**
     * Update array-based configuration in config file.
     */
    private function updateArrayConfig($key, $value)
    {
        $configPath = config_path('request-logging.php');
        $content = file_get_contents($configPath);

        // Convert comma-separated string to array
        $array = array_map('trim', explode(',', $value));
        $array = array_filter($array); // Remove empty values

        // For status codes, convert to integers
        if ($key === 'exclude_status_codes') {
            $array = array_map('intval', $array);
        }

        // Create the array string
        $arrayString = "[\n        " . implode(",\n        ", array_map(function($item) use ($key) {
            if ($key === 'exclude_status_codes') {
                return $item;
            }
            return "'" . addslashes($item) . "'";
        }, $array)) . "\n    ]";

        // Replace the array in the config file
        $pattern = "/'{$key}' => \[[^\]]*\],/s";
        $replacement = "'{$key}' => {$arrayString},";
        
        $content = preg_replace($pattern, $replacement, $content);
        
        file_put_contents($configPath, $content);
        return true;
    }
}
