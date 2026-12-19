<?php

namespace App\Http\Controllers\Backend;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Log;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function index(Request $request)
    {
        
        $logs = Log::query()
            ->leftJoin('users', 'users.id', '=', 'logs.user_id')      // ← join
            ->select('logs.*', 'users.name as user_name');  

        $created_at_from    = $request->input('created_at_from');
        $created_at_to      = $request->input('created_at_to');
        $user_id            = $request->input('user_id');
        $ip                 = $request->input('ip');
        $controller         = $request->input('controller');
        $method             = $request->input('method');
        $route_name         = $request->input('route_name');
        $user_name          = $request->input('user_name');
        $url                = $request->input('url');

        // Filters
        if ($user_id) {
            $logs->where('user_id', $user_id);
        }

        if ($ip) {
            $logs->where('ip', 'LIKE', "%{$ip}%");
        }

        if ($controller) {
            $logs->where('action->controller', 'LIKE', "%{$controller}%");
        }

        if ($method) {
            $logs->where('action->method', 'LIKE', "%{$method}%");
        }

        if ($route_name) {
            $logs->where('action->route_name', 'LIKE', "%{$route_name}%");
        }

        if ($url) 
        {
            $base = env('APP_URL').'/';
            $relativeUrl = str_replace($base, '', $url);
            
            $logs->where('url', 'LIKE', "%{$relativeUrl}%");
        }

        if ($created_at_from) {
            $from = $created_at_from . ' 00:00:00';
            $logs->where('logs.created_at', '>=', $from);

            if ($created_at_to) {
                $to = $created_at_to . ' 23:59:59';
                $logs->where('logs.created_at', '<=', $to);
            }
        }

        if($user_name)   
        { 
            $logs->where('users.name', 'LIKE', "%{$user_name}%"); 
        }

        $logs = $logs->orderByDesc('logs.id')
                 ->paginate(config('constants.per_page'))
                 ->withQueryString();

        $filterData = compact(
            'user_name','user_id','ip','controller','method',
            'route_name','created_at_from','created_at_to','url'
        );


        return view('backend.logs.index',compact('filterData','logs'));
    }
}
