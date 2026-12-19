<?php

namespace App\Models;

use Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Request;

class Complaint extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'complaints';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'complaint_num',
        'complaint_status_id',
        'complainant_id',
        'category_id',
        'title',
        'description',
        'complainant_ip',
        'created_by'
    ];

    //relationship b/w Complaint & ComplaintStatus
    public function complaintStatus()
    {
        return $this->belongsTo(ComplaintStatus::class, 'complaint_status_id');
    }
   
    //relationship b/w Complaint & User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    //relationship b/w Complaint & created_by
    public function userBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }


    //relationship b/w Complaint & Complainant
    public function complainant()
    {
        return $this->belongsTo(Complainant::class, 'complainant_id');
    }
    //relationship b/w Complaint & complaintCategory
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    //relationship b/w Complaint & ComplaintDocument
    public function complaintDocument()
    {
        return $this->belongsTo(ComplaintDocument::class, 'id', 'complaint_id');
    }

   
    //relationship b/w Complaint & City
    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }
   
   
    #functions

    function getComplaintsByComplainantId($complainantId = 0)
    {
        $complaints = Complaint::where(['complainant_id' => $complainantId])->orderBy('id', 'DESC')->paginate(config('constants.per_page'));
        return $complaints;
    }

    function getComplaintsWithComplainant($complaintId = 0)
    {
        $complainant = Complaint::with('complainant')->where(['id' => $complaintId])->orderBy('id', 'DESC')->first();
        return $complainant->complainant;
    }

    public function deleteComplaint($complaintId)
    {
        // Find the Complaint model instance based on the ID
        // $complaint = Complaint::select('*')->where(['id' => $complaintId]);
        $complaint = Complaint::where('id', $complaintId)->first();

        // Check if the complaint exists
        if ($complaint) {
            // Soft delete the complaint
            $complaint->delete();

            return "Complaint deleted successfully.";
        } else {
            return "Complaint not found.";
        }
    }

    public function getComplaintDataById($complaintId)
    {
        $complaintData = Complaint::with(['complaintStatus'])->where(['id' => $complaintId])->first();
        return $complaintData;
    }

   
    function complaintCount($params = array())
    {

        if (!empty($params['startDate']) && !empty($params['endDate'])) 
        {
            $startDate = $params['startDate'];
            $endDate = $params['endDate'];

            $result = Complaint::whereBetween('created_at', [$startDate, $endDate]);
        } 
        if(!empty($params['customStartDate']) && !empty($params['customEndDate'])) 
        {
            $customStartDate = $params['customStartDate'];
            $customEndDate   = $params['customEndDate'];
            $result = Complaint::whereBetween('created_at', [$customStartDate, $customEndDate]);
        }
        else 
        {
            $result = Complaint::all();
        }
        return $result->count();
    }

    function complaintStatusCount($params = array())
    {
        $complaintStatusesWithCounts = ComplaintStatus::select('id','name')->withCount([
            'complaints' => function ($query) use ($params) {
                if (!empty($params['startDate']) && !empty($params['endDate'])) {
                    $startDate = $params['startDate'];
                    $endDate = $params['endDate'];
                    $query->whereBetween('created_at', [$startDate, $endDate]);
                }
                if (!empty($params['customStartDate']) && !empty($params['customEndDate'])) {
                    $customStartDate = $params['customStartDate'];
                    $customEndDate = $params['customEndDate'];
                    $query->whereBetween('created_at', [$customStartDate, $customEndDate]);
                }
            }
        ])->get();

        $statusCount = array();
        if (!empty($complaintStatusesWithCounts)) {
            foreach ($complaintStatusesWithCounts as $row) {
                $id =  Arr::get($row, 'id');
                $name = str_replace(' ', '', Arr::get($row, 'name'));
                $count = Arr::get($row, 'complaints_count');
                $statusCount[$id] = [
                    'name' => $name,
                    'count' => $count
                ];
            }
        }
        return $statusCount;
    }

    function complaintsRespectToYearAndStatus($params = array())
    {
        $result = $wherecondition = array();

        $year = Arr::get($params, 'year');

        if (Arr::get($params, 'id')) {
            $wherecondition['id'] = Arr::get($params, 'id');
        }

        if (Arr::get($params, 'complaint_status_id')) {
            $wherecondition['complaint_status_id'] = Arr::get($params, 'complaint_status_id');
        }

        $data = Complaint::select(
            DB::raw("
            count(id) as total,
            MONTH(updated_at) month
            ")
        )
            ->whereYear('updated_at', '=', $year)
            ->where($wherecondition)
            ->groupBy('month')
            ->get()->toArray();

        if (!empty($data)) {
            foreach ($data as $row) {
                $result[Arr::get($row, 'month')] = Arr::get($row, 'total');
            }
        }
        return $result;
    }

    function categoriesComplaintCount($params = [])
    {
        $categoryWiseComplaints = Category::select('id', 'name')
    ->withCount(['complaints' => function ($query) use ($params) {
        $query->when(!empty($params['startDate']) && !empty($params['endDate']), function ($query) use ($params) {
            $query->whereBetween('created_at', [$params['startDate'], $params['endDate']]);
        });
        $query->when(!empty($params['customStartDate']) && !empty($params['customEndDate']), function ($query) use ($params) {
            $query->whereBetween('created_at', [$params['customStartDate'], $params['customEndDate']]);
        });
    }])
    ->orderBy('id')
    ->get()
    ->transform(function ($category) {
        return [
            'id' => $category->id,
            'category' => $category->name,
            'total_complaints' => $category->complaints_count ?? 0,
        ];
    });

return $categoryWiseComplaints;
    }

    
}
