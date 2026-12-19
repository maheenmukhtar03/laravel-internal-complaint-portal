<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Complainant;
use Illuminate\Http\Request;
use App\Helpers\Helper;
use Illuminate\Support\Arr;
use App\Http\Requests\Backend\ComplainantUpdateRequest;
use Illuminate\Support\Facades\Auth;
use App\Imports\UsersImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ComplainantImport;
use App\Exports\ComplainantExport;
use Illuminate\Support\Facades\Hash;

class ComplainantController extends Controller
{
    /**
     * Display all users
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $filterData                     = array();
        $dashboardFilter                = $request->query('dashboard_filter');
        $employeeId                     = $request->input('employee_id');
        $isChangePassword               = $request->input('is_change_password');
        $department                     = $request->input('department');
        $complainantStatus              = $request->input('complainant_status');

        $complainants = Complainant::select('*');
        //dashboardFilter [all, day ,week and etc]
        if(!empty($dashboardFilter))
        {
            $datesArray = Helper::getDateByFilterValue($dashboardFilter);

            $startDate              = Arr::get($datesArray, 'startDate');
            $endDate                = Arr::get($datesArray, 'endDate');

            $complainants->whereBetween('created_at', [$startDate, $endDate]);
        }
        // Apply filters
        $name           = $request->input('name');
        if (!empty($name)) {
            $complainants->where('complainants.full_name', 'like', '%' . $name . '%');
        }

        if (!empty($employeeId)) 
        {
            $complainants->where('complainants.employee_id', $employeeId);
        }

        if (isset($isChangePassword)) 
        {
            $complainants->where('complainants.must_change_password', $isChangePassword);
        }


        if (isset($complainantStatus)) 
        {
            $complainants->where('complainants.status', $complainantStatus);
        }

        if (isset($department)) 
        {
            $complainants->where('complainants.department', 'like', '%' . $department . '%');
        }

        $filterData = [
            'name'                => $name,
            'employee_id'         => $employeeId,
            'is_change_password'  => $isChangePassword,
            'department'          => $department,
            'complainant_status'  => $complainantStatus,
        ];

        $complainantsResult            = $complainants->withCount('complaints')->orderBy('id', 'DESC')->paginate(config('constants.per_page'));
        $data['complainants']          = $complainantsResult;
        $data['filterData']            = $filterData;

        return view('backend.complainants.index')->with($data);
    }

    /**
     * Show complainant data
     *
     * @param Complainant $Complainant
     *
     * @return \Illuminate\Http\Response
     */
    public function show(Complainant $complainant)
    {
        return view('backend.complainants.show', [
            'complainant' => $complainant
        ]);
    }

    public function destroy($complainantId)
    {
        $complainantObject = new Complainant;
        $deleted           = $complainantObject->deleteComplainant($complainantId);

        if($deleted)
        {
            return redirect()->back()->with('success', 'Complainant has been deleted successfully.');
        }
        else
        {
            return redirect()->back()->withErrors(['error' => "Whoops, looks like something went wrong."]);

        }

    }

    public function edit(Complainant $complainant)
    {
        $data['complainant_status'] = config('constants.complainant_status');
        $data['complainant']        = $complainant;

        return view('backend.complainants.edit')->with($data);
    }

    public function update(ComplainantUpdateRequest $request)
    {
        $complainantObject  = new Complainant;
        $complainantId      = $request->input('complainant_id');
        $validateValues     = $request->validated();
        $status             = Arr::get($validateValues,'status');
        $name               = Arr::get($validateValues,'full_name');
        $email              = Arr::get($validateValues,'email');
        $jobTitle           = Arr::get($validateValues,'job_title');
        $department         = Arr::get($validateValues,'department');
        $mobile             = Arr::get($validateValues,'mobile_number');
        $officeLocation     = Arr::get($validateValues,'office_location');
        $dateOfJoining      = Arr::get($validateValues,'date_of_joining');
        $password           = Arr::get($validateValues,'password');
        
        $data =
        [
            'status'            => $status,
            'full_name'         => $name,
            'email'             => $email,
            'job_title'         => $jobTitle,
            'department'        => $department,
            'mobile_number'     => $mobile,
            'office_location'   => $officeLocation,
            'date_of_joining'   => $dateOfJoining,
            'password'          => $password,
        ];

        $complainant = Complainant::where(['id'=>$complainantId])->first();
        $updated     = $complainant->update($data);

        if($updated)
        {
            return redirect()->back()->with('success', 'Complainant has been updated successfully.');
        }
        else
        {
            return redirect()->back()->withErrors(['error' => "Whoops, looks like something went wrong."]);

        }
    }

    public function importComplainantFrom()
    {
        return view('backend.imports.complainants.form');
    }


    public function importComplainant(Request $request)
    {
         $request->validate([
            'file' => 'required|mimes:xlsx,csv,xls'
        ]);

        Excel::import(new ComplainantImport, $request->file('file'));

        return back()->with('success', 'Excel file imported successfully.');
    }

    public function export()
    {
        return Excel::download(new ComplainantExport, 'complainants.xlsx');
    }
}
