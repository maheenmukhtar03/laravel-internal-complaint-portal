<?php

namespace App\Exports;

use App\Models\Complaint;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Helpers\Helper;
use Illuminate\Support\Arr;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class ComplaintsReports implements FromQuery, WithHeadings, WithStrictNullComparison, WithEvents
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

        $this->complaintsQuery = (object) $complaints
            ->Join('complaint_statuses AS c_s', 'c_s.id', '=', 'complaints.complaint_status_id')
            ->Join('categories AS cat', 'cat.id', '=', 'complaints.level_one')
            // ->Join('districts AS dist','complaints.district_id ','=','dist.id')
            ->select(
                DB::raw("COALESCE(c_s.name, 'Grand') as STATUS"),
                DB::raw("COALESCE(cat.name, 'Total') as level_one"),
                DB::raw("COALESCE(COUNT(CASE WHEN district_id = 1 THEN 1 END),0) as HYDERABAD"),
                DB::raw("COALESCE(COUNT(CASE WHEN district_id = 2 THEN 1 END),0) as Korangi"),
                DB::raw("COALESCE(COUNT(CASE WHEN district_id = 3 THEN 1 END),0) as EAST"),
                DB::raw("COALESCE(COUNT(CASE WHEN district_id = 4 THEN 1 END),0) as SOUTH"),
                DB::raw("COALESCE(COUNT(CASE WHEN district_id = 5 THEN 1 END),0) as KEAMARI"),
                DB::raw("COALESCE(COUNT(CASE WHEN district_id = 6 THEN 1 END),0) as WEST"),
                DB::raw("COALESCE(COUNT(CASE WHEN district_id = 7 THEN 1 END),0) as CENTRAL"),
                // DB::raw("COUNT(*) as Total"),
                DB::raw("COALESCE(SUM(
                    CASE WHEN district_id = 1 THEN 1
                    WHEN district_id = 2 THEN 1
                    WHEN district_id = 3 THEN 1
                    WHEN district_id = 4 THEN 1
                    WHEN district_id = 5 THEN 1
                    WHEN district_id = 6 THEN 1
                    WHEN district_id = 7 THEN 1
                    ELSE 0
                    END
                ), 0
            ) as Total
        ")
            )
            ->groupBy(DB::raw('c_s.name,cat.name'))
            ->orderBy('c_s.name', 'asc');

        if (!$filtersApplied) {
            $counts = null;
            return $counts; // Return empty collection if no filters applied
        } else {
            $counts = $this->complaintsQuery;
        }
        return $counts;

    }
    public function headings(): array
    {
        return [
            'Status',
            'Level One',
            'Hyderabad',
            'Korangi',
            'East',
            'South',
            'Keamari',
            'West',
            'Central',
            'Total',
        ];
    }
    public function calculateTotal($query)
    {
        // get the query
        $result = $query->get();

        //calculate the totals via sum fucntion
        $totalComplaints = $result->sum('Total');
        $totalHyderabad = $result->sum('HYDERABAD');
        $totalKorangi = $result->sum('Korangi');
        $totalEast = $result->sum('EAST');
        $totalSouth = $result->sum('SOUTH');
        $totalKeamari = $result->sum('KEAMARI');
        $totalWest = $result->sum('WEST');
        $totalCentral = $result->sum('CENTRAL');


        // put the end result in totals variable
        $Totals = [
            'total_complaints' => $totalComplaints,
            'HYDERABAD' => $totalHyderabad,
            'Korangi' => $totalKorangi,
            'EAST' => $totalEast,
            'SOUTH' => $totalSouth,
            'KEAMARI' => $totalKeamari,
            'WEST' => $totalWest,
            'CENTRAL' => $totalCentral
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
                $sheet->setCellValue('A' . $lastRow, 'Grand');
                $sheet->setCellValue('B' . $lastRow, 'Total');
                $sheet->setCellValue('C' . $lastRow, $this->grandTotal['total_complaints']);
                $sheet->setCellValue('D' . $lastRow, $this->grandTotal['HYDERABAD']);
                $sheet->setCellValue('E' . $lastRow, $this->grandTotal['Korangi']);
                $sheet->setCellValue('F' . $lastRow, $this->grandTotal['EAST']);
                $sheet->setCellValue('G' . $lastRow, $this->grandTotal['SOUTH']);
                $sheet->setCellValue('H' . $lastRow, $this->grandTotal['KEAMARI']);
                $sheet->setCellValue('I' . $lastRow, $this->grandTotal['WEST']);
                $sheet->setCellValue('J' . $lastRow, $this->grandTotal['CENTRAL']);
            },
        ];
    }
}
