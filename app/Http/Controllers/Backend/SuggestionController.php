<?php

namespace App\Http\Controllers\Backend;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Suggestion;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class SuggestionController extends Controller
{
    public function index(Request $request)
    {
        $suggestions = Suggestion::select('suggestions.*', 'complainants.mobile_number')
            ->join('complainants', 'suggestions.employee_id', '=', 'complainants.id');

        $dashboardFilter = $request->query('dashboard_filter');

        if (!empty($dashboardFilter)) {
            $datesArray = Helper::getDateByFilterValue($dashboardFilter);
            $startDate = Arr::get($datesArray, 'startDate');
            $endDate = Arr::get($datesArray, 'endDate');
            $suggestions->whereBetween('suggestions.created_at', [$startDate, $endDate]);
        }

        $created_at_from = $request->input('created_at_from');
        $created_at_to = $request->input('created_at_to');

        if (!empty($status)) {
            $suggestions->where('suggestions.complaint_status_id', $status);
        }

        if ($created_at_from) {
            $from = $created_at_from . ' 00:00:00';
            $suggestions->where('suggestions.created_at', '>=', $from);

            if ($created_at_to) {
                $to = $created_at_to . ' 23:59:59';
                $suggestions->where('suggestions.created_at', '<=', $to);
            }
        }

        // Rename to match Blade view expectations
        $suggestions = $suggestions->orderBy('suggestions.id', 'DESC')->paginate(config('constants.per_page'));

        $filterData = [
            'created_at_from'     => $created_at_from,
            'created_at_to'       => $created_at_to,
            'dashboardFilter'     => $dashboardFilter,
        ];

        return view('backend.suggestion.index', compact(
            'suggestions',
            'filterData'
        ));
    }

    public function show($id)
    {
        $suggestionObject            = new Suggestion;
        
        $suggestionData              = $suggestionObject->getSuggestionDataById($id);
        if(!empty($suggestionData))
        {
            $data['suggestionData']      = $suggestionData;
            return view('backend.suggestion.show')->with($data);
        }
        else
        {
            abort(404);
        }
        
    }  
}
