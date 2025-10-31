<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\BulkTask;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Lang;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;

class BulkTaskController extends Controller
{
    public function index(Request $request) {
        $access = Session::get('access');  
        $access = json_decode($access);

        if(isset($access->additionals_bulk_tasks) && $access->additionals_bulk_tasks == 1){
        if ($request->ajax()) {
            $search = $request->search;
            $data = BulkTask::select('*')
                ->leftjoin('bulk_tasks_logs', 'bulk_tasks_logs.log_task_id', '=', 'bulk_tasks.task_id')
                ->when($search, function ($query, $search) {
                    return $query->where(function ($q) use ($search) {
                        $q->where('bulk_tasks.task_type', 'LIKE', "%$search%");
                    });
                })
                ->where('bulk_tasks.website_id', WEBSITE_ID)
                ->orderBy('bulk_tasks.task_id','DESC')
                ->get();
        
            return DataTables::of($data)
            ->addColumn('ID', function($row){
                return (!empty($row->task_id)) ? $row->task_id : '';
            })
            ->addColumn('Type', function($row){
                return (!empty($row->task_type)) ? $row->task_type : '';
            })
            ->addColumn('Executed', function($row){
               if($row->task_status == 0){
                return '<i class="fa fa-clock" aria-hidden="true"></i>';
               } else {
                return '<i class="fa fa-check" aria-hidden="true" style="color:green"></i>';
               }
            })
            ->addColumn('Result', function($row){
                return (!empty($row->task_desc)) ? $row->task_desc : 'Not Yet';
            })
            ->addColumn('ExecutedOn', function($row){
                return (!empty($row->log_date)) ? $row->log_date : 'Not Yet';
            })
            ->addColumn('Created', function($row){
                return (!empty($row->task_create_date)) ? $row->task_create_date : '';
            })
            ->rawColumns(['Executed'])
            ->make(true);

        }  
        return view('admin.bulk_tasks.index');
    }else{
        return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
    }
    }
}
