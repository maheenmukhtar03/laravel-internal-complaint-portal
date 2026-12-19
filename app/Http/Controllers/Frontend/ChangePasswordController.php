<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Frontend\ComplainantChangePasswordRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;
use App\Models\Complainant;
use Illuminate\Support\Facades\Hash;

class ChangePasswordController extends Controller
{
    public function showChangeForm()
    {
         try
		{
            return view('frontend.password.change');
        }catch(\Exception $e)
		{
			return $this->getCustomExceptionMessage($e);
        }	  
    }


    /**
     * Handle account registration request
     *
     * @param ComplainantChangePasswordRequest $request
     *
     * @return \Illuminate\Http\Response
     */

    public function changePassword(ComplainantChangePasswordRequest $request)
    {
        try
		{
            $validateValues = $request->validated();

            if (!empty($validateValues))
            {
                $complainant        = Auth::guard('complainant')->user();
                $newPassword        = Arr::get($validateValues, 'new_password');
                
                $updated = Complainant::where('id', $complainant->id)->update([
                    'old_password'         => $complainant->password, // store old
                    'password'             => Hash::make($newPassword),
                    'must_change_password' => 0,
                    'password_changed_at'  => now(),
                ]);
                
                if($updated)
                { 
                    Auth::guard('complainant')->logout(); // Correct guard
                    return response()->json(['success' => "Password has been changed Successfully!"]);
                }
                else
                {
                    return response()->json(['errors' => "Unable to changed password. Please try again!"]);
                } 
            }
            else
            {
                return response()->json(['errors' => "Whoops, looks like something went wrong."]);
            }
        
        }catch(\Exception $e)
		{
			return $this->getCustomExceptionMessage($e);
            
        }	    
    }
}
