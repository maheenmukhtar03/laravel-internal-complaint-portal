<?php

namespace App\Exports;

use App\Models\Complaint;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use App\Helpers\Helper;
use Illuminate\Support\Arr;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class ReportsByMna implements FromQuery, WithHeadings, WithStrictNullComparison, WithColumnFormatting, WithEvents
{
    use Exportable;

    protected $request;
    protected $grandTotal = [];
    protected $complaintsQuery;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function query()
    {
        $complaints = Complaint::query();
        $filtersApplied = false;

        // Apply filters based on request input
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
            if (is_array($this->request->input('complaint_status_id'))) {
                $complaints->whereIn('complaints.complaint_status_id', $this->request->input('complaint_status_id'));
                $filtersApplied = true;
            } else {
                $explodedArray = explode(",", $this->request->input('complaint_status_id'));
                $complaints->whereIn('complaints.complaint_status_id', $explodedArray);
                $filtersApplied = true;
            }
            // $complaints->where('complaint_status_id', $this->request->input('complaint_status_id'));
            // $filtersApplied = true;
        }

        if ($this->request->filled('city_id')) {
            if (is_array($this->request->input('city_id'))) {
                $complaints->whereIn('complaints.city_id', $this->request->input('city_id'));
                $filtersApplied = true;
            } else {
                $explodedArray = explode(",", $this->request->input('city_id'));
                $complaints->whereIn('complaints.city_id', $explodedArray);
                $filtersApplied = true;
            }
            // $complaints->where('city_id', $this->request->input('city_id'));
            // $filtersApplied = true;
        }

        if ($this->request->filled('new_area_id')) {
            if (is_array($this->request->input('new_area_id'))) {
                $complaints->whereIn('complaints.new_area_id', $this->request->input('new_area_id'));
                $filtersApplied = true;
            } else {
                $explodedArray = explode(",", $this->request->input('new_area_id'));
                $complaints->whereIn('complaints.new_area_id', $explodedArray);
                $filtersApplied = true;
            }
            // $complaints->where('new_area_id', $this->request->input('new_area_id'));
            // $filtersApplied = true;
        }

        if ($this->request->filled('district_id')) {
            if (is_array($this->request->input('district_id'))) {
                $complaints->whereIn('complaints.district_id', $this->request->input('district_id'));
                $filtersApplied = true;
            } else {
                $explodedArray = explode(",", $this->request->input('district_id'));
                $complaints->whereIn('complaints.district_id', $explodedArray);
                $filtersApplied = true;
            }
            // $complaints->where('district_id', $this->request->input('district_id'));
            // $filtersApplied = true;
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
            if (is_array($this->request->input('provincial_assembly_id'))) {
                $complaints->whereIn('complaints.provincial_assembly_id', $this->request->input('provincial_assembly_id'));
                $filtersApplied = true;
            } else {
                $explodedArray = explode(",", $this->request->input('provincial_assembly_id'));
                $complaints->whereIn('complaints.provincial_assembly_id', $explodedArray);
                $filtersApplied = true;
            }
            // $complaints->where('provincial_assembly_id', $this->request->input('provincial_assembly_id'));
            // $filtersApplied = true;
        }

        if ($this->request->filled('national_assembly_id')) {
            if (is_array($this->request->input('national_assembly_id'))) {
                $complaints->whereIn('complaints.national_assembly_id', $this->request->input('national_assembly_id'));
                $filtersApplied = true;
            } else {
                $explodedArray = explode(",", $this->request->input('national_assembly_id'));
                $complaints->whereIn('complaints.national_assembly_id', $explodedArray);
                $filtersApplied = true;
            }
            // $complaints->where('national_assembly_id', $this->request->input('national_assembly_id'));
            // $filtersApplied = true;
        }

        if ($this->request->filled('mna_id')) {
            if (is_array($this->request->input('mna_id'))) {
                $complaints->whereIn('complaints.user_id', $this->request->input('mna_id'));
                $filtersApplied = true;
            } else {
                $explodedArray = explode(",", $this->request->input('mna_id'));
                $complaints->whereIn('complaints.user_id', $explodedArray);
                $filtersApplied = true;
            }
            // $complaints->where('user_id', $this->request->input('mna_id'));
            // $filtersApplied = true;
        }

        if ($this->request->filled('mpa_id')) {
            if (is_array($this->request->input('mpa_id'))) {
                $complaints->whereIn('complaints.mpa_id', $this->request->input('mpa_id'));
                $filtersApplied = true;
            } else {
                $explodedArray = explode(",", $this->request->input('mpa_id'));
                $complaints->whereIn('complaints.mpa_id', $explodedArray);
                $filtersApplied = true;
            }
            // $complaints->where('mpa_id', $this->request->input('mpa_id'));
            // $filtersApplied = true;
        }

        if ($this->request->filled('complaint_approved_id')) {
            $complaints->where('complaints.is_approved', $this->request->input('complaint_approved_id'));
            $filtersApplied = true;
        }

        $this->complaintsQuery = $complaints
            ->leftJoin('users AS usr', 'usr.id', '=', 'complaints.user_id')
            ->select(
                DB::raw("COALESCE(usr.name, 'Not Assigned') as mna"),
                DB::raw('COUNT(*) as total_complaints'),
                DB::raw('COUNT(CASE WHEN complaint_status_id = 1 THEN 1 END) AS complaint_registered'),
                DB::raw('COUNT(CASE WHEN complaint_status_id = 2 THEN 1 END) AS in_process'),
                DB::raw('COUNT(CASE WHEN complaint_status_id = 3 THEN 1 END) AS hold'),
                DB::raw('COUNT(CASE WHEN complaint_status_id = 4 THEN 1 END) AS resolved'),
                DB::raw('COUNT(CASE WHEN complaint_status_id = 5 THEN 1 END) AS closed'),
                DB::raw('COUNT(CASE WHEN complaint_status_id = 7 THEN 1 END) AS not_related'),
                DB::raw('ROUND(COUNT(CASE WHEN complaint_status_id = 1 THEN 1 END) / COUNT(*), 4) AS registered_percentage'),
                DB::raw('ROUND(COUNT(CASE WHEN complaint_status_id = 2 THEN 1 END) / COUNT(*), 4) AS in_process_percentage'),
                DB::raw('ROUND(COUNT(CASE WHEN complaint_status_id = 3 THEN 1 END) / COUNT(*), 4) AS hold_percentage'),
                DB::raw('ROUND(COUNT(CASE WHEN complaint_status_id = 4 THEN 1 END) / COUNT(*), 4) AS resolved_percentage'),
                DB::raw('ROUND(COUNT(CASE WHEN complaint_status_id = 5 THEN 1 END) / COUNT(*), 4) AS closed_percentage'),
                DB::raw('ROUND(COUNT(CASE WHEN complaint_status_id = 7 THEN 1 END) / COUNT(*), 4) AS not_related_percentage'),
            )
            ->groupBy(DB::raw('usr.name'))
            ->orderBy('usr.name', 'asc');

        if (!$filtersApplied) {
            $counts = $this->complaintsQuery;
            return $counts; // Return empty collection if no filters applied
        } else {
            $counts = $this->complaintsQuery;

            return $counts;
        }
    }
    public function headings(): array
    {
        return [
            'Level One',
            'Total Complaints',
            'Complaint Registered',
            'In Process',
            'Hold',
            'Resolved',
            'Closed',
            'Not Related',
            'Registered %',
            'In Process %',
            'Hold %',
            'Resolved %',
            'Closed %',
            'Not Related %',
        ];
    }
    public function columnFormats(): array
    {
        return [
            'I' => '0.00%',  // Format column I (Registered %) with two decimal places
            'J' => '0.00%',  // Format column J (In Process %) with two decimal places
            'K' => '0.00%',  // Format column K (Resolved %) with two decimal places
            'L' => '0.00%',
            'M' => '0.00%',
            'N' => '0.00%',
        ];
    }
    public function calculateTotal($query)
    {
        // get the query
        $result             = $query->get();

        //calculate the totals via sum fucntion
        $totalComplaints    = $result->sum('total_complaints');
        $totalRegistered    = $result->sum('complaint_registered');
        $totalInProcess     = $result->sum('in_process');
        $totalHold          = $result->sum('hold');
        $totalResolved      = $result->sum('resolved');
        $totalClosed        = $result->sum('closed');
        $totalNotRelated    = $result->sum('not_related');

        // put the end result in totals variable
        $Totals = [
            'total_complaints'                  => $totalComplaints,
            'complaint_registered'              => $totalRegistered,
            'in_process'                        => $totalInProcess,
            'hold'                              => $totalHold,
            'resolved'                          => $totalResolved,
            'closed'                            => $totalClosed,
            'not_related'                       => $totalNotRelated,
            'registered_percentage'             => round(($totalRegistered   / $totalComplaints ) * 100, 2),
            'in_process_percentage'             => round(($totalInProcess    / $totalComplaints ) * 100, 2),
            'hold_percentage'                   => round(($totalHold         / $totalComplaints ) * 100, 2),
            'resolved_percentage'               => round(($totalResolved     / $totalComplaints ) * 100, 2),
            'closed_percentage'                 => round(($totalClosed       / $totalComplaints ) * 100, 2),
            'not_related_percentage'            => round(($totalNotRelated   / $totalComplaints ) * 100, 2),
        ];

        //return totals
        return $Totals;
    }
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet;

                $results = $this->complaintsQuery;
                $this->grandTotal = $this->calculateTotal($results);

                // get last row
                $lastRow = $sheet->getHighestRow() + 1;

                // write it at the end of the row
                $sheet->setCellValue('A' . $lastRow, 'Grand Total');
                $sheet->setCellValue('B' . $lastRow, $this->grandTotal['total_complaints']);
                $sheet->setCellValue('C' . $lastRow, $this->grandTotal['complaint_registered']);
                $sheet->setCellValue('D' . $lastRow, $this->grandTotal['in_process']);
                $sheet->setCellValue('E' . $lastRow, $this->grandTotal['hold']);
                $sheet->setCellValue('F' . $lastRow, $this->grandTotal['resolved']);
                $sheet->setCellValue('G' . $lastRow, $this->grandTotal['closed']);
                $sheet->setCellValue('H' . $lastRow, $this->grandTotal['not_related']);
                $sheet->setCellValue('I' . $lastRow, $this->grandTotal['registered_percentage']  . '%');
                $sheet->setCellValue('J' . $lastRow, $this->grandTotal['in_process_percentage']  . '%');
                $sheet->setCellValue('K' . $lastRow, $this->grandTotal['hold_percentage']        . '%');
                $sheet->setCellValue('L' . $lastRow, $this->grandTotal['resolved_percentage']    . '%');
                $sheet->setCellValue('M' . $lastRow, $this->grandTotal['closed_percentage']      . '%');
                $sheet->setCellValue('N' . $lastRow, $this->grandTotal['not_related_percentage'] . '%');
            },
        ];
    }
}
