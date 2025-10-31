<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Order;
use App\Models\Pages;
use App\Models\Setting;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Lang;
use DB;
use Yajra\DataTables\Facades\DataTables;

class DripfeedController extends Controller
{
    public function index(Request $request, $id = null) {
        $where = null;
        if ($id) {
            $where['orders.dripfeed_status'] =  $id ;
        }
        $currency = current_currency();
        $currency_symbol = $currency->currency_symbol;
        $currency_value = $currency->currency_value;

        if ($request->ajax()) {

            $user =  Auth::guard('web')->user();

            $currency = current_currency();

            $data = Order::select('*')
                ->where(ORDER_TABLE.'.website_id', WEBSITE_ID)
                ->where('client_table.website_id', WEBSITE_ID)
                ->where('client_table.client_id', $user->client_id)
                ->where(ORDER_TABLE.'.dripfeed', '2');

            $data = $data->join(CLIENT_TABLE.' as client_table', 'client_table.client_id', '=', ORDER_TABLE.'.client_id')
                ->join(SERVICES_TABLE.' as service_table', 'service_table.service_id', '=', ORDER_TABLE.'.service_id')
                ->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('charges', function($row) use ($currency_value, $currency_symbol) {
                    return change_currency_user($row->dripfeed_totalcharges);
                    // return $currency_symbol . '' . getCurrentCurrencyExchnage($row->dripfeed_totalcharges, $currency_value);
                })
                ->addColumn('dripfeed_status', function($row){
                    return Order::orderStatus($row->dripfeed_status);
                })
                ->addColumn('order_create', function($row){
                    return date("d.m.Y H:i:s", strtotime($row->order_create));
                })
                ->addColumn('dripfeed_delivery', function($row){
                    if(is_null($row->dripfeed_runs)) {
                        $row->dripfeed_runs = '';
                    }
                    return '<a href="'.route("dripfeeds.dripfeedOrders",$row->order_id).'">'.$row->dripfeed_delivery.'</a>/'.$row->dripfeed_runs;
                })
                ->addColumn('action', function($row){
                    $btn = '';
                    if( $row->dripfeed_status == "active") {
                        $btn = '<a href="javascript:void(0);" class="action-btn btn btn-sm btn-light btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions
                    <span class="svg-icon svg-icon-5 m-0">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                            </svg>
                        </span></a>';

                        $btn .= '<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">';
                            $btn .= '<div class="menu-item px-3">';
                                $btn .= '<a href="javascript:void(0);" class="menu-link px-3 update-dripfeed-status" data-id="'.$row->primary_order_id.'" data-status="dripfeed_canceled">Cancel</a>';

                                $btn .= '<a href="javascript:void(0);" class="menu-link px-3 update-dripfeed-status" data-id="'.$row->primary_order_id.'" data-status="dripfeed_completed">Complete</a>';

                                $btn .= '<a href="javascript:void(0);" class="menu-link px-3 update-dripfeed-status" data-id="'.$row->primary_order_id.'" data-status="dripfeed_canceledbalance">Cancel and refund</a>';
                            $btn .= '</div>';
                        $btn .= '</div>';
                    }
                    return $btn;
                })
                ->rawColumns(['action', 'dripfeed_delivery', 'charges', 'dripfeed_status'])
                ->make(true);
        }else{
            
            $user =  Auth::guard('web')->user();

            $currency = current_currency();

            $data = Order::select('*')
                ->where(ORDER_TABLE.'.website_id', WEBSITE_ID)
                ->where('client_table.website_id', WEBSITE_ID)
                ->where('client_table.client_id', $user->client_id)
                ->where($where)
                ->where(ORDER_TABLE.'.dripfeed', '2');

            $data = $data->join(CLIENT_TABLE.' as client_table', 'client_table.client_id', '=', ORDER_TABLE.'.client_id')
                ->join(SERVICES_TABLE.' as service_table', 'service_table.service_id', '=', ORDER_TABLE.'.service_id')
                ->get();

            foreach($data as $d){
                $d->dripfeed_totalcharges = change_currency_user($d->dripfeed_totalcharges);
            }
        }
        $pageContent = Pages::join('pages_content', 'pages_content.page_id', '=', 'pages.page_id')
        ->where('pages.page_get', "dripfeeds")
        ->where('pages_content.website_id', WEBSITE_ID)
        ->first();
        $settings = Setting::where('website_id',WEBSITE_ID)->first();
        if($settings->site_theme){
            return view($settings->site_theme.'.dripfeeds', compact('pageContent','settings','data'));
        }else{
            return view('dripfeeds',compact('pageContent','settings'));
        }
    }

