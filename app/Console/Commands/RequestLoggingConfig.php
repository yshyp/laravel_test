<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;

class RequestLoggingConfig extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'request-logging:config 
                            {action : Action to perform (show|enable|disable|set)}
                            {--key= : Configuration key to set}
                            {--value= : Value to set for the key}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Manage request logging configuration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $action = $this->argument('action');

        switch ($action) {
            case 'show':
                $this->showConfig();
                break;
            case 'enable':
                $this->enableLogging();
                break;
            case 'disable':
                $this->disableLogging();
                break;
            case 'set':
                $this->setConfig();
                break;
            default:
                $this->error("Invalid action. Use: show, enable, disable, or set");
                return Command::FAILURE;
        }

        return Command::SUCCESS;
    }

    /**
     * Show current configuration.
     */
    private function showConfig(): void
    {
        $this->info('📋 Request Logging Configuration:');
        $this->line('');

        $config = [
            'enabled' => Config::get('request-logging.enabled') ? '✅ Enabled' : '❌ Disabled',
            'log_request_body' => Config::get('request-logging.log_request_body') ? '✅ Yes' : '❌ No',
            'log_response_body' => Config::get('request-logging.log_response_body') ? '✅ Yes' : '❌ No',
            'max_body_length' => Config::get('request-logging.max_body_length') . ' characters',
            'min_response_time_ms' => Config::get('request-logging.min_response_time_ms') . 'ms',
            'cleanup_after_days' => Config::get('request-logging.cleanup_after_days') . ' days',
            'database_connection' => Config::get('request-logging.database_connection'),
            'exclude_paths' => implode(', ', Config::get('request-logging.exclude_paths')),
            'exclude_methods' => implode(', ', Config::get('request-logging.exclude_methods')),
            'exclude_status_codes' => implode(', ', Config::get('request-logging.exclude_status_codes')),
        ];

        foreach ($config as $key => $value) {
            $this->line("  <fg=cyan>{$key}:</> {$value}");
        }

        $this->line('');
        $this->info('💡 Use "php artisan request-logging:config enable" to enable logging');
        $this->info('💡 Use "php artisan request-logging:config disable" to disable logging');
    }

    /**
     * Enable request logging.
     */
    private function enableLogging(): void
    {
        $this->updateEnvFile('REQUEST_LOGGING_ENABLED', 'true');
        $this->info('✅ Request logging has been enabled!');
        $this->info('🔄 You may need to restart your application for changes to take effect.');
    }

    /**
     * Disable request logging.
     */
    private function disableLogging(): void
    {
        $this->updateEnvFile('REQUEST_LOGGING_ENABLED', 'false');
        $this->info('❌ Request logging has been disabled!');
        $this->info('🔄 You may need to restart your application for changes to take effect.');
    }

    /**
     * Set a specific configuration value.
     */
    private function setConfig(): void
    {
        $key = $this->option('key');
        $value = $this->option('value');

        if (!$key || !$value) {
            $this->error('Please provide both --key and --value options');
            $this->line('');
            $this->info('Example: php artisan request-logging:config set --key=REQUEST_LOGGING_MAX_BODY_LENGTH --value=5000');
            return;
        }

        $this->updateEnvFile($key, $value);
        $this->info("✅ Configuration updated: {$key} = {$value}");
        $this->info('🔄 You may need to restart your application for changes to take effect.');
    }

    /**
     * Update the .env file.
     */
    private function updateEnvFile(string $key, string $value): void
    {
        $envPath = base_path('.env');
        
        if (!file_exists($envPath)) {
            $this->error('.env file not found!');
            return;
        }

        $content = file_get_contents($envPath);
        
        // Check if the key already exists
        if (strpos($content, $key . '=') !== false) {
            // Update existing key
            $content = preg_replace(
                "/^{$key}=.*$/m",
                "{$key}={$value}",
                $content
            );
        } else {
            // Add new key
            $content .= "\n{$key}={$value}";
        }

        file_put_contents($envPath, $content);
    }
}
