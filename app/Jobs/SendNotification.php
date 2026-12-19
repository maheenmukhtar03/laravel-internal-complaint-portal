<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Helpers\Helper;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use App\Models\Complaint;

class SendNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $notificationParams;

    public function __construct($notificationParams=array())
    {
        $this->notificationParams = $notificationParams;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        
        $complaintId    = Arr::get($this->notificationParams, 'complaintId');
        $user           = Arr::get($this->notificationParams, 'user');
        $complainant    = Arr::get($this->notificationParams, 'complainant');

        $complaintObject = new Complaint;
        $complaintData = $complaintObject->getComplaintDataById($complaintId);
        
        //Send Email
        $this->sendNotifyViaEmail($complaintData,$user,$complainant);
    }

     public function sendNotifyViaEmail($complaintData=null, $user=null,$complainant=null)
    {
        try 
        {
            
            $name   = Arr::get($user, 'name');
            $email  = Arr::get($user, 'email');
            
            Mail::send(
                'frontend.emails.tickets.generated',
                [
                    'name'                  => $name,
                    'complaintId'           => Arr::get($complaintData, 'id'),
                    'complaintName'         => Arr::get($complainant, 'full_name'),
                    'complaintNumber'       => Arr::get($complaintData, 'complaint_num'),
                    'title'                 => Arr::get($complaintData, 'title'),
                    'complaintStatus'       => Arr::get($complaintData->complaintStatus, 'name'),
                    'app_url'               => URL::to('/'),
                ],
                function ($message) use ($email)
                {
                    $message->to(trim($email));
                    $message->subject('A new ticket has been created');
                }
            );

            return true;
            
        } catch (\Exception $e) 
        {
            \Log::error('Failed to send email: ' . $e->getMessage());
            return false;
        }

    }
}
