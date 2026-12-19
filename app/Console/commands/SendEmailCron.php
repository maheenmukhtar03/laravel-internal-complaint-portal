<?php

namespace App\Console\Commands;

use App\Models\Complaint;
use Illuminate\Console\Command;
use App\Http\Controllers\ComplaintBaseController;
use Illuminate\Support\Facades\Log;

class SendEmailCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-email-cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command to send emails to complainants and mna/mpa';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Log::info('Cron Job Running at: ' . now());

        try {
            $query = Complaint::select('complaints.id', 'complaints.complainant_id', 'complaints.user_id', 'complaints.mpa_id')->where('is_cron_updated', 0)->orderByDesc('complaints.id')->limit(50)->get()->toArray();
            $obj = new ComplaintBaseController;
            $assignToMna = null;
            $assignToMpa = null;
            if (!empty($query)) {
                foreach ($query as $data) {
                    $complaintId = $data['id'];
                    $complainantId = $data['complainant_id'];
                    $assignToMna = $data['user_id'];
                    $assignToMpa = $data['mpa_id'];

                    try {
                        // Send email to Complainant
                        $obj->sendEmailToComplainant($complainantId, $complaintId);

                        // Send email to MNA if exists
                        if ($assignToMna != null) {
                            $obj->sendEmailToAssignedUser($complainantId, $complaintId, $assignToMna);
                        }

                        // Send email to MPA if exists
                        if ($assignToMpa != null) {
                            $obj->sendEmailToAssignedUser($complainantId, $complaintId, $assignToMpa);
                        }
                        //set status to 1
                        // Complaint::where('complaints.id', $complaintId)->update(['is_cron_updated' => 1]);
                    } catch (\Exception $e) {
                        Log::info('complaint id :'.$complaintId.' email not sent via cron: ' . $e->getMessage());
                    }
                }
            }
        } catch (\Exception $e) {
            Log::info('Cron Execution error: ' . $e->getMessage());
        }

        Log::info('Cron Job Completed: ' . now());
    }
}
