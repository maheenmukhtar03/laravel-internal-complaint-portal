<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintDocument;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;
use App\Http\Requests\Frontend\StoreComplaintRequest;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use App\Jobs\SendNotification as SendNotification;
use App\Http\Traits\Configuration\ConfigurationTrait;
use App\Helpers\Helper;
use App\Models\Complainant;
use App\Models\ComplaintGrievance;

class ComplaintBaseController extends Controller
{
    use ConfigurationTrait;

    protected $complainantId = 0;
    protected $userId = NULL;

    public function create(Request $request)
    {
        $this->unsetcomplaintFilesSession();

        // Also delete physical temp files
        $tempPath = storage_path('app/temp');
        if (File::exists($tempPath)) {
            foreach (File::files($tempPath) as $file) {
                File::delete($file->getRealPath());
            }
        }

        $data = array();
        $user = Auth::guard('complainant')->user();
        $categoryObject = new Category;
        $categories = $categoryObject->getAllCategories();
        $data = [
            'user' => $user,
            'categories' => $categories,
        ];
        // $data['user'] = $user;
        return $data;
    }

    public function unsetcomplaintFilesSession()
    {
        \Session::forget('complaintFiles');
    }

    public function store(StoreComplaintRequest $request)
    {
        try {
            $jsonData = [
                'status' => false,
                'message' => '',
            ];

            $validatedValues = $request->validated();
            $prefix = 'Acme';

            $complainant = Auth::guard('complainant')->user();
            $complainantId = $complainant->id;

            // Generate complaint number
            $lastComplaint = Complaint::latest('id')->first();
            $nextNumber = $lastComplaint ? ((int) last(explode('|', $lastComplaint->complaint_num)) + 1) : 1;
            $complaintNum = $prefix . '|' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

            $complaintData = Arr::only($validatedValues, [
                'category_id',
                'title',
                'description',
            ]);

            $complaintData = array_merge($complaintData, [
                'complainant_id' => $complainantId,
                'complaint_num'  => $complaintNum,
                'created_by'     => $complainantId,
            ]);

            $grievanceData = Arr::only($validatedValues, [
                'grievance_date',
                'grievance_description',
                'incident_location',
                'incident_description',
                'witness_name',
                'witness_phone',
                'witness_statement',
                'grievance_action',
                'desired_resolution',
                'urgency_level',
            ]);

            $complainantData = Arr::only($validatedValues, [
                'email',
                'mobile_number',
                'department',
                'job_title',
                'date_of_joining',
            ]);

            // Store complaint
            $complaint = Complaint::create($complaintData);

            $category = Category::find(Arr::get($validatedValues,'category_id'));

            if($category && $category->name === 'Grievances / Complaints')
            {
                $grievanceData['complaint_id'] = $complaint->id;
                $complaintGrievance = ComplaintGrievance::create($grievanceData);
            }

            $complainantExists = Complainant::find($complainantId);

            if($complainantExists)
            {
                Complainant::where(['id'=>$complainantId])->update($complainantData);
            }

            if ($complaint && $complaint->id) {
                // Handle uploaded complaint files
                $complaintFiles = session('complaintFiles', []);

                foreach ($complaintFiles as $fileData) {
                    $fileName = Arr::get($fileData, 'file');
                    $originalFile = Arr::get($fileData, 'original_file');

                    ComplaintDocument::create([
                        'complaint_id' => $complaint->id,
                        'document_name' => 'complaints',
                        'file' => $fileName,
                        'original_file' => $originalFile,
                    ]);

                    $source = Storage::disk('local')->path('temp/' . $fileName);
                    $destination = public_path('assets/uploads/complaint_documents/' . $fileName);

                    if (Storage::disk('local')->exists('temp/' . $fileName)) {
                        File::move($source, $destination);
                    }
                }

                $this->unsetcomplaintFilesSession();

                // Notify committee members
                $committeeEmails = Arr::get($this->getConfigurations(['committee_members']), 'committee_members');

                if (!empty($committeeEmails)) {
                    foreach (explode(',', $committeeEmails) as $email) {
                        $userNotificationParams = [
                            'complaintId' => $complaint->id,
                            'user' => [
                                'email' => $email,
                                'name' => Helper::getNameFromEmail($email),
                            ],
                            'complainant' => $complainant,
                        ];
                        dispatch(new SendNotification($userNotificationParams));
                        $this->queueWorker();
                    }
                }

                session()->flash('success', 'Your concern has been successfully submitted. Thank you for bringing this to our attention. We appreciate your feedback and will handle it with care and confidentiality.');
                // Return JSON with status
                return response()->json([
                    'status' => true
                ]);
                } else {
                    return response()->json([
                        'status' => false,
                        'message' => 'Failed to register the complaint. Please try again.'
                    ]);
                }

            return response()->json($jsonData);
        } catch (\Exception $e) {
            return $this->getCustomExceptionMessage($e);
        }
    }

    //Function for queue worker start and termination
    protected function queueWorker()
    {
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $artisanPath = str_replace('\\', '/', realpath(base_path('artisan')));
            $command = "start /B php " . $artisanPath . " queue:work --stop-when-empty";
            pclose(popen($command, "r"));
        } else {
            exec('php ' . base_path('artisan') . ' queue:work --stop-when-empty --daemon --timeout=60 > /dev/null 2>&1 &');
        }
    }
}
