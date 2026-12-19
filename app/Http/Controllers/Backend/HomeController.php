<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Helpers\Helper;
use App\Models\Complainant;
use App\Models\Complaint;
use App\Models\ComplaintStatus;
use Illuminate\Support\Carbon;
use Illuminate\Support\Arr;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        try {
            $userObject = new User();
            $data = $params = array();
            return view('backend.home.index')->with($data);

        } catch (\Exception $e) {
            return $this->getCustomExceptionMessage($e);

        }
    }

    /**
     * Handle Graph data Request request
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */
    function getComplaintsGraphData(Request $request)
    {
        try
        {
            $dataset                        = array();
            $year                           = date('Y');

            if(!empty($request->get('year')))
            {
                $year  = $request->get('year');
            }

            $complaintObject                = new Complaint;

            #tickets
            $params['year']                 = $year;
            $complaints                     = $complaintObject->complaintsRespectToYearAndStatus($params);
            $dataset = array(
                [
                    'label'             => 'Tickets',
                    'backgroundColor'   => "#9966ff",
                    'data'              => Helper::monthDataMergeWithDefaultMonthArray($complaints)
                ],
            );

            return response()->json($dataset);
        }catch(\Exception $e)
        {
            return $this->getCustomExceptionMessage($e);

        }

    }

    /**
     * Count data Request
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */
    function getCountData(Request $request)
    {
        try
        {
            $data = $params             = array();
            $complaintObject            = new Complaint;
            $filterValue                = '';
            $complaintStatusCount       = array();
            $customStartDate            = $request->get('customStartDate');
            $customEndDate              = $request->get('customEndDate');

            //if filters are clicked 
            if(!empty($request->get('filterValue')) || (!empty($customStartDate) && !empty($customEndDate)))
            {
                $filterValue                 = $request->get('filterValue');

                if (!is_null($request->get('filterValue'))){

                    $datesArray                  = Helper::getDateByFilterValue($filterValue);

                    $startDate                   = Arr::get($datesArray, 'startDate');
                    $endDate                     = Arr::get($datesArray, 'endDate');

                    $usersCount                  = User::whereBetween('created_at', [$startDate, $endDate])->count();
                    $complainantsCount           = Complainant::whereBetween('created_at', [$startDate, $endDate])->count();

                    $params['startDate']         = $startDate;
                    $params['endDate']           = $endDate;

                }

                if(!is_null($request->get('customStartDate')) && !is_null($request->get('customEndDate')))
                {
                    $params['customStartDate']            = $request->get('customStartDate');
                    $params['customEndDate']              = $request->get('customEndDate');
                }
                
                $complaints                  = $complaintObject->complaintCount($params);
                $complaintStatusCount        = $complaintObject->complaintStatusCount($params);
            
                //fetch data category wise with respect to complaints with filter dates
                $categoryComplaintAreaWise   = $complaintObject->categoriesComplaintCount($params);
            }
            
            //default view before filters are clicked
            else
            {
                $complaints                 = $complaintObject->complaintCount($params);
                //fetch data category wise with respect to complaints
                $categoryComplaintAreaWise  = $complaintObject->categoriesComplaintCount($params);

                $complaintStatusCount       = $complaintObject->complaintStatusCount($params);
            }

            $data['complaintStatus']        = $complaintStatusCount;

            //categoryComplaintCount
            $data['categoryComplaintCount'] = $categoryComplaintAreaWise;
            //areaComplaintCount
            $data['complaints']             = $complaints;

            $data =  array_merge($data,$complaintStatusCount);

            return response()->json($data);

        }catch(\Exception $e)
        {
            return $this->getCustomExceptionMessage($e);

        }
    }

    public function getDashboardData()
    {
        // Replace with real data from your database
        return response()->json([
            'status' => [
                'labels' => ['open', 'ticket reviewed', 'action taken', 'completed'],
                'data' => [20, 10, 5, 2]
            ],
            'category' => [
                'labels' => ['complaints', 'whistleblowing', 'harassment', 'grievances'],
                'data' => [15, 8, 3, 4]
            ]
        ]);
    }
}
