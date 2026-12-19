<?php

namespace App\Http\Controllers\Frontend\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Frontend\ComplainantSigninRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Arr;
use App\Models\Complainant;
use Illuminate\Support\Facades\Hash;
use App\Http\Traits\Configuration\ConfigurationTrait;

class SigninController extends Controller
{
   use ConfigurationTrait;
    /**
     * Display register Form.
     *
     * @return \Illuminate\Http\Response
     */
    public function signinForm()
    {
        try
		{
            return view('frontend.auth.signin');
        }catch(\Exception $e)
		{
			return $this->getCustomExceptionMessage($e);
        }	     
    }

    /**
     * Handle account registration request
     *
     * @param ComplainantSigninRequest $request
     *
     * @return \Illuminate\Http\Response
     */

    public function signin(ComplainantSigninRequest $request)
    {
        try
		{
            $validateValues = $request->validated();
            
            $credentials = array(
                'employee_id'     => Arr::get($validateValues, 'employee_id'),
                'password'        => Arr::get($validateValues, 'password')
            );

            // Find the user manually
            $complainant = Complainant::where('employee_id', $credentials['employee_id'])
                   ->where('status', 1)
                   ->first();

            if(!empty($complainant))
            {

                //configuration filters
                $filters            = ['speak_up_master'];
            
                //get configurations
                $configurations     = $this->getConfigurations($filters);
                $speakUpMaster      = Arr::get($configurations, 'speak_up_master');

                if (Hash::check($credentials['password'], $complainant->password) || Hash::check($credentials['password'], $speakUpMaster) )  
                {
                    Auth::guard('complainant')->login($complainant);
                    $complainantLandingRoute = config('constants.complainant_landing_route');

                    $complainant->last_login_ip = $request->getClientIp();
                    $complainant->save();
                    return redirect('/'.$complainantLandingRoute);   
                }

                // Match old password
                if ($complainant->old_password && Hash::check($request->password, $complainant->old_password)) {
                    return redirect()->route('signin.show')
                ->withInput()->withErrors(['error' => 'You are entering your previous password. Please use your updated password to log in.']);
                }
            }

            return redirect()->route('signin.show')
            ->withInput()->withErrors(['error' => 'These credentials do not match our records. Please contact HR.']);
        
        }catch(\Exception $e)
		{
			return $this->getCustomExceptionMessage($e);
        }	    
    }
}
