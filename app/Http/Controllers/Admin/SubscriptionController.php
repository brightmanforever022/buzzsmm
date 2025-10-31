<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Lang;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Session;

class SubscriptionController extends Controller
{
    //
    public function index(Request $request) {
        $access = Session::get('access');
        $access = json_decode($access);

        if(isset($access->orders_subscriptions) && $access->orders_subscriptions == 1){
        if ($request->ajax()) {
            $candidate_id = $request->candidate_id;
            $status = (!empty($request->filter_status)) ? $request->filter_status : '';
            $search = (!empty($request->search)) ? $request->search : '';
            $searchType = (!empty($request->search_type)) ? $request->search_type : '';

            $data = Order::select('*')
                ->where(ORDER_TABLE.'.website_id', WEBSITE_ID)
                ->where(CLIENT_TABLE.'.website_id', WEBSITE_ID)
                ->where('orders.subscriptions_type', '2');
               
            if($status != '') {
                $data->where(ORDER_TABLE.'.subscriptions_status', $status);
            }

            $data = $data
                ->join(CLIENT_TABLE . ' as clients', 'clients.client_id', '=', ORDER_TABLE . '.client_id')
                ->join(SERVICES_TABLE . ' as services', 'services.service_id', '=', ORDER_TABLE . '.service_id')
                
                ->when($search && empty($searchType), function ($query) use ($search) {
                    $search = trim($search);
                    $query->where(function ($q) use ($search) {
                        $q->where('services.service_name', 'LIKE', "%$search%")
                        ->orWhere(CLIENT_TABLE.'.username', 'LIKE', "%$search%")
                        ->orWhere('orders.order_url', 'LIKE', "%$search%")
                        ->orWhere('orders.subscriptions_status', 'LIKE', "%$search%")
                        ->orWhere('orders.order_create', 'LIKE', "%$search%")
                        ->orWhere('orders.order_id', 'LIKE', "%$search%");
                    });
                })

                ->when(!empty($candidate_id), function ($query) use ($candidate_id) {
                    $query->where('orders.client_id', $candidate_id);
                })

                // Exact match filters by type
                ->when(!empty($searchType), function ($query) use ($searchType, $search) {
                    switch ($searchType) {
                        case 'order_id':
                            $query->where('orders.order_id', 'LIKE', "%$search%");
                            break;
                        case 'user':
                            $query->where(CLIENT_TABLE.'.name', 'LIKE', "%$search%");
                            break;
                        case 'username':
                            $query->where(CLIENT_TABLE.'.username', 'LIKE', "%$search%");
                            break;
                        case 'service_id':
                            $query->where('services.api_service', $search);
                            break;
                        case 'external_id':
                            $query->where('orders.order_id', $search);
                            break;
                    }
                });

            $data = $data->get();


            // dump($data);

            // dump($search);
            // dd($searchType);

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('subscriptions_min_max', function($row){
                    return $row->subscriptions_min."-".$row->subscriptions_max;
                })
                ->addColumn('subscriptions_posts_html', function($row){
                    return "<a href='#'>".$row->subscriptions_delivery."</a>/".$row->subscriptions_posts;
                })
                ->addColumn('subscriptions_delay', function($row){
                    if( $row->subscriptions_delay == 0 ) {
                        return "No delay";
                    }
                    else {
                        return ($row->subscriptions_delay/60)." Delay";
                    }
                })
                ->addColumn('subscriptions_status', function($row){
                    return Order::orderStatus($row->subscriptions_status);
                })
                ->addColumn('order_create', function($row){
                    return date("d.m.Y H:i:s", strtotime($row->order_create));
                })
                ->addColumn('last_check', function($row){
                    return date("d.m.Y H:i:s", strtotime($row->last_check));
                })
                ->addColumn('subscriptions_expiry', function($row){
                    if( $row->subscriptions_expiry != "1970-01-01" ) {
                        return date("d.m.Y", strtotime($row->subscriptions_expiry));
                    }
                    return '';
                })
                ->addColumn('action', function($row){
                    $btn = '<a href="javascript:void(0);" class="action-btn btn btn-sm btn-Secondary btn-active-light-primary opacity_1 btn-border-outline" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions
                        <span class="svg-icon svg-icon-5 m-0">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                            </svg>
                        </span></a>';
                    $btn .= '<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-900 menu-state-bg-light-primary fw-semibold fs-7 w-125px table-dropdown" data-kt-menu="true">';
                        $btn .= '<div class="menu-item">';
                        $btn .= '<a href="javascript:void(0);" class="menu-link px-3 update-subscription-status" data-id="'.$row->primary_order_id.'" data-status="subscriptions_pause">Stop subscription</a>';
                            if( $row->subscriptions_status == "active" || $row->subscriptions_status == "paused" ) {
                                $btn .= '<a href="javascript:void(0);" class="menu-link px-3 edit-end-date-btn" data-id="'.$row->primary_order_id.'" data-end_date="'.date("Y-m-d", strtotime($row->subscriptions_expiry)).'">Edit end date</a>';
                            }
                            if( $row->subscriptions_status == "active" ) {
                                $btn .= '<a href="javascript:void(0);" class="menu-link px-3 update-subscription-status" data-id="'.$row->primary_order_id.'" data-status="subscriptions_pause">Stop subscription</a>';
                            }
                            if( $row->subscriptions_status == "paused" || $row->subscriptions_status == "active" ) {
                                $btn .= '<a href="javascript:void(0);" class="menu-link px-3 update-subscription-status" data-id="'.$row->primary_order_id.'" data-status="subscriptions_complete">Complete subscription</a>';
                            }
                            if( $row->subscriptions_status == "paused" || $row->subscriptions_status == "expired" || $row->subscriptions_status == "canceled" ) {
                                $btn .= '<a href="javascript:void(0);" class="menu-link px-3 update-subscription-status" data-id="'.$row->primary_order_id.'" data-status="subscriptions_active">Activate subscription</a>';
                            }
                            if( $row->subscriptions_status == "paused" || $row->subscriptions_status == "active" ) {
                                $btn .= '<a href="javascript:void(0);" class="menu-link px-3 update-subscription-status" data-id="'.$row->primary_order_id.'" data-status="subscriptions_canceled">Cancel subscription</a>';
                            }
                        $btn .= '</div>';
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['action', 'subscriptions_min_max', 'subscriptions_posts_html', 'subscriptions_delay', 'subscriptions_status'])
                ->make(true);
        }
        return view('admin.subscriptions.index');
    }else{
            return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
        }
    }

    public function change_subscription_status(Request $request) {
        $postdata = $request->post();
        $order_id = $postdata['id'];
        $status = $postdata['status'];

        $subscription_status = '';
        if($status == 'subscriptions_pause') { $subscription_status = 'paused'; }
        if($status == 'subscriptions_complete') { $subscription_status = 'completed'; }
        if($status == 'subscriptions_active') { $subscription_status = 'active'; }
        if($status == 'subscriptions_canceled') { $subscription_status = 'canceled'; }

        if($subscription_status != '') {
            $order = Order::where(['primary_order_id' => $order_id, 'website_id' => WEBSITE_ID])->where('subscriptions_status', '!=', 'limit')->update(['subscriptions_status' => $subscription_status]);
            return response()->json(['status' => '1', 'message' => Lang::get('lang.success')]);
        }
        return response()->json(['status' => '0', 'message' => Lang::get('lang.error')]);
    }

    public function update_expiry_date_store(Request $request) {
        $postdata = $request->post();
        $primary_order_id = $postdata['id'];
        $expiry_date = str_replace("/","-",$postdata['expiry_date']);

        $order = Order::where(['primary_order_id' => $primary_order_id, 'website_id' => WEBSITE_ID])->where('subscriptions_status', '!=', 'limit')->first();
        if(!empty($order)) {
            $order->subscriptions_expiry = date("Y-m-d", strtotime($expiry_date));
            $order->save();
            return response()->json(['status' => '1', 'message' => Lang::get('lang.success')]);
        }
        return response()->json(['status' => '0', 'message' => Lang::get('lang.order_not_found')]);
    }
}
