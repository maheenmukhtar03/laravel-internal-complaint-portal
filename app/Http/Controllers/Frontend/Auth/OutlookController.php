<?php

namespace App\Http\Controllers\Frontend\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;
use App\Models\Complainant;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class OutlookController extends Controller
{
    
    protected $apiType; 
    protected $apiBaseUrl;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        ini_set('memory_limit', '4G'); // Set to the desired limit, e.g., 4 gigabytes
        ini_set('max_execution_time', 900); //15 minutes
        ini_set('max_input_time',120);
        $this->apiType              = config('constants.content_type.json');
        $this->apiBaseUrl           = env('AZURE_API_BASE_URL');
    }
    
    #redirect to Azure 
    public function redirectToAzure(Request $request)
    {
        try 
        {
            //echo env('AZURE_API_BASE_URL'); exit;
            $scopes = env('AZURE_SCOPES');
            return \Socialite::driver('microsoft')->scopes($scopes)->redirect();
        } catch (\Exception $e) {
            return $this->getCustomExceptionMessage($e);
        }
    }

    #call back from azure
    public function handleAzureCallback()
    {
        try 
        {
            $socialiteUser  = \Socialite::driver('microsoft')->stateless()->user();

            if (!empty($socialiteUser)) 
            {
                $data =
                [
                    'microsoft_id'      => Arr::get($socialiteUser->user, 'id'),
                    'full_name'         => Arr::get($socialiteUser->user, 'displayName'),
                    'email'             => Arr::get($socialiteUser->user, 'mail'),
                    'avatar'            => $this->getAvatar($socialiteUser), //Arr::get($socialiteUser->attributes, 'avatar')
                    'employee_id'       => Arr::get($socialiteUser->user, 'employeeId'),
                    'mobile_number'     => Arr::get($socialiteUser->user, 'mobilePhone'),
                    'department'        => Arr::get($socialiteUser->user, 'department'),
                    'office_location'   => Arr::get($socialiteUser->user, 'officeLocation'),
                    'job_title'         => Arr::get($socialiteUser->user, 'jobTitle'),
                ];
               
                

                $complainant = Complainant::updateOrCreate(
                    ['microsoft_id' => Arr::get($socialiteUser->user, 'id')],
                    $data
                );

                $complainantId = $complainant->id;

                $loginSuccess = Auth::guard('complainant')->loginUsingId($complainantId);

                if ($loginSuccess) {
                    return redirect()->route('complaints.create');
                } else {
                    return redirect()->route('signin.show')->withErrors(['error' => "Login failed: Complainant account not found."]);
                }

            } else 
            {
                return redirect()->route('signin.show')->withErrors(['error' => "Unable to find User. Please try again!"]);
            }
        } catch (\Exception $e) 
        {
            \Log::info("OutlookController->handleAzureCallback");
            \Log::info($e->getMessage());
            return redirect()->route('signin.show')->withErrors(['error' => "You do not have permission"]);
        }
    }

    public function getAvatar($socialiteUser=null)
    {
        $accessToken = $socialiteUser->token;

        $photoResponse = Http::withToken($accessToken)
            ->get('https://graph.microsoft.com/v1.0/me/photo/$value');

        if ($photoResponse->ok()) {
            
            $directory = public_path(config('constants.files.avatar'));
            $filename = Arr::get($socialiteUser->user, 'id').".jpg";

            // Make sure the directory exists
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true); // recursive = true
            }

            //$path = public_path($folder.$filename);
            $path = $directory.$filename;
            
            // Save the image
            file_put_contents($path, $photoResponse->body());

            // Public URL to use in HTML
            $avatarUrl = $filename;
            
        } else {
            $avatarUrl = null;
        }
        
        return $avatarUrl;
    }


}
