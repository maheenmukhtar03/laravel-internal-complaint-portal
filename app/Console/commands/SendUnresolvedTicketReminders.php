<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Complaint;
use Carbon\Carbon;
use App\Http\Traits\Configuration\ConfigurationTrait;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use App\Helpers\Helper;

class SendUnresolvedTicketReminders extends Command
{
    use ConfigurationTrait;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tickets:remind-unresolved';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send escalation email for tickets unresolved after 20 days';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        
        try
        {
            //configuration filters
            $filters            = ['tickets_unresolved_remind_cron_enable','tickets_unresolved_remind_days_from_now','supervisors'];
        
            //get configurations
            $configurations     = $this->getConfigurations($filters);
      
            //Check cron is enabled or not
            if(!empty($configurations['tickets_unresolved_remind_cron_enable']))
            {      
                $cutoffDate = Carbon::now()->subDays(20);

                $numberOfDays = Arr::get($configurations, 'tickets_unresolved_remind_days_from_now');
                    
                $date = '';
                $statusId = config('constants.complaint_status_id.open');
                $unesolvedComplaints = Complaint::where(['complaint_status_id' => $statusId])
                ->whereDate('created_at', '<=', now()->subDays($numberOfDays))
                ->whereNull('notified_at')
                ->get();

                if ($unesolvedComplaints->isNotEmpty()) 
                {
                    // Send email to escalation person
                    $emails = Arr::get($configurations, 'supervisors');
                
                    if(!empty($emails))
                    {
                        $explodedEmails = explode(',',$emails);
                    
                        foreach($explodedEmails as $email)
                        {
                            $name = Helper::getNameFromEmail($email);
                            
                            Mail::send
                            (
                                'frontend.emails.tickets.reminder',
                                [
                                    'app_url'                 => URL::to('/'),
                                    'complaints'              => $unesolvedComplaints,
                                    'name'                    => $name,

                                ],
                                function ($message) use ($email) 
                                {
                                    $message->to(trim($email));
                                    $message->subject('Unresolved Tickets Escalation Reminder');
                                }
                            );
                        }

                        //update notified_at
                        foreach ($unesolvedComplaints as $complaint)
                        {
                            $complaint->notified_at = now();
                            $complaint->save();
                        }
                    }
                }
            }
            else
            {
                \Log::error('Disable Cron');
                return false;
            }

        }
        catch(\Exception $e) 
        {
            \Log::error("SendUnresolvedTicketReminders -> handle =>".$e->getMessage());
            return false;
        }
    }
}
