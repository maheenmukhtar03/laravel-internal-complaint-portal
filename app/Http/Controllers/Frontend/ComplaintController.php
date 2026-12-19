<?php

namespace App\Http\Controllers\Frontend;

use App\Helpers\Helper;
use App\Http\Controllers\ComplaintBaseController;
use Illuminate\Http\Request;
use App\Models\Complaint;
use Illuminate\Support\Facades\Auth;
use App\Models\ComplaintFollowUp;
use App\Http\Requests\Frontend\StoreComplaintRequest;
use App\Models\ComplaintDocument;
use App\Models\ComplaintStatus;
use Illuminate\Support\Arr;

class ComplaintController extends ComplaintBaseController
{
    public function index(Request $request)
    {
        $data = array();
        $complainantId= Auth::guard('complainant')->user()->id;
        
        $complaintObject  =  new Complaint();
        $complaints = $complaintObject->getComplaintsByComplainantId($complainantId);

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

        $complaintStatusIds = ComplaintStatus::all();

        $filterData = [
            'complaint_status_id' => $status,
            'created_at_from'     => $created_at_from,
            'created_at_to'       => $created_at_to,
        ];

        return view('frontend.complainants.complaints.index', compact(
            'complaints',
            'complaintStatusIds',
            'filterData'
        ));
    }

    public function show($id)
    {
        $complaintObject            = new Complaint;
        $complaintDocumentObject    = new ComplaintDocument;
        
        $complaintData              = $complaintObject->getComplaintDataById($id);
        $complaintDocument          = $complaintDocumentObject->getComplaintDocumentById($id);

        $data['complaintData']      = $complaintData;
        $data['complaintDocument']  = $complaintDocument;

        return view('frontend.complainants.complaints.show')->with($data);
    }

    public function create(Request $request)
    {
        $roleHaveAccess = false;
        $data = parent::create($request);
        $data['roleHaveAccess']         = $roleHaveAccess;   
        $data['storeUrl']               = route('complaints.store');
        $data['redirectUrl']            = route('complaints'); 
        return view('frontend.complainants.complaints.create')->with($data);
    }
    
    public function store(StoreComplaintRequest $request)
    {
        return parent::store($request);
    }


    public function unsetcomplaintFilesSession()
    {
        \Session::forget('complaintFiles');
    }
}
