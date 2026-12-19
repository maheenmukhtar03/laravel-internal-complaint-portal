<?php

namespace App\Console;

use App\Http\Traits\Configuration\ConfigurationTrait;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Arr;

class Kernel extends ConsoleKernel
{
    use ConfigurationTrait;
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {

        $filters            = ['delete_logs_cron_interval','unresolved_tickets_cron_interval','password_change_cron_interval'];
        $configurations     = $this->getConfigurations($filters);

        $deleteLogsCronInterval = Arr::get($configurations,'delete_logs_cron_interval');
        $unresolvedTicketsCronInterval = Arr::get($configurations,'unresolved_tickets_cron_interval');
        $noPasswordChangeCronInterval  = Arr::get($configurations,'password_change_cron_interval');

        $schedule->command('tickets:remind-unresolved')->dailyAt($unresolvedTicketsCronInterval);// run daily at 06:00 am
        $schedule->command('disable:users-no-password-change-48hrs')->dailyAt($noPasswordChangeCronInterval);// or daily()
        $schedule->command('logs:delete')->dailyAt($deleteLogsCronInterval);
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
