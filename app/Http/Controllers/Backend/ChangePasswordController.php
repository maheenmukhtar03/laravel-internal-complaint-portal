<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\AdminChangePasswordRequest;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ChangePasswordController extends Controller
{
    public function showChangeForm()
    {
         try
		{
            return view('backend.password.change');
        }catch(\Exception $e)
		{
			return $this->getCustomExceptionMessage($e);
        }	  
    }

    /**
     * Handle account registration request
     *
     * @param AdminChangePasswordRequest $request
     *
     * @return \Illuminate\Http\Response
     */

     public function changePassword(AdminChangePasswordRequest $request)
     {
        try
        {
            $validateValues = $request->validated();

            if (!empty($validateValues))
            {
                $newPassword = Arr::get($validateValues, 'new_password');
                $input['password']   = Hash::make($newPassword);
            
                $updatedPassword = User::where(['id' => Auth::guard('web')->user()->id])->update($input);

                if($updatedPassword)
                { 
                    Auth::guard('web')->logout(); // Correct guard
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
        
        }
        catch(\Exception $e)
        {
            return $this->getCustomExceptionMessage($e);
            
        }	    
     }
}
