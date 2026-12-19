<?php

namespace App\Imports;

use App\Models\Complainant;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class ComplainantImport implements ToModel, WithStartRow
{

    public function startRow(): int
    {
        return 2; // Skip the header row (1-based index)
    }


    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
         // Check if Complainant already exists
        if (Complainant::where('employee_id', $row[2])->exists()) {
            return null; // Skip this row
        }

        return new Complainant([
            'ess_id'            => $row[0],
            'full_name'         => $row[1],
            'employee_id'       => $row[2],
            'default_company'   => $row[3],
            'status'            => $row[4],
            'password'          => $row[2], //employee_id set as a password
        ]);
    }
}
