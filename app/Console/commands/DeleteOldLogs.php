<?php

namespace App\Console\Commands;

use App\Http\Traits\Configuration\ConfigurationTrait;
use Illuminate\Console\Command;
use App\Models\Log;
use Carbon\Carbon;
use Illuminate\Support\Arr;

class DeleteOldLogs extends Command
{
    use ConfigurationTrait;

    protected $signature = 'logs:delete';
    protected $description = 'Delete logs older than 15 days';

    public function handle()
    {
        $filters            = ['delete_log_days','delete_logs_cron_enable'];

        $configurations     = $this->getConfigurations($filters);

        if(!empty($configurations['delete_logs_cron_enable']))
        {
            $numberOfDays = Arr::get($configurations, 'delete_log_days');

            $cutoffDate = Carbon::now()->subDays($numberOfDays);

            $deleted = Log::where('created_at', '<', $cutoffDate)->delete();

            $this->info("✅ Deleted {$deleted} logs.");
        }
        else
        {
            error_log('Cron Disabled');
            return false;
        }
        
    }
}
