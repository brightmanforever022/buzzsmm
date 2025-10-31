<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PanelOrder;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Lang;
use Exception;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Console\Command;

class ChildPanelController extends Controller
{
    public function index(Request $request) {


        $access = Session::get('access');
        $access = json_decode($access);
        // $panelDetails = PanelOrder::find(WEBSITE_ID);
        $panelDetails = null;
        try {
            if (defined('WEBSITE_ID') && WEBSITE_ID !== '') {
                $panelDetails = DB::connection('primary')->table("panel_orders")->find(WEBSITE_ID);
            }
        } catch (\Exception $e) {
            $panelDetails = null;
        }

        if(isset($access->additionals_bulk_tasks) && $access->additionals_bulk_tasks == 1 && $panelDetails && $panelDetails->type != 'child'){
        if ($request->ajax()) {

            $admin_details = null;
            try {
                if (defined('WEBSITE_ID') && WEBSITE_ID !== '') {
                    $admin_details = DB::connection('primary')->table("panel_orders")->find(WEBSITE_ID);
                }
            } catch (\Exception $e) {
                $admin_details = null;
            }
           
                // $data = User::join('aularental_laravel.panel_orders', function($join) {
                //     $join->on('aularental_laravel.panel_orders.cust_id', '=', 'clients.client_id');
                //   })->where('panel_orders.uid', $admin_details->uid)
                //   ->where('panel_orders.type', "child")
                //   ->where('clients.website_id', WEBSITE_ID)
                //   ->get();
            $data = User::on('primary') // Specify the primary connection
                ->join('panel_orders', function($join) {
                    $join->on('panel_orders.cust_id', '=', 'clients.client_id');
                })
                ->where('panel_orders.uid', $admin_details->uid)
                ->where('panel_orders.type', "child")
                ->where('clients.website_id', WEBSITE_ID)
                ->get();
            return DataTables::of($data)
                ->addColumn('ID', function($row){
                    return (!empty($row->id)) ? $row->id : '';
                })
                ->addColumn('user', function($row){
                    return (!empty($row->username)) ? $row->username : '';
                })
                ->addColumn('domain', function($row){
                    return (!empty($row->domain)) ? $row->domain : '';
                })
                ->addColumn('username', function($row){
                    return (!empty($row->username)) ? $row->username : '';
                })
                ->addColumn('password', function($row){
                    return (!empty($row->password)) ? $row->password : '';
                })
                ->addColumn('created', function($row){
                    return (!empty($row->username)) ? $row->created : '';
                })
                ->addColumn('status', function($row){
                    return (!empty($row->status)) ? $row->status : '';
                })
                ->make(true);

        }
        return view('admin.childpanels.index');
    }else{
        return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
    }

    }
}
