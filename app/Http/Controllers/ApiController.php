<?php

namespace App\Http\Controllers;

use App\Models\Complainant;
use App\Models\Complaint;
use App\Models\Slider;
use Illuminate\Http\Request;
class ApiController extends Controller
{
  public function getData(Request $request)
  {
    // Fetch data from the database (replace with your logic)
    $complainCnic = $request->get('cnic');

    

    // Handle cases where the post is not found
    if (is_null($complainCnic)) {
      return response()->json(['error' => 'Please Provide CNIC'], 404);
    }

    
    
    $complainant = Complainant::where('cnic', $complainCnic)->first();
    if(empty($complainant)){
      // return response()->json(['error' => 'Complaint Not Found Against CNIC # '.$complainCnic], 404);
      return response()->json(['error' => 'Complaint Not Found Against CNIC # <span class="inner-error">'.$complainCnic.'</span>'], 404);
    }

    $complainData = Complaint::with('complainant','newArea','provincialAssembly','nationalAssembly','ward','unionCouncil','charge','subDivision','district','city','levelThreeCategory','levelTwoCategory','levelOneCategory','complaintDocument','user','complaintPriority','complaintStatus','ComplaintFollowUps')->where(['complainant_id' => $complainant->id])->orderBy('id', 'DESC')->first();

    // Handle cases where the post is not found
    if (empty($complainData)) {
        return response()->json(['error' => 'No Complaint Found'], 404);
      }

    return response()->json($complainData);
  }

  public function getImages(){
    $slider = new Slider;
    $images = $slider->getSliderImages();
    if(empty($images)){
      // return response()->json(['error' => 'Complaint Not Found Against CNIC # '.$complainCnic], 404);
      return response()->json(['error' => 'Images Not Found !'], 404);
    }

    return response()->json($images);

  }
}