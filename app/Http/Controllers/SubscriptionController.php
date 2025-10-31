<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Pages;
use App\Models\Setting;
use Illuminate\Support\Facades\Validator;
use DB;
use Yajra\DataTables\Facades\DataTables;

class SubscriptionController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request, $id = null)
    {
        $where = null;
        if ($id) {
            $where['orders.order_status'] =  $id ;
        }
		if(Auth::guard('web')->check()){

            $user =  Auth::guard('web')->user();

            $currency_detail = current_currency();
            $currency_symbol = $currency_detail->currency_symbol;
            $currency_value = $currency_detail->currency_value;

            if(empty($currency_detail->currency_value)){
                $currency_detail->currency_value = 1;
            }
            $curr=$currency_detail->currency_value;

            if ($request->ajax()) {

                $status = (!empty($request->filter_status)) ? $request->filter_status : '';

                $data = Order::join('services', 'services.service_id', '=', 'orders.service_id')
                    ->where("orders.website_id",WEBSITE_ID)
                    ->where("orders.subscriptions_type",2)
                    ->where("orders.client_id",$user->client_id)
                    ->where("orders.dripfeed",1);
                    if($status != '') {
                        $data->where('orders.order_status', $status);
                    }
                $data = $data->orderBy("orders.order_id","DESC")->get();
				
				//dd($data);

                return DataTables::of($data)

                    ->addColumn('ID', function($row){
                        return $row->order_id;
                    })
                    ->addColumn('url', function($row){
                        return $row->order_url;
                    })
                    ->addColumn('quantity', function($row){
                        return $row->subscriptions_min."-".$row->subscriptions_max;
                    })
                    ->addColumn('post', function($row){
                        return "<a href='#'>".$row->subscriptions_delivery."</a>/".$row->subscriptions_posts;
                    })
                    ->addColumn('delay', function($row){
                        return round(($row->subscriptions_delay/60),4);
                    })
                    ->addColumn('service_name', function($row){
                        return $row->service_name;
                    })
                    ->addColumn('status', function($row){
                        return $row->subscriptions_status;
                    })
                    ->addColumn('created_date', function($row){
                        $user =  Auth::guard('web')->user();
                        return date("d.m.Y H:i:s", (strtotime($row->order_create)) );
                    })
                    ->addColumn('updated_date', function($row){
                        $user =  Auth::guard('web')->user();
                        return date("d.m.Y H:i:s", (strtotime($row->last_check)) );
                    })
                    ->addColumn('expiry_date', function($row){
                        $user =  Auth::guard('web')->user();
                        return date("d.m.Y", (strtotime($row->subscriptions_expiry)) );
                    })
					->rawColumns(['post'])
                    ->make(true);


            }else{
                $status = (!empty($request->filter_status)) ? $request->filter_status : '';

                $data = Order::join('services', 'services.service_id', '=', 'orders.service_id')
                    ->where("orders.website_id",WEBSITE_ID)
                    ->where("orders.subscriptions_type",2)
                    ->where("orders.client_id",$user->client_id)
                    ->where($where)
                    ->where("orders.dripfeed",1);
                    if($status != '') {
                        $data->where('orders.order_status', $status);
                    }
                $data = $data->orderBy("orders.order_id","DESC")->get();
            }
           $pageContent = Pages::join('pages_content', 'pages_content.page_id', '=', 'pages.page_id')
            ->where('pages.page_get', "subscriptions")
            ->where('pages_content.website_id', WEBSITE_ID)
            ->first();
            $settings = Setting::where('website_id',WEBSITE_ID)->first();
            if($settings->site_theme){
           return view($settings->site_theme.'.subscriptions', compact('pageContent','settings','data'));
            }else{
           return view('subscriptions', compact('pageContent','settings'));
            }
        } else {
            return redirect('login');
        }
    }

}
