<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Services;
use App\Models\Tickets;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Lang;

class ReportController extends Controller
{
    //
    public function index($action = "") {
        $access = Session::get('access');  
        $access = json_decode($access);

        if(isset($access->additionals_reports) && $access->additionals_reports == 1){
        $yearList = [];
        $type = '';
        if($action == '') {
            $action = 'profit';
        }
        $servicesArr = [];
        if( isset($_GET["year"]) && !empty($_GET["year"]) ) {
            $year = $_GET["year"];
        } else {
            $year = date("Y");
        }
        $services = Services::where(SERVICES_TABLE.'.website_id', WEBSITE_ID)
            ->rightJoin(CATEGORY_TABLE.' as category_table', 'category_table.category_id', '=', SERVICES_TABLE.'.category_id')
            ->leftJoin(SERVICE_API_TABLE.' as service_api_table', 'service_api_table.id', '=', SERVICES_TABLE.'.service_api')
            ->get();
        if($services->count() > 0) {
            $servicesArr    = $services->toArray();
        }
        $serviceList    = array_group_by($servicesArr, 'category_name');

        if($action == "orders" || $action == "profit" ) {
            $years = Order::selectRaw("DISTINCT(YEAR(order_create)) AS order_year")->where('website_id', WEBSITE_ID)->orderBy('order_year', 'ASC')->get();
            foreach ($years as $key) { $yearList[] = $key["order_year"]; }
        }
        else if($action == "payments") {
            $years = Payment::selectRaw("DISTINCT(YEAR(payment_create_date)) AS payment_year")->where(['website_id' => WEBSITE_ID, 'payment_status' => '3'])->orderBy('payment_year', 'ASC')->get();
            foreach ($years as $key) { $yearList[] = $key["payment_year"]; }
        }
        else if($action == "tickets") {
            $years = Tickets::selectRaw("DISTINCT(YEAR(time)) AS ticket_year")->where(['website_id' => WEBSITE_ID])->orderBy('ticket_year', 'ASC')->get();
            foreach ($years as $key) { $yearList[] = $key["ticket_year"]; }
        }
        else if($action == "api_charge" ) {
            $years = Order::selectRaw("DISTINCT(YEAR(order_create)) AS order_year")->where('website_id', WEBSITE_ID)->orderBy('order_year', 'ASC')->get();
            foreach ($years as $key) { $yearList[] = $key["order_year"]; }
        }

        $methods = PaymentMethod::get();
        if( count($yearList) == 0 ) {
            $yearList[0] = date("Y");
        }
        return view('admin.reports.index', compact('action', 'type', 'methods', 'serviceList', 'yearList', 'year'));
    }else{
        return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
    }
    }

    public function get_report_data(Request $request) {
        $postdata = $request->post();
        $services = json_decode($postdata['services'], true);
        $statuses = json_decode($postdata['statuses'], true);
        $methods = json_decode($postdata['methods'], true);
        $_POST['services'] = $services;
        $_POST['statuses'] = $statuses;
        $_POST['methods'] = $methods;
        $year = (isset($postdata['year']) && $postdata['year'] != '') ? $postdata['year'] : date('Y');
        $type = $postdata['type'];

        $action = $postdata['action'];
        $htmls = view('admin.reports.list.'.$action, compact('year', 'type', 'services', 'statuses', 'methods'))->render();
        return response()->json(['status' => 1, 'htmls' => $htmls]);
    }
}
