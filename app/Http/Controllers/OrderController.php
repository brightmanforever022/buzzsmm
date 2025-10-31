<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Pages;
use App\Models\Refill;
use App\Models\ServiceApi;
use App\Models\Setting;
use App\Models\User;
use App\Models\Services;
use App\Models\ClientReport;
use Illuminate\Support\Facades\Validator;
use DB;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\DB as FacadesDB;

class OrderController extends Controller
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
            $where['orders.order_status'] = $id ;
        }
        
        $currency = current_currency();
        $currency_symbol = $currency->currency_symbol;
        $currency_value = $currency->currency_value;

        if (Auth::guard('web')->check()) {

            $user = Auth::guard('web')->user();

            $currency_detail = current_currency();
            $currency_symbol = $currency_detail->currency_symbol;
            $currency_value = $currency_detail->currency_value;

            if (empty($currency_detail->currency_value)) {
                $currency_detail->currency_value = 1;
            }

            $curr = $currency_detail->currency_value;
            $search = (!empty($request->search_query)) ? $request->search_query : '';
            $status = (!empty($id)) ? $id : '';

            FacadesDB::enableQueryLog();

            $refill_orders = Order::select('*')
                ->leftjoin('services', 'orders.service_id', '=', 'services.service_id')
                ->leftjoin('service_api', 'orders.order_api', '=', 'service_api.id')
                ->where('orders.client_id', $user->client_id)
                ->whereNotNull('refill_order_id')
                ->whereNotNull('refill_data')
                ->get()
                ->pluck('order_status', 'refill_order_id'); 
           
            $data = Order::select('*')
                ->leftjoin('services', 'orders.service_id', '=', 'services.service_id')
                ->leftjoin('service_api', 'orders.order_api', '=', 'service_api.id')
                ->where('orders.client_id', $user->client_id)
                ->where('orders.dripfeed', 1)
                ->where('orders.subscriptions_type', 1)
                ->where('orders.website_id', WEBSITE_ID)
                ->where('refill_data', null)
                ->where('refill_order_id', null)
                ->orderBy('order_id', 'DESC')
                ->when($search, function ($query, $search) use ($where) {
                    return $query->where(function ($q) use ($search, $where) {
                        $q->whereRaw('LOWER(services.service_name) LIKE ?', ['%' . strtolower($search) . '%'])
                        ->orWhereRaw('LOWER(service_api.api_name) LIKE ?', ['%' . strtolower($search) . '%'])
                        ->orWhereRaw('LOWER(orders.order_url) LIKE ?', ['%' . strtolower($search) . '%'])
                        ->orWhereRaw('LOWER(orders.order_create) LIKE ?', ['%' . strtolower($search) . '%'])
                        ->orWhereRaw('LOWER(orders.order_id) LIKE ?', ['%' . strtolower($search) . '%']);

                        if (is_numeric($search)) {
                            $q->orWhere('orders.order_id', $search);
                        }

                        $q->where($where);
                    });
                })
                ->when($status !== '', function ($query) use ($status) {
                    return $query->where('orders.order_status', $status);
                })
                ->get();

            foreach($data as $d){
                foreach ($refill_orders as $key => $value) {
                    $refill_auto_order = Refill::where('refill_order_id', $d->order_id)->latest('refill_created')->first();
                    if(isset($refill_auto_order) && $refill_auto_order->refill_mode == "paid_order"){
                        if($d->order_id == $key){
                            if($value == "pending"){
                                $d->order_status = "refill pending";
                            }elseif($value == "completed"){
                                $d->order_status = "completed";
                            }
                            $d->save();
                        }
                    }
                }
                $d->order_charge = change_currency_user($d->order_charge);
            }

            if ($request->ajax()) {
                $status = (!empty($request->filter_status)) ? $request->filter_status : '';
                $data = Order::select('*')
                    ->leftjoin('services', 'orders.service_id', '=', 'services.service_id')
                    ->leftjoin('service_api', 'orders.order_api', '=', 'service_api.id')
                    ->where('orders.client_id', $user->client_id)
                    ->where('orders.dripfeed', 1)
                    ->where('orders.subscriptions_type', 1)
                    ->where('orders.website_id', WEBSITE_ID)
                    ->where('refill_data', null)
                    ->where('refill_order_id', null)
                    ->when($search, function ($query, $search) use ($where) {
                        return $query->where(function ($q) use ($search, $where) {
                            $q->whereRaw('LOWER(services.service_name) LIKE ?', ['%' . strtolower($search) . '%'])
                            ->orWhereRaw('LOWER(service_api.api_name) LIKE ?', ['%' . strtolower($search) . '%'])
                            ->orWhereRaw('LOWER(orders.order_url) LIKE ?', ['%' . strtolower($search) . '%'])
                            ->orWhereRaw('LOWER(orders.order_create) LIKE ?', ['%' . strtolower($search) . '%'])
                            ->orWhereRaw('LOWER(orders.order_id) LIKE ?', ['%' . strtolower($search) . '%']);

                            if (is_numeric($search)) {
                                $q->orWhere('orders.order_id', $search);
                            }

                            $q->where($where);
                        });
                    })
                    ->when($status !== '', function ($query) use ($status) {
                        return $query->where('orders.order_status', $status);
                    })
                    ->where($where);

                $data = $data->orderBy('order_id', 'DESC')->get();

                foreach($data as $d){
                    $d->order_charge = change_currency_user($d->order_charge);
                }

                return DataTables::of($data)
                    ->addColumn('ID', function ($row) {
                        return $row->order_id;
                    })
                    ->addColumn('created_at', function ($row) {
                        return $row->created_at;
                    })
                    ->addColumn('url', function ($row) {
                        return $row->order_url;
                    })
                    ->addColumn('charge', function ($row) use ($currency_value, $currency_symbol) {
                        return $row->order_charge;
                    })
                    ->addColumn('start_count', function ($row) {
                        return $row->order_start;
                    })
                    ->addColumn('quantity', function ($row) {
                        return $row->order_quantity;
                    })
                    ->addColumn('service_name', function ($row) {
                        return $row->service_name;
                    })
                    ->addColumn('status', function ($row) {
                        return ucwords(strtolower($row->order_status));
                    })
                    ->addColumn('remains', function ($row) {
                        return $row->remains;
                    })
                    ->addColumn('LiveCount', function ($row) {
                        return '<span id="count_' . $row->order_id . '"></span><a href="javascript:void(0);" data-id="' . $row->order_id . '" data-name="' . $row->service_name . '" data-url="' . $row->order_url . '" class="sync_count"><span id="sync_icon_' . $row->order_id . '" data-toggle="tooltip" title="Sync" class="fas fa-sync-alt animate__animated animate__bounceIn"></span></a>';
                    })
                    ->addColumn('refill', function ($row) {

                        $html = "";
                        $error = "";
                        if ($row->is_refill == "completed") {

                        }elseif ($row->order_status == "completed") {
                            $refill_24h = true;
                            $refill_count = 0;
                            if ($row->service_refill == 1) {

                                $to = Carbon::createFromFormat('Y-m-d H:s:i', date('Y-m-d H:i:s'));

                                $from = Carbon::createFromFormat('Y-m-d H:s:i', $row->order_create);
                                $diff_in_hours = $to->diffInHours($from);

                                // $from = strtotime($row->order_create);
                                // $diff_in_hours = time() - $from; 


                                if ($diff_in_hours >= 24) {
                                    $refill_24h = true;
                                    $refill_count = 0;

                                    $refill_count = Refill::where("refill_order_id", $row->order_id)
                                        ->where("website_id", WEBSITE_ID)
                                        ->whereIn("refill_status", ["pending", "awaiting", "in progress"])
                                        ->get()->count();
                                } else {
                                    $refill_count = 0;
                                    $refill_24h = false;
                                }
                            }

                            if ($refill_24h == true) {
                                if ($refill_count == 0) {
                                    $error .= "true all";
                                    $html = '<form method="POST" action="' . route('orders.refillBtn') . '"><input name="order_id" type="hidden" value="' . $row->order_id . '"><input name="type" type="hidden" value="refill"><button class="btn btn-success btn-sm" type="submit">Refill</button></form>';
                                } else {
                                    $error = "refill false";
                                    $html = '<button title="' . $error . '" class="btn btn-success btn-sm disabled" disabled>Refill</button>';
                                }
                            } else {
                                $error = "time false";
                                $html = '<button title="' . $error . '" class="btn btn-success btn-sm disabled" disabled>Refill</button>';
                            }
                        } else {
                            $error = "status false";
                            $html = '<button title="' . $error . '" class="btn btn-success btn-sm disabled" disabled>Refill</button>';
                        }
                        return $html;
                    })
                    ->addColumn('cancel', function ($row) {

                        $html = "";
                        if ($row->service_cancel == 1) {
                            if ($row->order_status == "pending") {
                                $html = '<form method="POST" action="' . route('orders.cancelBtn') . '"><input name="order_id" type="hidden" value="' . $row->order_id . '"><input name="type" type="hidden" value="cancel"><button class="btn btn-info btn-sm" type="submit">Cancel</button></form>';
                            } elseif ($row->order_status == "canceled") {
                            } else {
                                $html = '<button class="btn btn-info btn-sm disabled" disabled>Cancel</button>';
                            }
                        } else {
                            $html = '<button class="btn btn-info btn-sm disabled" disabled>Cancel</button>';
                        }
                        return $html;
                    })
                    ->rawColumns(['refill', 'cancel', 'LiveCount'])
                    ->make(true);

                $data = [];
            }

            $pageContent = Pages::join('pages_content', 'pages_content.page_id', '=', 'pages.page_id')
                ->where('pages.page_get', "orders")
                ->where('pages_content.website_id', WEBSITE_ID)
                ->first();
            $settings = Setting::where('website_id', WEBSITE_ID)->first();

            if ($settings->site_theme) {
                return view($settings->site_theme . '.orders', compact('pageContent', 'settings', 'data', 'currency_detail'));
            } else {
                return view('orders', compact('pageContent', 'settings'));
            }
        } else {
            return redirect('login');
        }
    }

    public function getUsersOrders(Request $request)
    {
        $data = Order::where('website_id', WEBSITE_ID); // Your query

        return DataTables::of($data)
            ->addColumn('action_buttons', function ($row) {
                $html = '';

                if ($row->service_refill == 1 && in_array($row->order_status, ['completed', 'partial', 'refill pending'])) {
                    $html .= '<form method="POST" action="' . route('orders.refillBtn') . '">
                                <input name="order_id" type="hidden" value="' . $row->order_id . '">
                                <input name="type" type="hidden" value="refill">
                                <button class="btn btn-success btn-sm" type="submit">Refill</button>
                            </form>';
                }

                if ($row->service_cancel == 1 && in_array($row->order_status, ['pending', 'processing', 'inprogress'])) {
                    $html .= '<form method="POST" action="' . route('orders.cancelBtn') . '">
                                <input name="order_id" type="hidden" value="' . $row->order_id . '">
                                <input name="type" type="hidden" value="cancel">
                                <button class="btn btn-info btn-sm" type="submit">Cancel</button>
                            </form>';
                }

                return $html;
            })
            ->rawColumns(['action_buttons']) // important for html
            ->make(true);
    }

    public function getInstaFeed(Request $request)
    {
        $url = $request->order_url;
        $cat = $request->cate;
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://everve.net/ajax_social_details.php?cmd=get_social_details&order_url=' . $url . '&category_id=' . $cat . '&source=add_order',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => array(
                'Cookie: PHPSESSID=311b4a3ea90ec6725dd9373ef6266d3a'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        return $response;
    }

    public function refillBtn(Request $request)
    {
        $refill_orderid = $request->order_id;
        $user =  Auth::guard('web')->user();

        $order = Order::select('*')
            ->leftjoin('services', 'orders.service_id', '=', 'services.service_id')
            ->leftjoin('service_api', 'orders.order_api', '=', 'service_api.id')
            ->where('orders.client_id', $user->client_id)
            ->where('orders.order_id', $refill_orderid)
            ->where('orders.website_id', WEBSITE_ID)
            ->first();

        if (empty($order)) {
            toastr()->error('Refill not created');
            return redirect()->route('orders'); //->with(['status' => '0', 'message' => "Refill not created"]);
        }
        
        $result = [];
        
        $refill_details = isset($order->refill_detail) ? json_decode($order->refill_detail, true) : null;

        // "refill_type" => "provider"
        // "refill_minimal_quantity" => "200"
        // "refill_days" => "30"
        // dump($order->api_url);
        if($refill_details != null){

            if($refill_details['refill_type'] == "paid_order"){
                $refill_api_data = ServiceApi::find($refill_details['refill_provider']);
                $result = smm_action(array('key' => $refill_api_data->api_key, 'action' => 'refill', 'orders' => $order->api_orderid), $refill_api_data->api_url);
                $result = json_decode(json_encode($result), true);
            }elseif($refill_details['refill_type'] == "manual"){
                $result = smm_action(array('key' => null, 'action' => 'refill', 'order' => 0), null);
                $result = json_decode(json_encode($result), true);
            }else{
                // dump("11111");
                // for provider
                if($order->api_service != 0){ 
                    $data = [
                        'type' => 'provider',
                        'api_orderid' => $order->api_orderid
                    ];  
                    $result = smm_action(array('key' => $order->api_key, 'action' => 'refill', 'orders' => $order->api_orderid, 'data' => $data), $order->api_url);
                    $result = json_decode(json_encode($result), true);
                }
            }
        }else{
            if($order->api_service != 0){     
                $result = smm_action(array('key' => $order->api_key, 'action' => 'refill', 'order' => $order->api_orderid), $order->api_url);
                $result = json_decode(json_encode($result), true);
            }
        }
        
        if (!empty($result['error'])) {
            $errorText = $result['error'];
            // return redirect()->route('orders')->with(['status' => '0', 'message' => $errorText]);
            toastr()->error($errorText);
            return redirect()->route('orders'); //->with(['status' => '0', 'message' => $errorText]);
        } else {
            $refill_type = isset($refill_details['refill_type']) ? $refill_details['refill_type'] : null;
            if(isset($result['refill']['error']) && $result['refill']['error'] != null){
                toastr()->error($result['refill']['error']);
                return redirect()->route('orders');
            }elseif (isset($result[0]) && $result[0] != null) {
                $result = $result[0];
                if(isset($result['refill']['error']) && $result['refill']['error'] != null){
                    toastr()->error($result['refill']['error']);
                    return redirect()->route('orders');
                }else{
                    $insertArr = [
                        "refill_order_id" => $order->order_id,
                        "refill_api_order_id" => $result['order'],
                        "refill_client_id" => $order->client_id,
                        "refill_service_id" => $order->service_id,
                        "refill_mode" => $refill_type == "paid_order" ? "paid_order" : "auto",
                        "refill_status" => "pending",
                        "last_updated" => date("Y-m-d H:i:s"),
                        "refill_created" => date("Y-m-d H:i:s"),
                        "website_id" => WEBSITE_ID
                    ];
                    Refill::create($insertArr);

                    $order->order_status = "refill pending";
                    $order->is_refill = true;
                    $order->save();

                    toastr()->success('Refill created');
                    return redirect()->route('orders');
                }
            }elseif (!empty($result['refill'])) {
                $insertArr = [
                    "refill_order_id" => $order->order_id,
                    "refill_api_order_id" => $result['refill'],
                    "refill_client_id" => $order->client_id,
                    "refill_service_id" => $order->service_id,
                    "refill_mode" => $refill_type == "paid_order" ? "paid_order" : "auto",
                    "refill_status" => "pending",
                    "last_updated" => date("Y-m-d H:i:s"),
                    "refill_created" => date("Y-m-d H:i:s"),
                    "website_id" => WEBSITE_ID
                ];
                Refill::create($insertArr);

                $order->order_status = "refill pending";
                $order->is_refill = true;
                $order->save();

                toastr()->success('Refill created');
                return redirect()->route('orders'); //->with(['status' => '1', 'message' => "Refill created"]);
            }elseif(empty($result)){
                // manuall refill order
                $insertArr = [
                    "refill_order_id" => $order->order_id,
                    "refill_api_order_id" => null,
                    "refill_client_id" => $order->client_id,
                    "refill_service_id" => $order->service_id,
                    "refill_mode" => "Manual",
                    "refill_status" => "pending",
                    "last_updated" => date("Y-m-d H:i:s"),
                    "refill_created" => date("Y-m-d H:i:s"),
                    "website_id" => WEBSITE_ID
                ];

                Refill::create($insertArr);
                $order->order_status = "refill pending";
                $order->is_refill = true;
                $order->save();
                // return redirect()->route('orders')->with(['status' => '1', 'message' => "Refill Manuall order created"]);
                toastr()->success('Refill Manuall order created');
                return redirect()->route('orders'); //->with(['status' => '1', 'message' => "Refill Manuall order created"]);
            }else {
                toastr()->error('Refill not created');
                return redirect()->route('orders'); //->with(['status' => '0', 'message' => "Refill not created"]);
            }
        }
    }

    public function cancelBtn(Request $request)
    {

        $cancel_orderid = $request->order_id;
        $user =  Auth::guard('web')->user();

        $order = Order::select('*')
            ->leftjoin('services', 'orders.service_id', '=', 'services.service_id')
            ->where('orders.client_id', $user->client_id)
            ->where('orders.order_id', $cancel_orderid)
            ->where('orders.website_id', WEBSITE_ID)
            ->first();

        $id = $order->order_id;

        if (empty($order)) {
            return redirect()->route('orders')->with(['status' => '0', 'message' => "Order not found"]);
        }

        if ($order->service_cancel == 0) {
            return redirect()->route('orders')->with(['status' => '0', 'message' => "Order not cancellable"]);
        }

        if ($order->order_status != "pending") {
            return redirect()->route('orders')->with(['status' => '0', 'message' => "Order alraedy processed"]);
        }

        $resultapi1 = '';
        if ($order->service_api != '0') {

            $order_extras = ['cancelled' => 1];
            $order_extras = json_encode($order_extras);
            Order::where("order_id", $id)->where("website_id", WEBSITE_ID)->update(array('order_extras' => $order_extras));

            //update status
            // Order::where("order_id", $id)->where("website_id", WEBSITE_ID)->update(array('order_status' => 'canceled'));
            $service_api_id = $order->service_api;

            $service_api = ServiceApi::where("id", $service_api_id)->first();
            // dd($order->api_orderid);
            // dump($service_api->api_key);
            $resultapi =  smm_action(array('key' => $service_api->api_key, 'action' => 'cancel', 'orders' => $order->api_orderid), $service_api->api_url);
            if (gettype($resultapi) == 'object' && property_exists($resultapi, 'error')) {
                // Order::where("order_id", $id)->where("website_id", WEBSITE_ID)->update(array('order_status' => 'pending'));
                $error = $resultapi->error;
                return redirect()->route('orders')->with('error', $error);
            } else {
                if (gettype($resultapi[0]->cancel) == 'int' && $resultapi[0]->cancel != 1) {
                    // Order::where("order_id", $id)->where("website_id", WEBSITE_ID)->update(array('order_status' => 'pending'));
                    $error = $resultapi[0]->cancel->error . " Order Id: " . $resultapi[0]->order;
                    return redirect()->route('orders')->with('error', $error);
                } else {

                    $resultapi1 = json_encode($resultapi);
                    if (!empty($resultapi1)) {


                    //     $balance = $order->balance + $order->order_charge;
                    //     $spent  = $order->spent - $order->order_charge;
                    //     $order->order_quantity = $order->order_quantity;

                    //     $updateArr = [
                    //         "api_charge" => 0,
                    //         "order_profit" => 0,
                    //         "order_status" => "canceled",
                    //         "order_error" => "-",
                    //         "order_charge" => 0,
                    //         "order_quantity" => 0,
                    //         "order_remains" => $order->order_quantity
                    //     ];

                    //     Order::where("order_id", $id)->where("website_id", WEBSITE_ID)->update($updateArr);

                    //     User::where("client_id", $order->client_id)->where("website_id", WEBSITE_ID)->update(['balance' => $balance, "spent" => $spent]);

                        return redirect()->route('orders')->with('success', 'Order Cancelled');
                    } else {
                        return redirect()->route('orders')->with('error', 'Order Not Cancelled');
                    }
                }
            }
        }

        if ($order->service_api == '0') {
            $balance = $order->balance + $order->order_charge;
            $spent  = $order->spent - $order->order_charge;
            $order->order_quantity = $order->order_quantity;

            $updateArr = [
                "api_charge" => 0,
                "order_profit" => 0,
                "order_status" => "canceled",
                "order_error" => "-",
                "order_charge" => 0,
                "order_quantity" => 0,
                "order_remains" => $order["order_quantity"]
            ];

            Order::where("order_id", $id)->where("website_id", WEBSITE_ID)->update($updateArr);

            User::where("client_id", $order->client_id)->where("website_id", WEBSITE_ID)->update(['balance' => $balance, "spent" => $spent]);

            return redirect()->route('orders')->with('success', 'Order Cancelled');
        } else {
            return redirect()->route('orders')->with('error', 'Order Not Cancelled');
        }
    }

    public function refillAllOrders()
    {
        $user =  Auth::guard('web')->user();

        $orders = Order::select('*')
            ->leftjoin('services', 'orders.service_id', '=', 'services.service_id')
            ->leftjoin('service_api', 'orders.order_api', '=', 'service_api.id')
            ->where('orders.client_id', $user->client_id)
            ->where('orders.website_id', WEBSITE_ID)
            ->where('orders.order_status', 'completed')
            ->get();

        if (empty($orders)) {
            return redirect()->route('orders')->with(['status' => '0', 'message' => "No refillable orders found"]);
        }
        $success = 0;
        $error = 0;
        foreach ($orders as $order) {

            $result =  smm_action(array('key' => $order->api_key, 'action' => 'refill', 'order' => $order->api_orderid), $order->api_url);
            // dd($result);
            $result = json_decode(json_encode($result), true);

            if (!empty($result['error'])) {
                $errorText = $result['error'];
                $error = $error + 1;
            } else {

                if (!empty($result['refill'])) {

                    $insertArr = [
                        "refill_order_id" => $order->order_id,
                        "refill_api_order_id" => $result['refill'],
                        "refill_client_id" => $order->client_id,
                        "refill_service_id" => $order->service_id,
                        "refill_mode" => "auto",
                        "refill_status" => "pending",
                        "last_updated" => date("Y-m-d H:i:s"),
                        "refill_created" => date("Y-m-d H:i:s"),
                        "website_id" => WEBSITE_ID
                    ];

                    Refill::create($insertArr);
                    $success = $success + 1;
                } else {
                    $error = $error + 1;
                }
            }
        }

        if ($orders) {
            $result = "<strong>Command executed successfuly</strong> <br> <strong>Failed refills:</strong> $error <br> <strong>Successful refills:</strong> $success";
        } else {
            $result = "<strong>Command executed successfuly</strong> <br> <strong>No refillable orders found</strong>";
        }

        return response()->json(['status' => '1', 'message' => $result]);
    }
}
