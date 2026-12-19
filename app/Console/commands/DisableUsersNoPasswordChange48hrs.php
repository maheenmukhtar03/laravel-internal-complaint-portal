<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Complainant;
use Carbon\Carbon;
use App\Http\Traits\Configuration\ConfigurationTrait;
use Illuminate\Support\Arr;

class DisableUsersNoPasswordChange48hrs extends Command
{
    use ConfigurationTrait;

    protected $signature    = 'disable:users-no-password-change-48hrs';

    protected $description  = 'Disable users in complainants table if password not changed within 48 hours of account creation';

    public function handle()
    {
         try
        {
            //configuration filters
            $filters            = ['disable_users_no_password_change_48hrs_cron','password_change_time_limit_hours'];
        
            //get configurations
            $configurations     = $this->getConfigurations($filters);
      
            //Check cron is enabled or not
            if(!empty($configurations['disable_users_no_password_change_48hrs_cron']))
            {      
                $numberOfHours = Arr::get($configurations, 'password_change_time_limit_hours');
                $cutoff = Carbon::now()->subHours($numberOfHours);

                $users = Complainant::where('status', 1)
                            ->whereNull('password_changed_at')
                            ->where('created_at', '<=', $cutoff)
                            ->update(['status' => 0]);

                $this->info("Disabled {$users} users who didn't change their password in {$numberOfHours}} hours.");
            }
            else
            {
                $this->info("DisableUsersNoPasswordChange48hrs =>Disable Cron");
                \Log::error('DisableUsersNoPasswordChange48hrs =>Disable Cron');
                return false;
            }

        }
        catch(\Exception $e) 
        {
            \Log::error("DisableUsersNoPasswordChange48hrs -> handle =>".$e->getMessage());
            return false;
        }

    }
}
