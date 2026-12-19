<?php

namespace App\Http\Controllers\Backend;

use App\Helpers\Helper;
use App\Http\Controllers\ComplaintBaseController;
use App\Http\Requests\backend\ComplaintFollowUpRequest;
use App\Http\Requests\Frontend\StoreComplaintRequest;
use App\Models\Complainant;
use Illuminate\Http\Request;
use App\Models\Complaint;
use App\Models\ComplaintDocument;
use App\Models\ComplaintFollowUp;
use App\Models\ComplaintGrievance;
use App\Models\ComplaintStatus;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends ComplaintBaseController
{
    public function index(Request $request)
    {
        $complaints = Complaint::select('complaints.*', 'complainants.mobile_number')
            ->join('complainants', 'complaints.complainant_id', '=', 'complainants.id');

        $dashboardFilter = $request->query('dashboard_filter');

        if (!empty($dashboardFilter)) {
            $datesArray = Helper::getDateByFilterValue($dashboardFilter);
            $startDate = Arr::get($datesArray, 'startDate');
            $endDate = Arr::get($datesArray, 'endDate');
            $complaints->whereBetween('complaints.created_at', [$startDate, $endDate]);
        }

        $status = $request->input('complaint_status_id');
        $created_at_from = $request->input('created_at_from');
        $created_at_to = $request->input('created_at_to');

        if (!empty($status)) {
            $complaints->where('complaints.complaint_status_id', $status);
        }

        if ($created_at_from) {
            $from = $created_at_from . ' 00:00:00';
            $complaints->where('complaints.created_at', '>=', $from);

            if ($created_at_to) {
                $to = $created_at_to . ' 23:59:59';
                $complaints->where('complaints.created_at', '<=', $to);
            }
        }

        // Rename to match Blade view expectations
        $complaints = $complaints->orderBy('complaints.id', 'DESC')
                                ->paginate(config('constants.per_page'));

        $complaintStatusIds = ComplaintStatus::all();

        $filterData = [
            'complaint_status_id' => $status,
            'created_at_from'     => $created_at_from,
            'created_at_to'       => $created_at_to,
            'dashboardFilter'     => $dashboardFilter,
        ];

        return view('backend.complaints.index', compact(
            'complaints',
            'complaintStatusIds',
            'filterData'
        ));
    }



    public function destroy($complaintId)
    {
        $complaint = new Complaint;
        $deleted = $complaint->deleteComplaint($complaintId);

        if ($deleted) {
            return redirect()->route('complaints.index')->with('success', 'Complaint has been deleted successfully.');
        } else {
            return redirect()->back()->withErrors(['error' => "Whoops, looks like something went wrong."]);

        }

    }

    public function show($id)
    {
        $complaintObject            = new Complaint;
        $complaintDocumentObject    = new ComplaintDocument;
        $complaintGrievanceObject   = new ComplaintGrievance;
        
        $complaintData              = $complaintObject->getComplaintDataById($id);
        
        if(!empty($complaintData))
        {
            $complaintDocument          = $complaintDocumentObject->getComplaintDocumentById($id);
            $complaintGrievanceData     = $complaintGrievanceObject->getComplaintGrievanceById($id);

            $data['complaintData']          = $complaintData;
            $data['complaintDocument']      = $complaintDocument;   
            $data['complaintGrievanceData'] = $complaintGrievanceData;

            return view('backend.complaints.show')->with($data);
        }
        else
        {
            abort(404);
        }
        
    }  

    public function create(Request $request)
    {
        $roleHaveAccess = true;
        $data = parent::create($request);
        $data['roleHaveAccess']         = $roleHaveAccess;   
        $data['storeUrl']               = route('backend.complaints.store');
        $data['redirectUrl']            = route('complaints'); 
        return view('backend.complaints.create')->with($data);
    }

    public function store(StoreComplaintRequest $request)
    {
        $this->complainantId= Auth::guard('admin')->user()->id;
        return parent::store($request);
    }

    /**
     * Folow up data
     *
     * @param Complaint $complaint
     *
     * @return \Illuminate\Http\Response
     */
    public function followUp(Complaint $complaint)
    {
        $data           = array();

        $objectComplaintStatus    = new ComplaintStatus;
        $objectComplaintFollowUp  = new ComplaintFollowUp;

        $complaintId = Arr::get($complaint,'id');

        $data['complaintStatuses']       = $objectComplaintStatus->getComplaintStatuses();
        $data['complaint']               = $complaint;
        $data['complaintFollowUps']      = $objectComplaintFollowUp->getComplaintFollowUps($complaintId);
        return view('backend.complaints.follow_up')->with($data);
    }



    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ComplaintFollowUp  $complaintFollowUp
     * @return \Illuminate\Http\Response
     */
    public function followUpDestroy(Request $request)
    {
        if(Auth::user()->hasRole('admin'))
        {
            $complaintFollowUpId = (int) $request->segment(4);

            ComplaintFollowUp::where(['id'=>$complaintFollowUpId])->delete();
            return redirect()->back()->with('success', "Description Removed Successfully.");
        }
        else
        {
            return redirect()->back()
            ->withErrors("Sorry you don't have permission to remove");
        }


    }



    /**
     * comment on the specified resource.
     *
     * @param  \App\Models\Complaint  $complaint
     * @return \Illuminate\Http\Response
     */
    public function followUpSaved(ComplaintFollowUpRequest $request, Complaint $complaint){

        $validateValues         = $request->validated();

        $complaintStatusId      = Arr::get($validateValues, 'complaint_status_id');
        $description            = Arr::get($validateValues, 'description');
        $complaintId            = Arr::get($complaint, 'id');



        //Comments add
        $followUp = ComplaintFollowUp::create([
            'complaint_status_id'       => $complaintStatusId,
            'description'               => $description,
            'created_by'                => auth()->id(),
            'complaint_id'              => $complaintId,
        ]);

        //update status on job table

        $complaint->update([
            'complaint_status_id' => $complaintStatusId,
            'updated_by' => auth()->id()
        ]);
        
        return redirect()->back()->with('success', "Description Added successfully.");
    }

}