    /*public function change_dripfeed_status(Request $request) {
        $postdata = $request->post();
        $order_id = $postdata['id'];
        $status = $postdata['status'];

        $dripfeed_status = '';
        if($status == 'dripfeed_canceled') { $dripfeed_status = 'canceled'; }
        if($status == 'dripfeed_completed') { $dripfeed_status = 'completed'; }
        if($status != 'dripfeed_canceledbalance') {
            if($dripfeed_status != '') {
                $order = Order::where(['primary_order_id' => $order_id, 'website_id' => WEBSITE_ID])->where('dripfeed_status', '!=', 'limit')->update(['dripfeed_status' => $dripfeed_status]);
                return response()->json(['status' => '1', 'message' => Lang::get('lang.success')]);
            }
        }
        else {
            $order = Order::select('*')
                ->where(['primary_order_id' => $order_id, ORDER_TABLE.'.website_id' => WEBSITE_ID])
                ->join(CLIENT_TABLE.' as client_table', 'client_table.client_id', '=', ORDER_TABLE.'.client_id')
                ->first();
            if(!empty($order)) {
                $price  = ($order->dripfeed_totalcharges / $order->dripfeed_runs) * ($order->dripfeed_runs - $order->dripfeed_delivery);

                $updOrder = Order::where('primary_order_id', $order->primary_order_id)->first();
                $updOrder->dripfeed_status = 'canceled';
                $updOrder->dripfeed_totalcharges = $order->dripfeed_totalcharges - $price;
                $updOrder->dripfeed_runs = $order->dripfeed_delivery;
                $updOrder->dripfeed_totalquantity = $order->dripfeed_delivery * $order->order_quantity;
                $updOrder->save();

                $user = User::where(['client_id' => $order->client_id, 'website_id' => WEBSITE_ID])->first();
                if(!empty($user)) {
                    $user->spent = $order->spent - $price;
                    $user->balance = $order->balance + $price;
                    $user->save();
                    return response()->json(['status' => '1', 'message' => Lang::get('lang.success')]);
                }
            }
        }
        return response()->json(['status' => '0', 'message' => Lang::get('lang.error')]);
    } */

    public function update_expiry_date_store(Request $request) {
        $postdata = $request->post();
        $primary_order_id = $postdata['id'];
        $expiry_date = str_replace("/","-",$postdata['expiry_date']);

        $order = Order::where(['primary_order_id' => $primary_order_id, 'website_id' => WEBSITE_ID])->where('dripfeed_status', '!=', 'limit')->first();
        if(!empty($order)) {
            $order->dripfeeds_expiry = date("Y-m-d", strtotime($expiry_date));
            $order->save();
            return response()->json(['status' => '1', 'message' => Lang::get('lang.success')]);
        }
        return response()->json(['status' => '0', 'message' => Lang::get('lang.order_not_found')]);
    }

	public function change_dripfeed_status(Request $request) {
        $postdata = $request->post();
        $order_id = $postdata['id'];
        $status = $postdata['status'];

        $dripfeed_status = '';
        if($status == 'dripfeed_canceled') { $dripfeed_status = 'canceled'; }
        if($status == 'dripfeed_completed') { $dripfeed_status = 'completed'; }
        if($status != 'dripfeed_canceledbalance') {
            if($dripfeed_status != '') {
                $order = Order::where(['primary_order_id' => $order_id, 'website_id' => WEBSITE_ID])->where('dripfeed_status', '!=', 'limit')->update(['dripfeed_status' => $dripfeed_status]);
                return response()->json(['status' => '1', 'message' => Lang::get('lang.success')]);
            }
        }
        else {
            $order = Order::select('*')
                ->where(['primary_order_id' => $order_id, ORDER_TABLE.'.website_id' => WEBSITE_ID])
                ->join(CLIENT_TABLE.' as client_table', 'client_table.client_id', '=', ORDER_TABLE.'.client_id')
                ->first();
            if(!empty($order)) {
                $price  = ($order->dripfeed_totalcharges / $order->dripfeed_runs) * ($order->dripfeed_runs - $order->dripfeed_delivery);

                $updOrder = Order::where('primary_order_id', $order->primary_order_id)->first();
                $updOrder->dripfeed_status = 'canceled';
                $updOrder->dripfeed_totalcharges = $order->dripfeed_totalcharges - $price;
                $updOrder->dripfeed_runs = $order->dripfeed_delivery;
                $updOrder->dripfeed_totalquantity = $order->dripfeed_delivery * $order->order_quantity;
                $updOrder->save();

                $user = User::where(['client_id' => $order->client_id, 'website_id' => WEBSITE_ID])->first();
                if(!empty($user)) {
                    $user->spent = $order->spent - $price;
                    $user->balance = $order->balance + $price;
                    $user->save();
                    return response()->json(['status' => '1', 'message' => Lang::get('lang.success')]);
                }
            }
        }
        return response()->json(['status' => '0', 'message' => Lang::get('lang.error')]);
    }
    
    
    public function dripfeedOrders($dripfeedId){
        $orders = Order::select('*')
                ->leftjoin('clients', 'orders.client_id', '=', 'clients.client_id')
                ->leftjoin('services', 'orders.service_id', '=', 'services.service_id')
                ->leftjoin('service_api', 'orders.order_api', '=', 'service_api.id')
                ->where('orders.website_id', WEBSITE_ID)
                ->where('orders.dripfeed', 1)
                ->where('orders.dripfeed_id',$dripfeedId)
                ->get();

        // return view('showDripfeedOrders',compact('orders'));
        $settings = Setting::where('website_id',WEBSITE_ID)->first();
        $currency_detail = current_currency();
        if($settings->site_theme){
            return view($settings->site_theme.'.showDripfeedOrders', compact('orders','settings','currency_detail'));
        }else{
            return view('showDripfeedOrders',compact('orders','settings','currency_detail'));
        }

    }
}
