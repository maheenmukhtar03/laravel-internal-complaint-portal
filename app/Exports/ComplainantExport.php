<?php

namespace App\Exports;

use App\Models\Complainant;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ComplainantExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
   public function collection()
    {
        return Complainant::select(
                'employee_id',
                'status',
                'full_name',
                'email',
                'job_title',
                'department',
                'mobile_number',
                'office_location',
                'date_of_joining'
            )
            ->get()
            ->map(function ($item) {
                return [
                    'employee_id'      => $item->employee_id,
                    'status'           => $item->status == 1 ? 'Active' : 'Inactive',
                    'full_name'        => $item->full_name,
                    'email'            => $item->email,
                    'job_title'        => $item->job_title,
                    'department'       => $item->department,
                    'mobile_number'    => $item->mobile_number,
                    'office_location'  => $item->office_location,
                    'date_of_joining'  => !empty($item->date_of_joining) ? \Carbon\Carbon::parse($item->date_of_joining)->format(config('constants.date_format')) : ''
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Employee ID',
            'Status',
            'Name',
            'Email',
            'Job Title',
            'Department',
            'Mobile',
            'Office Location',
            'Date Of Joining'
        ];
    }
}
