<?php

namespace App\Exports;

use App\Helpers\Helper;
use App\Models\Complaint;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Illuminate\Support\Arr;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReportByComplaintsExport implements FromQuery, WithHeadings
{
    use Exportable;

    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function query()
    {
        $complaints = Complaint::query();
        $filtersApplied = false;

        if ($this->request->filled('start_date')) {
            $complaints->where('complaints.created_at', '>=', $this->request->input('start_date'));
            $filtersApplied = true;
        }

        if ($this->request->filled('end_date')) {
            $complaints->where('complaints.created_at', '<=', $this->request->input('end_date'));
            $filtersApplied = true;
        }

        if ($this->request->filled('period')) {
            $filterValue = $this->request->input('period');
            $datesArray = Helper::getDateByFilterValue($filterValue);
            $startDate = Arr::get($datesArray, 'startDate');
            $endDate = Arr::get($datesArray, 'endDate');
            $complaints = $complaints->whereBetween('complaints.created_at', [$startDate, $endDate]);
            $filtersApplied = true;
        }

        if ($this->request->filled('cnic')) {
            $complaints->whereHas('complainant', function ($query) {
                $cnic = $this->request->input('cnic');
                $query->where('complainants.cnic', 'like', '%' . $cnic . '%')->orWhere('complaints.extras', 'like', '%' . $cnic . '%');
            });
            $filtersApplied = true;
        }

        if ($this->request->filled('mobile_number')) {
            $complaints->whereHas('complainant', function ($query) {
                $mobile_number = $this->request->input('mobile_number');
                $query->where('complainants.mobile_number', 'like', '%' . $mobile_number . '%')->orWhere('complaints.extras', 'like', '%' . $mobile_number . '%');
            });
            $filtersApplied = true;
        }

        if ($this->request->filled('level_one')) {
            if (is_array($this->request->input('level_one'))) {
                $complaints->whereIn('complaints.level_one', $this->request->input('level_one'));
                $filtersApplied = true;
            } else {
                $explodedArray = explode(",", $this->request->input('level_one'));
                $complaints->whereIn('complaints.level_one', $explodedArray);
                $filtersApplied = true;
            }
        }

        if ($this->request->filled('level_two')) {
            if (is_array($this->request->input('level_two'))) {
                $complaints->whereIn('complaints.level_two', $this->request->input('level_two'));
                $filtersApplied = true;
            } else {
                $explodedArray = explode(",", $this->request->input('level_two'));
                $complaints->whereIn('complaints.level_two', $explodedArray);
                $filtersApplied = true;
            }
        }

        if ($this->request->filled('level_three')) {
            if (is_array($this->request->input('level_three'))) {
                $complaints->whereIn('complaints.level_three', $this->request->input('level_three'));
                $filtersApplied = true;
            } else {
                $explodedArray = explode(",", $this->request->input('level_three'));
                $complaints->whereIn('complaints.level_three', $explodedArray);
                $filtersApplied = true;
            }
        }

        if ($this->request->filled('title')) {
            $complaints->where('complaints.title', $this->request->input('title'));
            $filtersApplied = true;
        }

        if ($this->request->filled('complaint_status_id')) {
            $complaints->where('complaints.complaint_status_id', $this->request->input('complaint_status_id'));
            $filtersApplied = true;
        }

        if ($this->request->filled('city_id')) {
            $complaints->where('complaints.city_id', $this->request->input('city_id'));
            $filtersApplied = true;
        }

        if ($this->request->filled('new_area_id')) {
            $complaints->where('complaints.new_area_id', $this->request->input('new_area_id'));
            $filtersApplied = true;
        }

        if ($this->request->filled('district_id')) {
            $complaints->where('complaints.district_id', $this->request->input('district_id'));
            $filtersApplied = true;
        }

        if ($this->request->filled('sub_division_id')) {
            $complaints->where('sub_division_id', $this->request->input('sub_division_id'));
            $filtersApplied = true;
        }

        if ($this->request->filled('union_council_id')) {
            $complaints->where('union_council_id', $this->request->input('union_council_id'));
            $filtersApplied = true;
        }

        if ($this->request->filled('charge_id')) {
            $complaints->where('charge_id', $this->request->input('charge_id'));
            $filtersApplied = true;
        }

        if ($this->request->filled('ward_id')) {
            $complaints->where('ward_id', $this->request->input('ward_id'));
            $filtersApplied = true;
        }

        if ($this->request->filled('provincial_assembly_id')) {
            $complaints->where('complaints.provincial_assembly_id', $this->request->input('provincial_assembly_id'));
            $filtersApplied = true;
        }

        if ($this->request->filled('national_assembly_id')) {
            $complaints->where('complaints.national_assembly_id', $this->request->input('national_assembly_id'));
            $filtersApplied = true;
        }

        if ($this->request->filled('mna_id')) {
            $complaints->where('complaints.user_id', $this->request->input('mna_id'));
            $filtersApplied = true;
        }

        if ($this->request->filled('mpa_id')) {
            $complaints->where('complaints.mpa_id', $this->request->input('mpa_id'));
            $filtersApplied = true;
        }

        if ($this->request->filled('complaint_approved_id')) {
            $complaints->where('complaints.is_approved', $this->request->input('complaint_approved_id'));
            $filtersApplied = true;
        }

        if (!$filtersApplied) {
            $complaints = collect(); // Return empty collection if no filters applied
        } else {
            $complaints
                ->leftJoin('complaint_statuses', 'complaints.complaint_status_id', '=', 'complaint_statuses.id')
                ->leftJoin('categories as level_one', 'complaints.level_one', '=', 'level_one.id')
                ->leftJoin('categories as level_two', 'complaints.level_two', '=', 'level_two.id')
                ->leftJoin('categories as level_three', 'complaints.level_three', '=', 'level_three.id')
                ->leftJoin('users', 'complaints.user_id', '=', 'users.id')
                ->leftJoin('users as mna_users', 'complaints.user_id', '=', 'mna_users.id')
                ->leftJoin('users as mpa_users', 'complaints.mpa_id', '=', 'mpa_users.id')
                ->leftJoin('cities', 'complaints.city_id', '=', 'cities.id')
                ->leftJoin('districts', 'complaints.district_id', '=', 'districts.id')
                ->leftJoin('new_areas', 'complaints.new_area_id', '=', 'new_areas.id')
                ->leftJoin('provincial_assemblies', 'complaints.provincial_assembly_id', '=', 'provincial_assemblies.id')
                ->leftJoin('national_assemblies', 'complaints.national_assembly_id', '=', 'national_assemblies.id')
                ->leftJoin('complainants', 'complaints.complainant_id', '=', 'complainants.id')
                // ->leftJoin('complaint_follow_up', 'complaint_follow_up.complaint_id', '=', 'complaints.id')
                ->select(
                    'complaints.complaint_num',
                    DB::raw('CONCAT(level_one.name, " | ", level_two.name, " | ", level_three.name) AS title'),
                    'complaints.title as shortdescription',
                    'complaints.description',
                    'complaint_statuses.name AS status',
                    'level_one.name AS level_one',
                    'level_two.name AS level_two',
                    'level_three.name AS level_three',
                    'complaints.nearby',
                    'complaints.address',
                    'mna_users.name AS assigned_to_mna',
                    'mpa_users.name AS assigned_to_mpa',
                    'complainants.full_name as complainant_name',
                    'complainants.cnic AS complainant_cnic',
                    'complainants.email AS complainant_email',
                    'complainants.mobile_number AS complainant_phone',
                    'cities.name AS city_name',
                    'districts.name AS district_name',
                    'new_areas.name AS new_area_name',
                    'provincial_assemblies.name AS provincial_assembly_name',
                    'national_assemblies.name AS national_assembly_name',
                    // DB::raw("COALESCE(complaint_follow_up.description, 'No Followup') AS followup"),
                    DB::raw("(SELECT COALESCE(description, 'No Followup')
                    FROM complaint_follow_up
                    WHERE complaint_follow_up.complaint_id = complaints.id
                    ORDER BY complaint_follow_up.created_at DESC
                    LIMIT 1) AS last_followup"),
                    'complaints.created_at'
                )
                ->orderByDesc('complaints.id');
                // die($complaints->toRawSql());
        }

        return $complaints;
    }

    public function headings(): array
    {
        return [
            'Complaint #',
            'Title',
            'Short Description',
            'Description',
            'Status',
            'Level One',
            'Level Two',
            'Level Three',
            'Nearby',
            'Address',
            'Assigned To MNA',
            'Assigned To MPA',
            'Complainant Name',
            'Complainant CNIC',
            'Complainant Email',
            'Complainant Phone Number',
            'City',
            'District',
            'New Area',
            'Provincial Assembly',
            'National Assembly',
            'Complaint Followup',
            'Created At',
        ];
    }

}
