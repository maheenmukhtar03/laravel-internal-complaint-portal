<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComplaintGrievance extends Model
{
    use HasFactory;
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'complaint_grievance';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'complaint_id',
        'grievance_date',
        'grievance_description',
        'incident_location',
        'incident_description',
        'witness_name',
        'witness_phone',
        'witness_statement',
        'grievance_action',
        'desired_resolution',
        'urgency_level',
    ];

    function getComplaintGrievanceById($complaintId)
    {
        return self::where(['complaint_id'=>$complaintId])->first();
    }
}
