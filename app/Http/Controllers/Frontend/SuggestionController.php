<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\AddSuggestionRequest;
use App\Models\Suggestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuggestionController extends Controller
{
    public function index()
    {
        return view('frontend.suggestion.index');
    }
    
    public function addSuggestionForm()
    {
        
        return view('frontend.suggestion.create');
    }

    public function addSuggestionPerform(AddSuggestionRequest $request)
    {
        try {
            $jsonData = [
                'status' => false,
                'message' => '',
            ];
            $suggestion = $request->input('suggestion');
            $employee   = Auth::guard('complainant')->user();
            $employeeId = $employee->id;

            $data = 
            [
                'suggestion'    => $suggestion,
                'employee_id'   => $employeeId,
            ];

            $inserted = Suggestion::create($data);

            if($inserted)
            {
                session()->flash('success', 'Your suggestion has been successfully submitted.');
                // Return JSON with status
                return response()->json([
                    'status' => true
                ]);   
            }
            else 
            {
                return response()->json([
                    'status' => false,
                    'message' => 'Failed to register the complaint. Please try again.'
                ]);
            }

            return response()->json($jsonData);
        }
        catch (\Exception $e) {
            return $this->getCustomExceptionMessage($e);
        }
    }
}
