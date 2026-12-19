<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\ProfileUpdateRequest;
use App\Models\Complainant;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        if(!empty(Auth::guard('complainant')->user()->id))
        {
            $loggedInUserId = Auth::guard('complainant')->user()->id;
            $userData = Complainant::where(['id' => $loggedInUserId])->first();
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
        return view('frontend.profile.index')->with($data);
    }

    public function update(ProfileUpdateRequest $request)
    {
        $validateValues = $request->validated();
        $userId = $request->input('user_id');

        // Handle profile image upload (if any)
        if ($request->hasFile('avatar')) {
            $uploadFolderPath = config('constants.files.avatar');
            $filePath = public_path($uploadFolderPath);
            $image = $request->file('avatar');

            $newName = rand().'-'.$userId. '.' . $image->getClientOriginalExtension();
            $image->move($filePath, $newName);

            $fieldName='avatar';
            $this->updateImage($filePath,$fieldName,$newName);

            $validateValues['avatar'] = $newName;
        }

        $updated = Complainant::where(['id'=>$userId])->update($validateValues);

        if ($updated !== false) 
        {
            return redirect()->route('complainant.profile.index')->with('success', 'Profile has been updated successfully!');
        } 
        else 
        {
            return redirect()->back()->withErrors(['error' => "Whoops, looks like something went wrong."]);
        }
    }

    public function updateImage($filePath='', $fieldName='',$fieldValue=''){
        try{
            #remove old image
            $userId = Auth::guard('complainant')->user()->id;
            $userData = Complainant::where('id', $userId)->first();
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
            $uploadFolderPath = config('constants.files.avatar');
            $filePath = public_path($uploadFolderPath);
            $fieldName='avatar';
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
