<?php

namespace App\Console\Commands;

use App\Models\RequestLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;

class CleanupRequestLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'logs:cleanup {--days= : Number of days to keep logs}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up old request logs';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = $this->option('days') ?? Config::get('request-logging.cleanup_after_days', 30);
        $cutoffDate = now()->subDays($days);

        $this->info("Cleaning up request logs older than {$days} days...");

        $deletedCount = RequestLog::where('created_at', '<', $cutoffDate)->delete();

        $this->info("Deleted {$deletedCount} old request log entries.");

        return Command::SUCCESS;
    }
}
