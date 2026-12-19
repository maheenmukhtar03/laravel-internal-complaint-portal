<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller; 
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use App\Models\Complainant;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Backend\ProfileUpdateRequest;

class ProfileController extends Controller
{
    //

    public function index(Request $request)
    {
        if(!empty(Auth::guard('web')->user()->id))
        {
            //web user id as loggedin 
            $loggedInUserId = Auth::guard('web')->user()->id;
            $userData = User::where(['id' => $loggedInUserId])->first();
        }
        else{
            //complainant user id as loggedin 
            $loggedInUserId = Auth::guard('complainant')->user()->id;
            $userData = Complainant::where(['id' => $loggedInUserId])->first();
        }
        $data = [
            'id'   => $loggedInUserId,
            'userData' => $userData
        ];
        return view('backend.profiles.index')->with($data);
    }

    public function update(ProfileUpdateRequest $request)
    {
        $validateValues = $request->validated();
        $userId = $request->input('user_id');

        // Handle profile image upload (if any)
        if ($request->hasFile('profile_image')) {
            $uploadFolderPath = config('constants.files.profile');
            $filePath = public_path($uploadFolderPath);
            $image = $request->file('profile_image');

            $newName = rand().'-'.$userId. '.' . $image->getClientOriginalExtension();
            $image->move($filePath, $newName);

            $fieldName='profile_image';
            $this->updateImage($filePath,$fieldName,$newName);

            $validateValues['profile_image'] = $newName;
        }

        $updated = User::where(['id'=>$userId])->update($validateValues);


        if($updated)
        {
            return redirect()->route('profile.index')->with('success', 'Profile has been updated successfully.');
        }
        else
        {
            return redirect()->back()->withErrors(['error' => "Whoops, looks like something went wrong."]);
        }
    }

    public function updateImage($filePath='', $fieldName='',$fieldValue=''){
        try{
            #remove old image
            $userId = Auth::guard('web')->user()->id;
            $userData = User::where('id', $userId)->first();
            $image = Arr::get($userData, $fieldName);
            $fileNameWithPath = $filePath.'/'.$image;
            $this->removeFile($fileNameWithPath);

            #update new file name
            $updated = $userData->update([$fieldName=>$fieldValue]);
            return $updated;

        }catch(\Exception $e)
        {
            return $this->getCustomExceptionMessage($e);
            
        }	
    }


     /**
     * profileImageRemove
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */

    public function removeImage(Request $request){
        
        try
		{
            $newName = '';
            $uploadFolderPath = config('constants.files.profile');
            $filePath = public_path($uploadFolderPath);
            $fieldName='profile_image';
            $updated = $this->updateImage($filePath,$fieldName,$newName);
            if($updated){
                return true;
            }else{
                return response()->json(['errors' => "Unable to remove Profile image. Please try again!"]);
            }
        }catch(\Exception $e)
        {
            return $this->getCustomExceptionMessage($e);
            
        }	
        
    }
}
