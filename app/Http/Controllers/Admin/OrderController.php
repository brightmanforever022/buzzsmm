<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\BulkTask;
use App\Models\Order;
use App\Http\Controllers\Controller;
use App\Models\Clients;
use App\Models\Services;
use App\Models\{ClientReport, Refill, ServiceApi, Currency, Setting};
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Lang;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // $limit = 5000;
        // $offset = 0;
        // $date = '2025-07-30';

        // $query = "
        //     SELECT GROUP_CONCAT(order_id ORDER BY order_id SEPARATOR ',') AS order_ids 
        //     FROM (
        //         SELECT order_id 
        //         FROM orders 
        //         WHERE DATE(order_create) = ? 
        //         LIMIT ? OFFSET ?
        //     ) AS limited_orders;
        // ";

        // $result = DB::select($query, [$date, $limit, $offset]);

        // $commaSeparatedIds = $result[0]->order_ids ?? '';

        // dd($commaSeparatedIds);

        $access = Session::get('access');
        $access = json_decode($access);
        $query = $request->query('query');
        $candidate_id = $request->query('id');

        if (isset($access->orders) && $access->orders == 1) {
            $currency = current_currency();
            $currency_symbol = $currency->currency_symbol;
            $currency_value = $currency->currency_value;

            $status = (!empty($request->filter_status)) ? $request->filter_status : '';
            $mode = (!empty($request->filter_mode)) ? $request->filter_mode : '';
            $filter_service_id = (!empty($request->service_list)) ? $request->service_list : '';

            $intArray = isset($filter_service_id) && $filter_service_id != null ? array_map('intval', $filter_service_id) : [];

            $orderCounts = Order::select('order_status', DB::raw('COUNT(*) as count'))
                ->leftjoin('clients', 'orders.client_id', '=', 'clients.client_id')
                ->leftjoin('services', 'orders.service_id', '=', 'services.service_id')
                ->leftjoin('service_api', 'orders.order_api', '=', 'service_api.id')
                ->where('orders.subscriptions_type', '!=', 2)
                ->where('orders.website_id', WEBSITE_ID)
                ->where('orders.dripfeed', 1)
                ->groupBy('order_status')
                ->pluck('count', 'order_status')
                ->toArray();

            $orderFailCounts = Order::where('website_id', WEBSITE_ID)
                ->where('order_error', '!=', '-')
                ->count();

            $orderCronPendingCounts = Order::where('website_id', WEBSITE_ID)
                ->where('order_error', '-')
                ->where('order_detail', 'cronpending')->count();

            $orderCounts['fail'] = $orderFailCounts;
            $orderCounts['cronpending'] = $orderCronPendingCounts;

            $services = Services::where('website_id', WEBSITE_ID)->get();

            $serviceOrderCounts = [];
            foreach ($services as $service) {
                $serviceOrderCounts[$service->service_id] = Order::where('service_id', $service->service_id)->count();
            }

            $search = (!empty($request->search)) ? $request->search : '';
            $searchType = (!empty($request->search_type)) ? $request->search_type : '';

            $data = Order::select('*')
                ->leftjoin('clients', 'orders.client_id', '=', 'clients.client_id')
                ->leftjoin('services', 'orders.service_id', '=', 'services.service_id')
                ->leftjoin('service_api', 'orders.order_api', '=', 'service_api.id')
                ->where('orders.website_id', WEBSITE_ID)
                ->where('orders.subscriptions_type', '!=', 2)
                ->where('orders.dripfeed', 1);

            if ($status != '') {
                if ($status == 'fail') {
                    $data->where('order_error', '!=', '-');
                } else if ($status == 'cronpending') {
                    $data->where('order_error', '-');
                    $data->where('orders.order_detail', 'cronpending');
                } else if ($status == 'avaiting') {
                    $data->where('order_error', '-');
                    $data->where('orders.order_detail', 'waiting');
                } else {
                    $data->where('orders.order_status', $status);
                }
            }

            if ($search != null) {
                $data->where('username', 'LIKE', "%$search%");
            }
            if ($intArray != null) {
                $data->whereIn('services.service_id', $intArray);
            }

            if ($mode != '') {
                if ($mode == 'manual') {
                    $data->where('orders.order_api', 0);
                } else {
                    $data->where('orders.order_api', '!=', 0);
                }
            }
            
            if ($searchType == 'link') {
                $data->where('orders.order_url', 'LIKE', "%$search%");
            } elseif ($searchType == 'username') {
                $data->where('clients.username', 'LIKE', "%$search%");
            } elseif ($searchType == 'order_id') {
                $data->where('orders.order_id', $search);
            } elseif ($searchType == 'service_id') {
                $data->where('orders.service_id', $search);
            } elseif ($searchType == 'external_id') {
                $data->where('orders.order_id', $search);
            } elseif ($searchType == 'provider') {
                $data->where('orders.order_id', $search);
            } 

            $data = $data->when(!empty($candidate_id), function ($query) use ($candidate_id) {
                $query->where('orders.client_id', $candidate_id);
            });

            $data = $data->orderBy('orders.primary_order_id', 'desc')->get();

            if ($request->ajax()) {
                $candidate_id = $request->candidate_id;
                $orderStatus = (!empty($request->search_type)) ? $request->search_type : '';
                $search = (!empty($request->search)) ? $request->search : '';

                $data = Order::select('*')
                    ->leftjoin('clients', 'orders.client_id', '=', 'clients.client_id')
                    ->leftjoin('services', 'orders.service_id', '=', 'services.service_id')
                    ->leftjoin('service_api', 'orders.order_api', '=', 'service_api.id')
                    ->where('orders.website_id', WEBSITE_ID)
                    ->where('orders.subscriptions_type', '!=', 2)
                    ->where('orders.dripfeed', 1);
                    // ->where('orders.order_id',304);

                if ($status != '') {
                    if ($status == 'fail') {
                        $data->where('order_error', '!=', '-');
                    } else if ($status == 'cronpending') {
                        $data->where('order_error', '-');
                        $data->where('orders.order_detail', 'cronpending');
                    } else if ($status == 'avaiting') {
                        $data->where('order_error', '-');
                        $data->where('orders.order_detail', 'waiting');
                    } else {
                        $data->where('orders.order_status', $status);
                    }
                }

                if ($intArray != null) {
                    $data->whereIn('services.service_id', $intArray);
                }

                if ($mode != '') {
                    if ($mode == 'manual') {
                        $data->where('orders.order_api', 0);
                    } else {
                        $data->where('orders.order_api', '!=', 0);
                    }
                }

                if($orderStatus == "all"){     
                    $data = $data->when($search, function ($query, $search) {
                        return $query->where(function ($q) use ($search) {
                            $q->where('clients.username', 'LIKE', "%$search%")
                            ->orWhere('orders.order_url', 'LIKE', "%$search%")
                            ->orWhere('orders.order_status', 'LIKE', "%$search%")
                            ->orWhere('services.service_name', 'LIKE', "%$search%")
                            ->orWhere('orders.order_create', 'LIKE', "%$search%");
                        });
                    });
                }elseif($orderStatus == "order_id"){
                    $data = $data->when($search, function ($query, $search) {
                        $searchIds = array_map('trim', explode(',', $search)); 
                        return $query->where(function ($q) use ($searchIds) {
                            $q->whereIn('orders.order_id', $searchIds);
                        });
                    });
                }elseif($orderStatus == "link"){
                    $data = $data->when($search, function ($query, $search) {
                        return $query->where(function ($q) use ($search) {
                            $q->where('orders.order_url', 'LIKE', "%$search%");
                        });
                    });
                }elseif($orderStatus == "username"){
                    $data = $data->when($search, function ($query, $search) {
                        return $query->where(function ($q) use ($search) {
                            $q->where('clients.username', 'LIKE', "%$search%");
                        });
                    });
                }elseif($orderStatus == "service_id"){
                    $data = $data->when($search, function ($query, $search) {
                        return $query->where(function ($q) use ($search) {
                            $q->where('services.service_id', 'LIKE', "%$search%");
                        });
                    });
                }elseif($orderStatus == "external_id"){
                    // $data = $data->when($search, function ($query, $search) {
                    //     return $query->where(function ($q) use ($search) {
                    //         $q->where('services.service_id', 'LIKE', "%$search%");
                    //     });
                    // });
                }elseif($orderStatus == "provider"){
                    $data = $data->when($search, function ($query, $search) {
                        return $query->where(function ($q) use ($search) {
                            $q->where('service_api.api_name', 'LIKE', "%$search%");
                        });
                    });
                }elseif($orderStatus == "ip_address"){
                    // $data = $data->when($search, function ($query, $search) {
                    //     return $query->where(function ($q) use ($search) {
                    //         $q->where('service_api.api_name', 'LIKE', "%$search%");
                    //     });
                    // });
                }

                $data = $data->when(!empty($candidate_id), function ($query) use ($candidate_id) {
                    $query->where('orders.client_id', $candidate_id);
                });

                $data = $data->orderBy('orders.order_id', 'desc')->get();

                return DataTables::of($data)
                    ->addColumn('selectOrder', function ($row) {
                        // $html = '<label class="custom-checkbox"><input type="checkbox" class="selectOrder border-1" data-id=' . $row->order_id . ' data-api-id=' . $row->api_orderid . ' name="order[' . $row->order_id . ']" value="1" checked><span class="checkbox-box"></span></label>';
                        // return $html;
                        return '<input type="checkbox" class="selectOrder border-1" data-id=' . $row->order_id . ' data-api-id=' . $row->api_orderid . ' name="order[' . $row->order_id . ']" value="1" style="margin:0px 4px">';
                    })
                    ->addColumn('ID', function ($row) {
                        $html = (!empty($row->order_id)) ? '<p>' . $row->order_id . '</p>' : '<p>0</p>';

                        if (isset($row->api_orderid) && $row->api_orderid != "" || $row->api_orderid != 0) {
                            $html .= '<div class="service-block__provider-value text-gray-500" style="margin-top: 10px;">';
                            if ($row->api_orderid != 0) {
                                $html .= $row->api_orderid . '<br>';
                            }
                            $html .= '<div class="api_name">'. $row->api_name . '</div>';
                            // $html .= $row->api_name . '</div>';
                        }
                        return $html;
                    })
                    ->addColumn('User', function ($row) {
                        $html = $row->username . '<div class="service-block__provider-value text-gray-500" style="margin-top: 10px;">' . strtoupper($row->order_where) . '</div>';

                        return $html;
                    })
                    ->addColumn('Charge', function ($row) use ($currency, $currency_value, $currency_symbol) {
                        $html = '';
                        $charge = 0;
                        $currency_symbol = '';
                        if ($row->order_charge != "") {
                            $charge = $currency_symbol . '' . getCurrentCurrencyExchnage($row->order_charge, $currency_value);
                        }
                        $html .= '<p class="fade_value">' . $charge . '</p>';
                        if ($row->service_api != 0) {
                            $rates = Currency::select(CURRENCY_TABLE . '.*')->get()->pluck('currency_value','currency_get')->toArray();
                            $service_api = ServiceApi::where('id', $row->order_api)->first();
                            $tooltipText = $row->api_charge;
                            $diff = '';
                            $tolltip_html = '';
                            if($service_api){
                                // $current_setting = ServiceApi::where('website_id', WEBSITE_ID)->where('', $row->order_api)->first();
                                $toCurrency = $service_api->currency;
                                $fromCurrency = $currency->currency_get;

                                if($fromCurrency != $toCurrency){
                                    $diff = '≈';
                                    $tooltipText = convertCurrency($row->api_charge, $fromCurrency, $toCurrency, $rates)." - ".$toCurrency;
                                    $tolltip_html = 'data-toggle="tooltip" data-placement="top" title="' . $tooltipText . '"';
                                }
                            }
                            
                            $html .= '<p class="service-block_provider-value text-gray-500" style="margin-top: 10px;" '.$tolltip_html.'>'.$diff."". $currency_symbol . '' . getCurrentCurrencyExchnage($row->api_charge, $currency_value) . '</p>';
                        }
                        return $html;
                    })
                    ->addColumn('Link', function ($row) {
                        // $comments = $row->order_extras ? json_decode($row->order_extras) : null;
                        $extras = $row->order_extras ? $row->order_extras : null;
                        $extras_key = "Comments";

                        if($row->service_package == "6" || $row->service_package == 6){
                            $extras_key = "Mention Hashtags";
                        }elseif($row->service_package == "11" || $row->service_package == 11){
                            $extras_key = "Mention With Hashtags";
                        }elseif($row->service_package == "20" || $row->service_package == 20){
                            $extras_key = "Poll";
                        }elseif($row->service_package == "21" || $row->service_package == 21){
                            $extras_key = "Comment Replies";
                        }elseif($row->service_package == "23" || $row->service_package == 23){
                            $extras_key = "Groups";
                        }elseif($row->service_package == "5" || $row->service_package == 5){
                            $extras_key = "Mention";
                        }else{
                            $extras_key = "Comments";
                        }
                       
                        $html = (!empty($row->order_url)) ? '<a href="'.$row->order_url.'" class="text-black" target="_blank">'.$row->order_url.'</a>' : '';
                        if ($extras != null) {
                            $html .= '<br><div class="service-block__provider-value"><a href="javascript:void(0);" class="label-id order-comments-modal" style="color: #3485f6;" data-action="order_comments" data-id="' . $row->order_id . '" >'.$extras_key.'</a></div>';
                        }
                        return $html;
                    })
                    ->addColumn('StartCount', function ($row) {
                        $start_count = !empty($row->order_start) ? $row->order_start : 0;
                        $html = $start_count;
                        if ($row->order_status != "canceled" && $row->order_status != "completed") {
                            $html = '<a href="javascript:void(0);" class="edit-startcount-btn" data-startCount=' . $start_count . ' data-id="' . $row->order_id . '">' . $start_count . '</a>';
                        }
                        return $html;
                    })
                    ->addColumn('Quantitty', function ($row) {
                        return (!empty($row->order_quantity)) ? $row->order_quantity : '';
                    })
                    ->addColumn('Service', function ($row) {
                        $html = '<p class="service-name-block"><span class="me-2 item-id">' . $row->service_id . '</span>' . $row->service_name . '</p>';
                        return  $html;
                    })
                    ->addColumn('Status', function ($row) {
                        return (!empty($row->order_status)) ? displayOrderStatus($row->order_status, $row->order_error, $row->order_detail) : '';
                    })
                    ->addColumn('Remains', function ($row) {
                        $remains_count = !empty($row->order_remains) ? $row->order_remains : 0;
                        $html = $remains_count;
                        if ($row->order_status != "canceled" && $row->order_status != "completed" && $remains_count != '-') {
                            $html = '<a href="javascript:void(0);" class="edit-remaincount-btn" data-id="' . $row->order_id . '">' . $row->order_remains . '</a>';
                        }
                        return $html;
                    })
                    ->addColumn('LiveCount', function ($row) {
                        return '<span id="count_' . $row->order_id . '"></span><a href="javascript:void(0);" data-id="' . $row->order_id . '" data-name="' . $row->service_name . '" data-url="' . $row->order_url . '" class="sync_count"><span id="sync_icon_' . $row->order_id . '" data-toggle="tooltip" title="Sync" class="fas fa-sync-alt animate__animated animate__bounceIn"></span></a>';
                    })
                    ->addColumn('Created', function ($row) {
                        return (!empty($row->order_create)) ? Carbon::parse($row->order_create)->format('Y-m-d H:i:s') : '';
                    })
                    ->addColumn('mode', function ($row) {
                        return $row->order_api == 0 ? "Manual" : 'Auto';
                    })
                    ->addColumn('action', function ($row) {
                        $btn = '<a href="javascript:void(0);" class="action-btn btn btn-sm btn-secondary btn-active-light-primary p-0 btn-border-outline dropbtn" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions
                                <span class="svg-icon svg-icon-5 m-0">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                                    </svg>
                                </span></a>';
                        $btn .= '<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-900 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4 dropdown-content" data-kt-menu="true">';
                        $btn .= '<div class="menu-item px-3">';
                        $btn .= '<a href="javascript:void(0);" class="menu-link px-3 order-details-btn" data-id="' . $row->order_id . '">Order Details</a>';
                        $btn .= '</div>';
                        if ($row->order_error != "-" && $row->service_api != 0) {
                            $btn .= '<div class="sub-dropdown"><div class="menu-item px-3">';
                            $btn .= '<a href="' . url("admin/orders/resend/" . $row->order_id) . '" data-id="' . $row->order_id . '" class="menu-link px-3">Resend Order</a></li>';
                            $btn .= '</div></div>';
                        }
                        $btn .= '<div class="menu-item px-3">';
                        $btn .= '<a href="javascript:void(0);" class="menu-link px-3 edit-orderurl-btn" data-id="' . $row->order_id . '" data-url="' . $row->order_url . '">Edit Order URL</a>';
                        $btn .= '</div>';
                        // if ($row->service_api == 0 || $row->order_error != "-") {
                        // }
                        $btn .= '<div class="menu-item px-3">';
                        $btn .= '<a href="javascript:void(0);" class="menu-link px-3 edit-startcount-btn" data-startCount=' . $row->order_start . ' data-id="' . $row->order_id . '">Edit Start Count</a>';
                        $btn .= '</div>';
                        // if ($row->service_api == 0) {
                        // }
                        // if ($row->order_status == "pending" || $row->order_status == "completed"  || $row->order_status == "processing" || $row->order_status == "partial" || $row->order_status  ==  "fail" || $row->order_status  ==  "inprogress"  || $row->order_status  ==  "processing") {
                        //         $btn .= '<div class="menu-item px-3 sub-dropdown">';
                        //         $btn .= '<a href="javascript:void(0);" class="menu-link px-3">Change Status</a>';
                        //         $btn .= '<div class="sub-dropdown-content">';
                        //         $btn .= '<a href="javascript:void(0);" onclick="changeStatusSwal(' . $row->order_id . ', \'canceled\')" data-id="' . $row->order_id . '" >Canceled</a>';
                        //         $btn .= '<a href="javascript:void(0);" onclick="changeStatusSwal(' . $row->order_id . ', \'completed\')" data-id="' . $row->order_id . '" >Completed</a>';
                        //         $btn .= '<a href="javascript:void(0);" onclick="changeStatusSwal(' . $row->order_id . ', \'inprogress\')" data-id="' . $row->order_id . '" >In-Progress</a>';
                        //         $btn .= '<a href="javascript:void(0);" onclick="changeStatusSwal(' . $row->order_id . ', \'pending\')" data-id="' . $row->order_id . '" >Pending</a>';
                        //         $btn .= '<a href="javascript:void(0);" onclick="changeStatusSwal(' . $row->order_id . ', \'processing\')" data-id="' . $row->order_id . '" >Processing</a>';
                        //         $btn .= '</div>';
                        //         $btn .= '</div>';
                        // }
                        $btn .= '<div class="menu-item px-3 sub-dropdown">';
                        $btn .= '<a href="javascript:void(0);" class="menu-link px-3">Change Status</a>';
                        $btn .= '<div class="sub-dropdown-content">';
                        // $btn .= '<a href="javascript:void(0);" onclick="changeStatusSwal(' . $row->order_id . ', \'canceled\')" data-id="' . $row->order_id . '" >Canceled</a>';
                        $btn .= '<a href="javascript:void(0);" onclick="changeStatusSwal(' . $row->order_id . ', \'completed\')" data-id="' . $row->order_id . '" >Completed</a>';
                        $btn .= '<a href="javascript:void(0);" onclick="changeStatusSwal(' . $row->order_id . ', \'inprogress\')" data-id="' . $row->order_id . '" >In-Progress</a>';
                        $btn .= '<a href="javascript:void(0);" onclick="changeStatusSwal(' . $row->order_id . ', \'pending\')" data-id="' . $row->order_id . '" >Pending</a>';
                        $btn .= '<a href="javascript:void(0);" onclick="changeStatusSwal(' . $row->order_id . ', \'processing\')" data-id="' . $row->order_id . '" >Processing</a>';
                        $btn .= '</div>';
                        $btn .= '</div>';

                       
                        $btn .= '<div class="menu-item px-3">';
                        $btn .= '<a href="javascript:void(0);" class="menu-link px-3 order-partial-btn" data-id="' . $row->order_id . '">Mark Partial</a>';
                        $btn .= '</div>';
                        $btn .= '<div class="menu-item px-3">';
                        $btn .= '<a href="javascript:void(0);" class="menu-link px-3" data-id="' . $row->order_id . '" onclick="changeStatusSwal(' . $row->order_id . ', \'canceled\')" >Canceled & Refund</a>';
                        $btn .= '</div>';
                        $btn .= '</div>';
                        return $btn;
                    })
                    ->rawColumns(['action', 'StartCount', 'Remains', 'LiveCount', 'Created', 'Charge', 'ID', 'selectOrder', 'Status', 'Link', 'User', 'Service'])
                    ->with(['orderCounts' => $orderCounts])
                    ->make(true);
            }
            return view('admin.orders.index')->with(compact('orderCounts', 'services', 'serviceOrderCounts', 'data'));
        } else {
            return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
        }
    }

    public function refillAllOrders()
    {
        $arr = [
            'task_type' => 'bulk_refill',
            'task_create_date' => date("Y-m-d H:i:s"),
            'website_id' => WEBSITE_ID
        ];

        BulkTask::create($arr);
        return response()->json(['status' => '1', 'message' => Lang::get('lang.refill_order_success')]);
    }

    public function getOrderDetails(Request $request)
    {

        if ($request->ajax())
        $order_id = $request->id;
        $order_detail = Order::with(['service' => function($query){
            $query->with('service_api_data');
        }])->where('order_id', $order_id)->first();

        $order_contents = json_decode($order_detail->order_detail);
        if(isset($order_contents->error) && $order_contents->error){
            $order_contents = json_decode($order_detail->order_error);
        }
        $api_name = isset($order_detail->service->service_api_data->api_name) ? $order_detail->service->service_api_data->api_name : '-';

        return response()->json([
            'html' => view('admin.orders.order_details', compact('order_contents', 'order_detail', 'api_name'))->render()
        ]);

        // $html = "<table>";
        // if ($order_contents) {
        //     foreach ($order_contents as $key => $oc) {
        //         $html .= "<tr>";
        //         $html .= "<td>" . $key . "</td>";
        //         $html .= "<td>" . $oc . "</td>";
        //         $html .= "</tr>";
        //     }
        // }
        // $api_name = isset($order_detail->service_api->api_name) ? $order_detail->service_api->api_name : '-';
        // $html .= "<tr>";
        // $html .= "<td>Order ID</td>";
        // $html .= "<td>" . $order_detail->api_orderid . "</td>";
        // $html .= "</tr>";
        
        // $html .= "<tr>";
        // $html .= "<td>Last Update</td>";
        // $html .= "<td> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . $order_detail->last_check . "</td>";
        // $html .= "</tr>";
        // $html .= "<tr>";
        // $html .= "<td>API Name</td>";
        // $html .= "<td> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . $api_name . "</td>";
        // $html .= "</tr>";
        // $html .= "<table>";

        // $html .= "<button class='btn btn-secondary btn-sm' data-dismiss='modal' style='margin-top:10px;'>Cancel</button>";

        // return $html;
    }

    public function getOrderRefillDetails(Request $request)
    {
        $order_id = $request->id;
        $order_detail = Order::with(['service' => function($query){
            $query->with('service_api_data');
        }])->where('order_id', $order_id)->first();

        $service = isset($order_detail->service->refill_detail) ? $order_detail->service->refill_detail : null;
        // $order_contents = json_decode($order_detail->order_detail);
        // $api_name = isset($order_detail->service->service_api_data->api_name) ? $order_detail->service->service_api_data->api_name : '-';

        return response()->json([
            'html' => view('admin.orders.refill_order_details', compact('service', 'order_detail'))->render()
        ]);
    }

    public function orderPartial(Request $request)
    {
        $id = $request->id;
        $htmls = '';

        $order = Order::where(['order_id' => $id])->first();
        if (!empty($order)) {
            $htmls = view('admin.orders.edit_order_modal', compact('order'))->render();
        }
        return response()->json(['status' => 1, 'htmls' => $htmls]);
    }

    public function updateOrderRemains(Request $request)
    {
        try {
            $postdata = $request->post();
            $id = decrypt($postdata['id']);
            $validator = Validator::make($postdata, [
                'order_remains' => 'required'
            ]);
            if ($validator->fails()) {
                $res = [];
                $res['status'] = 0;
                $res['errors'] = $validator->messages();
                return response()->json($res, 200);
            }
            $order = Order::where('order_id', $id)->where("website_id", WEBSITE_ID)->first();

            if (!empty($order)) {
                $user = User::where("client_id", $order->client_id)->where("website_id", WEBSITE_ID)->first();

                if ($postdata['order_remains'] > $order->order_quantity) {
                    return response()->json(['status' => '0', 'message' => "remains are more than order quantity"]);
                }

                $price  = $order->order_charge / $order->order_quantity;
                $return = $price * $postdata['order_remains'];

                $order->order_quantity = $order->order_quantity - $postdata['order_remains'];
                $order->order_remains = $postdata['order_remains'];
                $order->order_status = "partial";
                $order->order_charge = $order->order_charge - $return;
                $order->save();

                $user->balance = $user->balance + $return;
                $user->spent = $user->spent - $return;
                $user->update();

                return response()->json(['status' => '1', 'message' => Lang::get('lang.success')]);
            }
            return response()->json(['status' => '0', 'message' => Lang::get('lang.error')]);
        } catch (Exception $e) {
            return response()->json(['status' => '0', 'message' => Lang::get('lang.error')]);
        }
    }

    public function updateOrderRemainCount(Request $request)
    {
        try {
            $postdata = $request->post();

            $order = Order::where('order_id', $request->remain_order_id)->first();

            if (!empty($order)) {
                $user = User::where("client_id", $order->client_id)->where("website_id", WEBSITE_ID)->first();

                if ($postdata['order_remains'] > $order->order_quantity) {
                    // return redirect()->route('admin.orders')->with("error", "remains are more than order quantity");
                    toastr()->error('Remains are more than order quantity');
                    return redirect()->route('admin.orders');
                }

                $price  = $order->order_charge / $order->order_quantity;
                $return = $price * $postdata['order_remains'];

                // $order->order_quantity = $order->order_quantity - $postdata['order_remains'];
                $order->order_remains = $postdata['order_remains'];
                // $order->order_status = "partial";
                // $order->order_charge = $order->order_charge - $return;
                $order->save();

                // $user->balance = $user->balance + $return;
                // $user->spent = $user->spent - $return;
                // $user->update();
                // toastr()->success('Order Remains updated');
                // return redirect()->route('admin.orders')->with("success", "Order Remains updated");
                // return redirect()->route('admin.orders');
                return response()->json(['success' => 'true', 'message' => 'Order Remains updated']);
            }
            // return redirect()->route('admin.orders')->with("error", "Order Remains not updated");
            // toastr()->error('Order Remains not updated');
            // return redirect()->route('admin.orders');
            return response()->json(['success' => 'false', 'message' => 'Order Remains not updated']);
        } catch (Exception $e) {
            // return redirect()->route('admin.orders')->with("error", "Order Remains not updated");
            // toastr()->error('Order Remains not updated');
            // return redirect()->route('admin.orders');
            return response()->json(['success' => 'false', 'message' => 'Order Remains not updated']);
        }
    }

    public function updateOrderStartCount(Request $request)
    {
        try {
            $postdata = $request->post();

            $order = Order::where('order_id', $request->remain_order_id)->first();

            if (!empty($order)) {
                $order->order_start = $postdata['order_start'];
                $order->save();
                return response()->json(['success' => 'true', 'message' => 'Order Start updated']);
            }
            return response()->json(['success' => 'false', 'message' => 'Order Start not updated']);
        } catch (Exception $e) {
            return response()->json(['success' => 'false', 'message' => 'Order Start not updated']);
        }
    }

    public function getOrderStatusForUpdate($id)
    {

        $order = Order::where('order_id', $id)->first();
        $html = "<form action='" . route('admin.orders.updateOrderStatus') . "' method='POST'>";

        $html .= "<input type='hidden' name='order_id' value='" . $id . "'>";

        $html .= "<select class='form-control' name='status'>";
        if ($order->order_status  ==  "pending" || $order->order_status  ==  "completed"  || $order->order_status  ==  "processing" || $order->order_status  ==  "partial" || $order->order_status  ==  "fail") {
            $html .= "<option value='canceled'>Canceled</option>";
        }

        if ($order->order_status  ==  "pending" || $order->order_status  ==  "inprogress"  || $order->order_status  ==  "processing") {
            $html .= "<option value='completed'>Completed</option>";
        }

        if ($order->order_status  ==  "pending"  || $order->order_status  ==  "processing") {
            $html .= "<option value='inprogress'>In Progress</option>";
        }

        $html .= "</select>";
        $html .= '<div class="modal-footer">';
        $html .= '<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>';
        $html .= '<button type="button" class="btn btn-primary" id="updateOrderStatusFormSubmit">Update</button>';
        $html .= '</div>';
        $html .= "</form>";


        return $html;
    }

    public function updateOrderStatus(Request $request)
    {

        $order_id = $request->order_id;

        // $order = Order::where("order_id", $order_id)->where("website_id", WEBSITE_ID)->first();
        $order = Order::leftjoin('clients', 'orders.client_id', '=', 'clients.client_id')
                        ->where('orders.order_id', $order_id)
                        ->where('orders.website_id', '=', WEBSITE_ID)
                        ->where('clients.website_id', '=', WEBSITE_ID)
                        ->select('orders.*', 'clients.balance', 'clients.spent')
                        ->first();

        if ($request->status == "completed") {
            $order->order_complete = date("Y-m-d H:i:s");
        }
        $order->order_status = $request->status;

        $order->save();

        if ($request->status == "canceled") {
            $user = User::where("client_id", $order->client_id)->first();
            $clientBalance = $user->balance;
            $updateArr = [
                'balance' => $user->balance + $order->order_charge,
                "spent" => $user->spent - $order->order_charge
            ];

            User::where("client_id", $order->client_id)->where("website_id", WEBSITE_ID)->update($updateArr);

            $user = User::where("client_id", $order["client_id"])->first();

            $insertArr = [
                "client_id" => $order->client_id,
                "action" => "Order number #" . $order_id . " was canceled and $" . $order->order_charge . " fee was refunded. Old balance:" . $clientBalance . " / New balance:" . $user->balance,
                "report_ip" => GetIP(),
                "report_date" => date("Y-m-d H:i:s"),
                "website_id" => WEBSITE_ID
            ];
            ClientReport::create($insertArr);

            if ($order) {
                $balance = $order->balance + $order->order_charge;
                $spent = $order->spent - $order->order_charge;
                Order::where('order_id', $order_id)->where('website_id', '=', WEBSITE_ID)
                    ->update([
                        'api_charge' => 0,
                        'order_profit' => 0,
                        'order_status' => 'canceled',
                        'order_error' => '-',
                        'order_charge' => 0,
                        'order_quantity' => 0,
                        'order_remains' => $order->order_quantity,
                    ]);

                Clients::where('client_id', $order->client_id)
                    ->where('website_id', '=', WEBSITE_ID)
                    ->update(['balance' => $balance, 'spent' => $spent]);
            }
        }

        return response()->json(['success' => 'true', 'message' => 'Order Status updated']);
    }

    public function updateRefillOrderStatus(Request $request)
    {

        $order_id = $request->order_id;
        $refill_id = $request->refill_id;
        $status = $request->status;

        $refill_order = Refill::where('refill_id', $refill_id)->where("refill_order_id", $order_id)->where("website_id", WEBSITE_ID)->first();
        $order = Order::leftjoin('clients', 'orders.client_id', '=', 'clients.client_id')
                        ->where('orders.order_id', $order_id)
                        ->where('orders.website_id', '=', WEBSITE_ID)
                        ->where('clients.website_id', '=', WEBSITE_ID)
                        ->select('orders.*', 'clients.balance', 'clients.spent')
                        ->first();
                        
        if ($status == "completed") {
            $order->order_complete = date("Y-m-d H:i:s");
        }
        $order->order_status = $status;
        if($status == "reject"){
            $order->order_status = "canceled";
        }
        if($status == "inprogress"){
            $order->order_status = "refill in-progress";
        }
        
        $order->save();
        $refill_order->update(['refill_status' => $status]);
        // $refill_order->refill_status = $status;
        // $refill_order->save();

        return response()->json(['success' => 'true', 'message' => 'Order Status updated']);
    }

    public function getRefillOrder($refill_id) {
        $refill = Refill::with('service', 'order')->find($refill_id);
        $order_id = $refill->order->order_id;

        $refill_approved = false;
        $check_refill_order_exits = Order::where('refill_order_id', $order_id)->whereNotNull('refill_data')->where('is_refill', true)->first();
        if($check_refill_order_exits){
            $refill_approved = true;
        }

        $refill_details = isset($refill->service->refill_detail) ? $refill->service->refill_detail : null;
        $refill_details = json_decode($refill_details, true);
        $total_quantity = isset($refill_details['refill_minimal_quantity']) ? $refill_details['refill_minimal_quantity'] : 0;
        $refill_percent = isset($refill_details['refill_percent']) ? $refill_details['refill_percent'] : 0;
        $quantity = $total_quantity * $refill_percent / 100;

        $prev_quantity = isset($refill->order->order_quantity) ? $refill->order->order_quantity : 0;
        if($refill){
            $data_ = [
                'refill' => $refill,
                'quantity' => $quantity,
                'prev_quantity' => $prev_quantity,
                'refill_approved' => $refill_approved,
            ];
            $data = [
                'data' => $data_,
                'result' => true,
            ];
            return response()->json($data, 200, []);
        }else{
            $data = [
                'data' => [],
                'result' => false,
            ];
            return response()->json($data, 400, []);
        }
    }

    public function resend($id)
    {
        $order = Order::where("orders.order_id", $id)
            ->where("orders.website_id", WEBSITE_ID)
            ->leftjoin("services", "services.service_id", "=", "orders.service_id")
            ->leftjoin("service_api", "services.service_api", "=", "service_api.id")
            ->first();

        $order_id = 0;

        if ($order->api_type == 1) {
            if ($order->service_package == 1 || $order->service_package == 2 || $order->service_package == 11 || $order->service_package == 12 || $order->service_package == 18) {
                $get_order    = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'quantity' => $order->order_quantity), $order->api_url);
                if (!isset($get_order->order)) {
                    $error    = json_encode($get_order);
                    $order_id = 0;
                } else {
                    $error    = "-";
                    $order_id = $get_order->order;
                }
            } else if ($order->service_package == 3 || $order->service_package == 4) {

                $comments = json_decode($order->order_extras, true)['comments'];

                $get_order    = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'comments' => $comments), $order->api_url);
                if (!isset($get_order->order)) {
                    $error    = json_encode($get_order);
                    $order_id = 0;
                } else {
                    $error    = "-";
                    $order_id = @$get_order->order;
                }
            } else if ($order->service_package == 5) {
                $custom_mention = isset($order->order_extras) && $order->order_extras != "" ? json_decode($order->order_extras, true)['comments'] : "";

                $order = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'quantity' => $order->order_quantity, 'custom_mention' => $custom_mention), $order->api_url);
                if (!isset($order->order)) {
                    $error    = json_encode($order);
                    $order_id = 0;
                } else {
                    $error    = $order->error;
                    $order_id = @$order->order;
                }
            } else if ($order->service_package == 6) {

                $hashtags = json_decode($order->order_extras, true)['comments'];

                $get_order    = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'quantity' => $order->order_quantity, 'hashtag' => $hashtags), $order->api_url);
                if (!isset($get_order->order)) {
                    $error    = json_encode($get_order);
                    $order_id = 0;
                } else {
                    $error    = "-";
                    $order_id = @$get_order->order;
                }
            } else if ($order->service_package == 7) {

                $usernames = json_decode($order->order_extras, true)['comments'];

                $order    = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'quantity' => $order->order_quantity, 'usernames' => $usernames), $order->api_url);
                if (!isset($order->order)) {
                    $error    = json_encode($order);
                    $order_id = 0;
                } else {
                    $error    = "-";
                    $order_id = @$order->order;
                }
            } else if ($order->service_package == 9 || $order->service_package == 22) {

                $username = json_decode($order->order_extras, true)['comments'];

                $order    = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'quantity' => $order->order_quantity, 'username' => $username), $order->api_url);
                if (!isset($order->order)) {
                    $error    = json_encode($order);
                    $order_id = 0;
                } else {
                    $error    = "-";
                    $order_id = @$order->order;
                }
            } else if ($order->service_package == 10) {

                $media = json_decode($order->order_extras, true)['comments'];

                $order    = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'quantity' => $order->order_quantity, 'media' => $media), $order->api_url);
                if (!isset($order->order)) {
                    $error    = json_encode($order);
                    $order_id = 0;
                } else {
                    $error    = "-";
                    $order_id = @$order->order;
                }
            } else if ($order->service_package == 16 || $order->service_package == 17) {
                $usernames = json_decode($order->order_extras, true)['usernames'];
                $hashtags = json_decode($order->order_extras, true)['hashtags'];

                $order    = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'quantity' => $order->order_quantity, 'usernames' => $usernames, 'hashtags' => $hashtags), $order->api_url);
                if (!isset($order->order)) {
                    $error    = json_encode($order);
                    $order_id = 0;
                } else {
                    $error    = "-";
                    $order_id = @$order->order;
                }
            } else if ($order->service_package == 19) {

                $keywords = json_decode($order->order_extras, true)['keywords'];

                $order    = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'quantity' => $order->order_quantity, 'keywords' => $keywords), $order->api_url);
                if (!isset($order->order)) {
                    $error    = json_encode($order);
                    $order_id = 0;
                } else {
                    $error    = "-";
                    $order_id = @$order->order;
                }
            } else if ($order->service_package == 20) {

                $answer_number = json_decode($order->order_extras, true)['answer_number'];

                $order    = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'quantity' => $order->order_quantity, 'answer_number' => $answer_number), $order->api_url);
                if (!isset($order->order)) {
                    $error    = json_encode($order);
                    $order_id = 0;
                } else {
                    $error    = "-";
                    $order_id = @$order->order;
                }
            } else if ($order->service_package == 21) {

                $comments = json_decode($order->order_extras, true)['comments'];
                $username = json_decode($order->order_extras, true)['username'];

                $order    = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'username' => $username, 'comments' => $comments), $order->api_url);
                if (!isset($order->order)) {
                    $error    = json_encode($order);
                    $order_id = 0;
                } else {
                    $error    = "-";
                    $order_id = @$order->order;
                }
            } else if ($order->service_package == 23) {

                $group = json_decode($order->order_extras, true)['comments'];

                $order    = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'group' => $group), $order->api_url);
                if (!isset($order->order)) {
                    $error    = json_encode($order);
                    $order_id = 0;
                } else {
                    $error    = "-";
                    $order_id = @$order->order;
                }
            }

            $orderstatus = null;
            $balance = null;
            if(!isset($order->error)){
                $orderstatus = smm_action(array('key' => $order->api_key, 'action' => 'status', 'order' => $order_id), $order->api_url);
                $balance = smm_action(array('key' => $order->api_key, 'action' => 'balance'), $order->api_url);
            }

            $api_charge = 0;
            if (isset($orderstatus->charge)) {
                $api_charge = $orderstatus->charge;
            }
            
            $currency = isset($balance->currency) ? $balance->currency : null;

            // $settings = DB::connection('mysql')->table('settings')->where('website_id', WEBSITE_ID)->first();

            // if ($currency == "TRY") {
            //     $currencycharge = 1;
            // } elseif ($currency == "USD") {
            //     $currencycharge = $settings->dolar_charge;
            // } elseif ($currency == "EUR") {
            //     $currencycharge = $settings->euro_charge;
            // }
        } elseif ($order->api_type == 3) {

            if ($order->service_package == 1 || $order->service_package == 2) {

                $get_order = fapi_query(array('cmd' => 'orderadd', 'token' => $order->api_key, 'apiurl' => $order->api_url, 'orders' => [['service' => $order->api_service, 'amount' => $order->order_quantity, 'data' => $order->order_url]]));

                if (!$get_order[0][0]['status'] == "error") {
                    $error    = json_encode($get_order);
                    $order_id = "";
                    $api_charge = "0";
                    $currencycharge = 1;
                } else {
                    $error    = "-";
                    $order_id = $get_order[0][0]["id"];
                    $orderstatus = fapi_query(array('cmd' => 'orderstatus', 'token' => $order->api_key, 'apiurl' => $order->api_url, 'orderid' => [$order_id]));
                    $balance    = fapi_query(array('cmd' => 'profile', 'token' => $order->api_key, 'apiurl' => $order->api_url));
                    $api_charge = $orderstatus[$order_id]["order"]["price"];
                    $currency = isset($balance->currency) ? $balance->currency : null;

                    // $settings = DB::table('currency')->where('currency_get', $currency)->first();

                    // if ($currency == "TRY") {
                    //     $currencycharge = 1;
                    // } elseif ($currency == "USD") {
                    //     $currencycharge = $settings->dolar_charge;
                    // } elseif ($currency == "EUR") {
                    //     $currencycharge = $settings->euro_charge;
                    // }
                }
            }
        }

        $currency_data = Currency::where('currency_get', $currency)->first();
        $currencycharge = $currency_data->currency_value;

        $rates = Currency::select(CURRENCY_TABLE . '.*')->get()->pluck('currency_value','currency_get')->toArray();

        $current_setting = Setting::where('website_id', WEBSITE_ID)->first();
        $toCurrency = $current_setting->site_currency;
        
        $fromCurrency = $currency;
      
        if($fromCurrency != $toCurrency){
            $api_charge = convertCurrency($api_charge, $fromCurrency, $toCurrency, $rates);
        }
     
        // $from_currency = $get_order['currency'];
        // if($from_currency != $toCurrency){
        //     $get_order['current_charge'] = convertCurrency($get_order['current_charge'], $from_currency, $toCurrency, $rates);
        //     $get_order['charge'] = convertCurrency($get_order['charge'], $from_currency, $toCurrency, $rates);
        // }

        if(isset($order) && !isset($order->error)){
            $updateArr = [
                "order_api" => $order->id,
                "api_serviceid" => $order->api_service,
                "order_error" => $error,
                "api_orderid" => $order_id,
                "order_detail" => json_encode($get_order),
                // "api_charge" => $api_charge,
                "api_charge" => $api_charge,
                "api_currencycharge" => $currencycharge,
                // "order_profit" => $api_charge
                // "order_profit" => $api_charge * $currencycharge
                "order_profit" => $api_charge
            ];
            Order::where("order_id", $order->order_id)->where("website_id", WEBSITE_ID)->update($updateArr);
    
            // return redirect()->route('admin.orders')->with("success", "Order Resend");
            toastr()->success('Order Resend');
            return redirect()->route('admin.orders');
        }else{
            toastr()->error('Order Not Resend');
            return redirect()->route('admin.orders');
        }

    }

    public function updateorderUrl(Request $request)
    {

        $order_id = $request->order_id;

        $order = Order::where("order_id", $order_id)->where("website_id", WEBSITE_ID)->first();

        $order->order_url = $request->order_url;

        $order->save();

        // return redirect()->route('admin.orders')->with("success", "Order URL updated");
        toastr()->success('Order URL updated');
        return redirect()->route('admin.orders');
    }

    public function update_orders_multi_action(Request $request)
    {
        $orderIds = $request->input('order_ids');
        $status = $request->input('status');

        if (!empty($orderIds)) {
            if ($status == 'pending' || $status == 'inprogress' || $status == 'processing'  || $status == 'completed') {
                $updateData = [];
                $updateData['order_status'] = $status;
                if ($status == 'completed') {
                    $updateData['order_complete'] = date("Y-m-d H:i:s");
                }
                // Order::whereIn('order_id', $orderIds)->where('website_id', '=', WEBSITE_ID)->update($updateData);
                Order::whereIn('order_id', $orderIds)
                ->where('website_id', WEBSITE_ID)
                ->update($updateData);
            } elseif ($status == 'canceled') {
                foreach ($orderIds as $id) {

                    $order = Order::leftjoin('clients', 'orders.client_id', '=', 'clients.client_id')
                        ->where('orders.order_id', $id)
                        ->where('orders.website_id', '=', WEBSITE_ID)
                        ->where('clients.website_id', '=', WEBSITE_ID)
                        ->select('orders.*', 'clients.balance', 'clients.spent')
                        ->first();

                    if ($order) {
                        $balance = $order->balance + $order->order_charge;
                        $spent = $order->spent - $order->order_charge;
                        Order::where('order_id', $id)->where('website_id', '=', WEBSITE_ID)
                            ->update([
                                'api_charge' => 0,
                                'order_profit' => 0,
                                'order_status' => 'canceled',
                                'order_error' => '-',
                                'order_charge' => 0,
                                'order_quantity' => 0,
                                'order_remains' => $order->order_quantity,
                            ]);

                        Clients::where('client_id', $order->client_id)
                            ->where('website_id', '=', WEBSITE_ID)
                            ->update(['balance' => $balance, 'spent' => $spent]);
                    }
                }
            } elseif ($status == 'resend') {
                //$extras = array_keys($orderIds);
                $extrasJson = json_encode($orderIds);

                BulkTask::create([
                    'task_type' => 'bulk_order_resend',
                    'task_extras' => $extrasJson,
                    'task_create_date' => date('Y-m-d'),
                    'website_id' => WEBSITE_ID,
                ]);
            } elseif ($status == 'resend_all') {
                // $limit = 50;

                $orders = Order::where('website_id', WEBSITE_ID)
                    ->where('order_error', '!=', '-')
                    // ->take($limit)
                    ->pluck('order_id');

                $extras = $orders->toArray();

                $extrasJson = json_encode($extras);
                BulkTask::create([
                    'task_type' => 'bulk_order_resend',
                    'task_extras' => $extrasJson,
                    'task_create_date' => date("Y-m-d H:i:s"),
                    'website_id' => WEBSITE_ID,
                ]);
            }
        } else {
            if ($status == 'resend_all') {
                // $limit = 50;

                $orders = Order::where('website_id', WEBSITE_ID)
                    ->where('order_error', '!=', '-')
                    // ->take($limit)
                    ->pluck('order_id');

                $extras = $orders->toArray();

                $extrasJson = json_encode($extras);
                BulkTask::create([
                    'task_type' => 'bulk_order_resend',
                    'task_extras' => $extrasJson,
                    'task_create_date' => date("Y-m-d H:i:s"),
                    'website_id' => WEBSITE_ID,
                ]);
            }
        }

        return response()->json(['success' => 1,'message' => 'Request processed successfully']);
    }

    public function dripfeedOrders($dripfeedId)
    {
        $orders = Order::select('*')
            ->leftjoin('clients', 'orders.client_id', '=', 'clients.client_id')
            ->leftjoin('services', 'orders.service_id', '=', 'services.service_id')
            ->leftjoin('service_api', 'orders.order_api', '=', 'service_api.id')
            ->where('orders.website_id', WEBSITE_ID)
            ->where('orders.dripfeed', 1)
            ->where('orders.dripfeed_id', $dripfeedId)
            ->get();

        dd($orders);
    }

    public function show_order_comments_modal(Request $request)
    {
        $id = $request->input('id');

        $order = Order::where('order_id', $id)
            ->where('website_id', WEBSITE_ID)
            ->first();

        return response()->json([
            'content' => view('admin.orders.show_order_comments_modal', compact('order'))->render(),
            'title' => 'Order Comments'
        ]);
    }

    public function download_comments($id)
    {
        $order = Order::where('order_id', $id)
            ->where('website_id', WEBSITE_ID)
            ->first();

        if ($order) {
            $comments = json_decode($order->order_extras, true)['comments'];

            // Save the comments to a temporary file
            $filePath = public_path('/comments.txt');
            file_put_contents($filePath, $comments);

            // Return the file
            return response()->file($filePath, [
                'Content-Disposition' => 'attachment; filename="comments.txt"'
            ])->deleteFileAfterSend(true);
        } else {
            return redirect()->route('admin.orders')->with('error', 'Order Not Found!!!');
        }
    }

    
    public function createNewOrderRefill(Request $request) {
        $data = $request->all();

        if($data['refill_order_status'] == "disapprove"){
            return redirect()->back();
        }
        $currency = current_currency();
        // $currency_symbol = $currency->currency_symbol;
        // $currency_value = $currency->currency_value;
        
        $website_id = $data['website_id'];

        $defaultCategoryId = "";

        $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', $website_id)->pluck('currency');
        $settings = DB::connection('primary')->table('currency')->where('currency_get', $currency)->first();
        $currencycharge = 1;

        // $postData = (array)$request->post();
        $postData = [
            'category' => $data['category'],    
            'neworder_services' => $data['neworder_services'], // new service which is selected by paid refill order
            'link' => $data['link'], // which is selected by main order    
            'quantity' => $data['quantity'], //quantity approve by admin   
            'refill_percent' => $data['refill_percent'], //set into service for paid refill   
            'website_id' => $data['website_id'], // website id   
            'main_service_id' => $data['main_service_id'], // service id   
            'refill_provider' => $data['refill_provider'], // provider id   
            'refill_client_id' => $data['refill_client_id'], // client id   
            'refill_id' => $data['refill_id'], //refill id
            'refill_order_status' => $data['refill_order_status'], // order status which is set by admin   
        ];

        // $ip               = GetIP(); // Uye ıp
        $service          = htmlspecialchars($postData["main_service_id"]);
        $quantity         = isset($postData["quantity"]) ? htmlspecialchars($postData["quantity"]) : 0;
        // $percentage         = isset($postData["refill_percent"]) ? htmlspecialchars($postData["refill_percent"]) : 100;
        // $quantity = $quantity * $percentage / 100;

        $user = Auth::guard('web')->user();
        if($user == null){
            $user = Clients::where('client_id', $data['refill_client_id'])->first();
        }

        if (!$quantity) {
            $quantity = 0;
        }

        $link = "";
        $order = "";
        if (isset($postData["link"])) {
            $link = filter_var($postData["link"], FILTER_SANITIZE_STRING);
            $link = htmlspecialchars($link); // Sipariş link
            // $medialink  = filter_var($postData["media_link"], FILTER_SANITIZE_STRING);
            // $medialink             = htmlspecialchars($medialink); // Sipariş link
            if (substr($link, -1) == "/") : $link = substr($link, 0, -1);
            endif;
        }

        $username = "";

        if (isset($postData["username"])) {
            $username = filter_var($postData["username"], FILTER_SANITIZE_STRING);
            $username = htmlspecialchars($username);
        }

        $posts   = isset($postData["posts"]) ? htmlspecialchars($postData["posts"]) : null;
        $delay   = isset($postData["delay"]) ? htmlspecialchars($postData["delay"]) : null;
        $otoMin  = isset($postData["min"]) ? htmlspecialchars($postData["min"]) : null;
        $otoMax = isset($postData["max"]) ? htmlspecialchars($postData["max"]) : null;

        $enddate   = (isset($postData["expiry"])) ? htmlspecialchars($postData["expiry"]) : null;
        $comments = (isset($postData["comments"])) ? htmlspecialchars(filter_var($postData["comments"], FILTER_SANITIZE_STRING)) : "";
        $runs     = (isset($postData["runs"])) ? htmlspecialchars($postData["runs"]) : 1;
        if (!isset($runs)) {
            $runs = 1;
        }
        $interval = (isset($postData["interval"])) ? htmlspecialchars($postData["interval"]) : ''; // dripfeed gecikme süresi

        $dripfeedon = (isset($postData["check"]) && $postData["check"] == "on") ? 1 : 0; // dripfeed aktif
        $expiry = (isset($postData["expiry"])) ? htmlspecialchars(date("d/m/Y", strtotime($postData["expiry"]))) : null;

        $subscriptions = 1;

        $service_detail = Services::where("service_id", $service)->where("website_id", $website_id)->first();
        // dd($service_detail);

        $now_order_id = 1;
        $last_order = Order::orderBy("order_id", "DESC")->first();

        if (!empty($last_order)) {
            $now_order_id = $last_order->order_id + 1;
        }

        // $category_detail = Category::where("category_id", $service_detail->category_i)->where("website_id", WEBSITE_ID)->first();
        $currency_detail = current_currency();
        $extras = "";
        if ($service_detail->service_api != 0) {
            $service_detail->service_api = $data['refill_provider'];
            $api_detail = ServiceApi::where("id", $service_detail->service_api)->where("website_id", $website_id)->first();
        }

        if ($service_detail->service_package == 2) {
            $quantity = $service_detail->service_min;
            $price    = service_price($service_detail->service_id, $data['refill_client_id']);
            $extras   = "";
        } elseif ($service_detail->service_package == 3 || $service_detail->service_package == 4 || $service_detail->service_package == 6) {
            $quantity = count(explode("\n", $comments)); // count custom comments
            $extras   = json_encode(["comments" => $comments]);
        } elseif ($service_detail->service_package == 6) {
            $quantity = count(explode("\n", $comments)); // count custom comments
            $extras   = json_encode(["comments" => $comments]);
            $price    = service_price($service_detail->service_id, $data['refill_client_id']) * $quantity;
        } elseif ($service_detail->service_package == 7) {
            //$quantity = count(explode("\n",$comments));// count custom comments
            // $extras   = json_encode(["comments"=>$comments]);
        } elseif ($service_detail->service_package == 9) {
            //$quantity = count(explode("\n",$comments));// count custom comments
            //$extras   = json_encode(["comments"=>$comments]);
        } elseif ($service_detail->service_package == 10) {
            //$quantity = count(explode("\n",$comments));// count custom comments
            //$extras   = json_encode(["comments"=>$comments]);
        } elseif ($service_detail->service_package == 11 ||  $service_detail->service_package == 12 ||  $service_detail->service_package == 13) {
            //$otoMin           = $service_detail->service_min;
            //$otoMax           = $service_detail->service_max;
            $extras           = "";
            $quantity         = $otoMin; // Sipariş miktarı
            $link             = $username; // Sipariş link
            $subscriptions    = 2;
            $price            = 0;
        } elseif ($service_detail->service_package == 14 ||  $service_detail->service_package == 15) {
            $extras           = "";
            $link             = $username; // Sipariş link
            $subscriptions    = 2;
            $quantity         = $service_detail->service_min;
            $price            = service_price($service_detail->service_id, $data['refill_client_id']);
            $posts            = $service_detail->service_autopost;
            $delay            = 0;
            $time             = '+' . $service_detail->service_autotime . ' days';
            $expiry           = date('Y-m-d H:i:s', strtotime($time));
            $otoMin           = $service_detail->service_min;
            $otoMax           = $service_detail->service_min;
        } elseif ($service_detail->service_package == 16 ||  $service_detail->service_package == 17) {
            $hashtags = (isset($postData["hashtags"])) ? htmlspecialchars($postData["hashtags"]) : '';
            $extras = json_encode(["usernames" => $comments, "hashtags" => $hashtags]);
        } elseif ($service_detail->service_package == 19) {
            $extras = json_encode(["keywords" => $comments]);
        } elseif ($service_detail->service_package == 20) {
            $extras = json_encode(["answer_number" => $comments]);
        } else {
            $extras = "";
        }

        if ($service_detail->service_package == 14 || $service_detail->service_package == 15) {
            $price = service_price($service_detail->service_id, $data['refill_client_id']);
        } elseif ($service_detail->service_package != 2 && $service_detail->service_package != 11 && $service_detail->service_package != 12 && $service_detail->service_package != 13) {
            $price = (service_price($service_detail->service_id, $data['refill_client_id']) / 1000) * $quantity;
        }

        if ($service_detail->service_package == 14 || $service_detail->service_package == 15) {
            $subscriptions_status = "limit";
            $expiry               = date("Y-m-d", strtotime('+' . $service_detail->service_autotime . ' days'));
        } else {
            $subscriptions_status = "active";
        }

        if ($dripfeedon == 1) {
            $dripfeedon             = '2';
            $dripfeed_totalquantity = $quantity * $runs; //dripfeed toplam gönderim miktarı
            $dripfeed_totalcharges  = service_price($service_detail->service_id, $data['refill_client_id']) * $dripfeed_totalquantity / 1000;
            $price                  = service_price($service_detail->service_id, $data['refill_client_id']) * $dripfeed_totalquantity / 1000;
        } else {
            $dripfeedon             = 1;
            $dripfeed_totalcharges  = "";
            $dripfeed_totalquantity = "";
        }

        if ($service_detail->want_username == 2) {
            $private_type = "username";
            $rows = Order::where("order_url", $link)
                ->where(function ($query) {
                    $query->where('order_status', "pending");
                    $query->where('order_status', "inprogress");
                    $query->where('order_status', "processing");
                })
                ->where("dripfeed", 1)
                ->where("subscriptions_type", 1)
                ->where("website_id", $website_id)
                ->get();

            $countRow = count($rows);
        } else {
            $private_type = "url";
            $linkSearch = '';
            if (substr($link, 0, 7) == "http://") {
                $linkSearch = substr($link, 7);
            }
            if (substr($linkSearch, 0, 8) == "https://") {
                $linkSearch = substr($linkSearch, 8);
            }
            if (substr($linkSearch, 0, 4) == "www.") {
                $linkSearch = substr($link, 4);
            }

            $rows = Order::where("order_url", 'like', '%' . $linkSearch . '%')
                ->where(function ($query) {
                    $query->where('order_status', "pending");
                    $query->where('order_status', "inprogress");
                    $query->where('order_status', "processing");
                })
                ->where("dripfeed", 1)
                ->where("subscriptions_type", 1)
                ->where("website_id", $website_id)
                ->get();

            $countRow = count($rows);
        }

        if ($service_detail->start_count == "none") {
            $start_count = "0";
        } else {
            $start_count = instagramCount(["type" => $private_type, "url" => $link, "search" => $service_detail->start_count]);
        }

        $refill_data = [];
        $refill_data['refill_name'] = "paid_order";
        $refill_data['refill_id'] = $data['refill_id'];
        $refill_data['refill_order_status'] = $data['refill_order_status'];
        $refillString = json_encode($refill_data);

        $error = "";
        if ($service_detail->service_type == 1) {
            $error    = 1;
            $errorText = "Service Deactive";
        } elseif ($service_detail->service_package == 1 && (empty($link) || empty($quantity))) {
            $error    = 1;
            $errorText = "You must fill in all fields.";
        } elseif ($service_detail->service_package == 2 && empty($link)) {
            $error    = 1;
            $errorText = "You must fill in all fields.";
        } elseif ($service_detail->service_package == 3 && (empty($link) || empty($comments))) {
            $error    = 1;
            $errorText = "You must fill in all fields.";
        } elseif (($service_detail->service_package == 14 || $service_detail->service_package == 15) && empty($username)) {
            $error    = 1;
            $errorText = "You must fill in all fields.";
        } elseif ($service_detail->service_package == 4 && (empty($link) || empty($comments))) {
            $error    = 1;
            $errorText = "You must fill in all fields.";
        } elseif (($service_detail->service_package == 1 || $service_detail->service_package == 2 || $service_detail->service_package == 3 || $service_detail->service_package == 4) && $quantity < $service_detail->service_min) {
            $error    = 1;
            $errorText = str_replace("{min}", $service_detail->service_min, "Min Order : {min}");
        } elseif (($service_detail->service_package == 1 || $service_detail->service_package == 2 || $service_detail->service_package == 3 || $service_detail->service_package == 4) && $quantity > $service_detail->service_max) {
            $error    = 1;
            $errorText = str_replace("{max}", $service_detail["service_max"], "Max Order : {max}");
        } elseif ($dripfeedon == '2' && (empty($runs) || empty($interval))) {
            $error    = 1;
            $errorText = "You must fill in all fields.";
        } elseif ($dripfeedon == '2' && $dripfeed_totalquantity > $service_detail->service_max) {
            $error    = 1;
            $errorText = str_replace("{max}", $service_detail["service_max"], "Max Order : {max}");
        } elseif (($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) && empty($username)) {
            $error    = 1;
            $errorText = "You must fill in all fields.";
        } elseif (($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) && empty($otoMin)) {
            $error    = 1;
            $errorText = "You must fill in all fields.";
        } elseif (($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) && empty($otoMax)) {
            $error    = 1;
            $errorText = "You must fill in all fields.";
        } elseif (($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) && empty($posts)) {
            $error    = 1;
            $errorText = "You must fill in all fields.";
        } elseif (($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) && $otoMax < $otoMin) {
            $error    = 1;
            $errorText = "The minimum amount cannot be greater than the maximum amount.";
        } elseif (($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) && $otoMin < $service_detail->service_min) {
            $error    = 1;
            $errorText = str_replace("{min}", $service_detail["service_min"], "Min Order : {min}");
        } elseif (($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) && $otoMax > $service_detail->service_max) {
            $error    = 1;
            $errorText = str_replace("{max}", $service_detail["service_max"], "Max Order : {max}");
        } elseif (instagramProfilecheck(["type" => $private_type, "url" => $link, "return" => "private"]) && $service_detail->instagram_private == 2) {
            $error    = 1;
            $errorText = "Profile Secret";
        } elseif ($service_detail->instagram_second == 1 && $countRow && ($service_detail->service_package != 11 && $service_detail->service_package != 12 && $service_detail->service_package != 13 && $service_detail->service_package != 14 && $service_detail->service_package != 15)) {
            $error    = 1;
            $errorText = "You cannot enter a new order on the link with shipping.";
        } elseif (($price > $user->balance) && $user->balance_type == 2) {
            $error    = 1;
            $errorText = "You don't have enough balance.";
        } elseif (($price > $user->balance + $user->debit_limit) && $price > $user->debit_limit && $user->balance_type == 1) {
            $error    = 1;
            $errorText = "You don't have enough balance or debit limit.";
        } else {
            $order_quantity = $quantity;
            if ($service_detail->overflow > 0) {
                $order_quantity = ($quantity / 100) * $service_detail->overflow;
                $order_quantity = $quantity + $order_quantity;
            }

            if ($service_detail->downflow > 0) {
                $order_quantity = ($quantity / 100) * $service_detail->downflow;
                $order_quantity = $quantity - $order_quantity;
            }

            if ($service_detail->service_api == 0) {
                $insertArr = [
                    'order_id' => $now_order_id,
                    'order_start' => $start_count,
                    'order_profit' => $price,
                    'order_error' => "-",
                    "client_id" => $user->client_id,
                    "service_id" => $service_detail->service_id,
                    "order_quantity" => $quantity,
                    "order_charge" => $price,
                    "order_url" => $link,
                    "order_status" => 'pending',
                    "order_create" => date("Y.m.d H:i:s"),
                    "order_extras" => $extras,
                    "last_check" => date("Y.m.d H:i:s"),
                    "subscriptions_status" => $subscriptions_status,
                    "subscriptions_type" => $subscriptions,
                    "subscriptions_username" => $username,
                    "subscriptions_posts" => $posts,
                    "subscriptions_delay" => $delay,
                    "subscriptions_min" => $otoMin,
                    "subscriptions_max" => $otoMax,
                    "subscriptions_expiry" => $enddate,
                    "website_id" => $website_id,
                    "is_refill" => true,
                    "refill_order_id" => $data['refill_order_id'],
                    "refill_data" => $refillString,
                ];

                $insert = Order::create($insertArr);

                $refill = Refill::where('refill_id', $data['refill_id'])->first();
                $refill->refill_status = "in-progress";
                $refill->save();

                if ($insert) {
                    $last_id = $insert->order_id;
                    // order created send mail to admin
                    //$this->sendOrderCreationMail($now_order_id);
                }

                $newBalance = $user->balance - $price;
                if ($newBalance < 0) {
                    $remainingDebit = abs($newBalance);
                    $newDebitLimit = $user->debit_limit - $remainingDebit;
                    if ($newDebitLimit >= 0) {
                        $user->debit_limit = $newDebitLimit;
                    } else {
                        $user->debit_limit = 0;
                    }
                }
                $spent = $user->spent + $price;

                $updateArr = [
                    "balance" => $newBalance,
                    "debit_limit" => $user->debit_limit,
                    "spent" => $spent
                ];

                User::where("client_id", $user->client_id)->where("website_id", $website_id)->update($updateArr);

                // $insertArr = [
                //     "client_id" => $user->client_id,
                //     "action" => "A refill order worth has been placed #" . $last_id,
                //     "report_ip" => GetIP(),
                //     "report_date" => date("Y-m-d H:i:s"),
                //     "website_id" => $website_id
                // ];

                // ClientReport::create($insertArr);

                $order_data = [
                    'success' => 1,
                    'id' => $last_id,
                    "service" => $service_detail->service_name,
                    "link" => $link,
                    "quantity" => $quantity,
                    "price" => $price * $currency_detail->currency_value,
                    "balance" => $user->balance * $currency_detail->currency_value
                ];

                $defaultCategoryId = $service_detail->category_id;
                Session::flash('defaultCategoryId', $defaultCategoryId);
                Session::flash('order_details', $order_data);



                return redirect()->back();
            } else {

                if ($api_detail->api_type == 1) {

                    ## Standart api başla ##
                    $service_detail->api_service = $data['neworder_services'];
                    if ($service_detail->service_package == 1 || $service_detail->service_package == 2) {
                        ## Standart başla ##
                        $order    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'quantity' => $order_quantity), $api_detail->api_url);

                        if (@!$order->order) {
                            $error    = json_encode($order);
                            $order_id = "";
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                        ## Standart bitti ##
                    } elseif ($service_detail->service_package == 3 || $service_detail->service_package == 4) {
                        ## Custom comments başla ##
                        $order    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'comments' => $comments), $api_detail->api_url);
                        if (@!$order->order) {
                            $error    = json_encode($order);
                            $order_id = "";
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }

                        ## Custom comments bitti ##
                    } elseif ($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13 || $service_detail->service_package == 14 || $service_detail->service_package == 15 || $service_detail->service_package == 18) {

                        $order    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'username' => $link, 'min' => $otoMin, 'max' => $otoMax, 'posts' => $posts, 'old_posts' => "0", 'delay' => $delay, 'expiry' => $expiry), $api_detail->api_url);

                        $quantity = $otoMin;
                        if (@!$order->order) {
                            $error    = json_encode($error);
                            $order_id = "";
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                    } else if ($service_detail->service_package == 5) {

                        $custom_mention = $comments;

                        $order    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'quantity' => $order_quantity, 'custom_mention' => $custom_mention), $api_detail->api_url);
                        if (!isset($order->order)) {
                            $error    = json_encode($order);
                            $order_id = 0;
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                    } else if ($service_detail->service_package == 6) {

                        $hashtags = $comments;

                        $order    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'quantity' => $order_quantity, 'hashtag' => $hashtags), $api_detail->api_url);
                        if (!isset($order->order)) {
                            $error    = json_encode($order);
                            $order_id = 0;
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                    } else if ($service_detail->service_package == 7) {

                        $usernames = $comments;

                        $order    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'quantity' => $order_quantity, 'usernames' => $usernames), $api_detail->api_url);
                        if (!isset($order->order)) {
                            $error    = json_encode($order);
                            $order_id = 0;
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                    } else if ($service_detail->service_package == 9 || $service_detail->service_package == 22) {

                        $username = $comments;

                        $order    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'quantity' => $order_quantity, 'username' => $username), $api_detail->api_url);
                        if (!isset($order->order)) {
                            $error    = json_encode($order);
                            $order_id = 0;
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                    } else if ($service_detail->service_package == 10) {

                        $media = $comments;

                        $order    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'quantity' => $order_quantity, 'media' => $media), $api_detail->api_url);
                        if (!isset($order->order)) {
                            $error    = json_encode($order);
                            $order_id = 0;
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                    } else if ($service_detail->service_package == 16 || $service_detail->service_package == 17) {

                        $usernames = $comments;

                        $order    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'quantity' => $order_quantity, 'usernames' => $usernames, 'hashtags' => $hashtags), $api_detail->api_url);
                        if (!isset($order->order)) {
                            $error    = json_encode($order);
                            $order_id = 0;
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                    } else if ($service_detail->service_package == 19) {

                        $keywords = $comments;

                        $order    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'quantity' => $order_quantity, 'keywords' => $keywords), $api_detail->api_url);
                        if (!isset($order->order)) {
                            $error    = json_encode($order);
                            $order_id = 0;
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                    } else if ($service_detail->service_package == 20) {

                        $answer_number = $comments;

                        $order    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'quantity' => $order_quantity, 'answer_number' => $answer_number), $api_detail->api_url);
                        if (!isset($order->order)) {
                            $error    = json_encode($order);
                            $order_id = 0;
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                    } else if ($service_detail->service_package == 21) {

                        $comments = $comments;

                        $order    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'username' => $username, 'comments', $comments), $api_detail->api_url);
                        if (!isset($order->order)) {
                            $error    = json_encode($order);
                            $order_id = 0;
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                    } else if ($service_detail->service_package == 23) {

                        $group = $comments;

                        $order    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'group', $group), $api_detail->api_url);
                        if (!isset($order->order)) {
                            $error    = json_encode($order);
                            $order_id = 0;
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                    }

                    if (isset($order_id) && $order_id > 0) {

                        $orderstatus = smm_action(array('key' => $api_detail->api_key, 'action' => 'status', 'order' => $order_id), $api_detail->api_url);
                        $balance    = smm_action(array('key' => $api_detail->api_key, 'action' => 'balance'), $api_detail->api_url);

                        $api_charge = 0;
                        if (isset($orderstatus->charge)) {
                            $api_charge = $orderstatus->charge;
                        }
                        // dd($balance);

                        if (!isset($balance->currency)) {
                            $error    = json_encode($balance);
                            $order_id = "";
                        } else {
                            $currency   = $balance->currency;
                            // $currencycharge = 1;
                            // if ($currency == "TRY") {
                            //     $currencycharge = 1;
                            // } elseif ($currency == "USD") {
                            //     $currencycharge = $settings->currency_value;
                            // } elseif ($currency == "EUR") {
                            //     $currencycharge = $settings->currency_value;
                            // }
                            $currency_data = Currency::where('currency_get', $currency)->first();
                            $currencycharge = $currency_data->currency_value;
                           
                            $balance = $balance->balance;
                        }
                    }
                } elseif ($api_detail->api_type == 3) {

                    if ($service_detail->service_package == 1 || $service_detail->service_package == 2) {
                        ## Standart başla ##
                        $order    = fapi_query(array('cmd' => 'orderadd', 'token' => $api_detail->api_key, 'apiurl' => $api_detail->api_url, 'orders' => [['service' => $service_detail->api_service, 'amount' => $order_quantity, 'data' => $link]]));
                        if (@$order[0][0]['status'] == "error") {
                            $error    = json_encode($order);
                            $order_id = "";
                            $api_charge = "0";
                            $currencycharge = 1;
                        } else {
                            $error    = "-";
                            $order_id = @$order[0][0]["id"];
                            $orderstatus = fapi_query(array('cmd' => 'orderstatus', 'token' => $api_detail->api_key, 'apiurl' => $api_detail->api_url, 'orderid' => [$order_id]));
                            $balance    = fapi_query(array('cmd' => 'profile', 'token' => $api_detail->api_key, 'apiurl' => $api_detail->api_url));
                            $api_charge = $orderstatus[$order_id]["order"]["price"];
                            $currency   = "TRY";
                            $currency_data = Currency::where('currency_get', $currency)->first();
                            $currencycharge = $currency_data->currency_value;
                           
                            // if ($currency == "TRY") {
                            //     $currencycharge = 1;
                            // } elseif ($currency == "USD") {
                            //     $currencycharge = $settings->currency_value;
                            // } elseif ($currency == "EUR") {
                            //     $currencycharge = $settings->currency_value;
                            // }
                        }
                        ## Standart bitti ##
                    } elseif ($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) {

                        $error    = "-";
                        $order_id = "";
                    }
                }

                if ($dripfeedon == '2') {
                    if (empty($api_charge)) {
                        $api_charge = 0;
                    }
                    if (empty($order_id)) {
                        $order_id = 0;
                    }
                    if (empty($posts)) {
                        $posts = 0;
                    }
                    if (empty($delay)) {
                        $delay = 0;
                    }
                    if (empty($otoMin)) {
                        $otoMin = 0;
                    }
                    if (empty($otoMax)) {
                        $otoMax = 0;
                    }
                    if (empty($expiry)) {
                        $expiry = 0;
                    }

                    $currency_data = Currency::where('currency_get', $currency)->first();
                    $currencycharge = $currency_data->currency_value;
                    $rates = Currency::select(CURRENCY_TABLE . '.*')->get()->pluck('currency_value','currency_get')->toArray();
                    $current_setting = Setting::where('website_id', WEBSITE_ID)->first();
                    $toCurrency = $current_setting->site_currency;
                    $fromCurrency = $currency;
                    $apiCharge = convertCurrency($api_charge, $toCurrency, $fromCurrency, $rates);

                    $insertArr = [
                        'order_id' => $now_order_id,
                        "order_start" => $start_count,
                        "order_error" => "-",
                        "client_id" => $user->client_id,
                        "api_orderid" => 0,
                        "service_id" => $service_detail->service_id,
                        "order_quantity" => $quantity,
                        "order_charge" => $price,
                        "order_url" => $link,
                        "order_create" => date("Y.m.d H:i:s"),
                        "order_extras" => $extras,
                        "last_check" => date("Y.m.d H:i:s"),
                        "order_api" => $api_detail->id,
                        "api_serviceid" => $service_detail->api_service,
                        "dripfeed" => $dripfeedon,
                        "dripfeed_totalcharges" => $dripfeed_totalcharges,
                        "dripfeed_runs" => $runs,
                        "dripfeed_interval" => $interval,
                        "dripfeed_totalquantity" => $dripfeed_totalquantity,
                        "dripfeed_delivery" => 1,
                        "website_id" => $website_id,
                        "order_profit" => $apiCharge,
                        "is_refill" => true,
                        "refill_order_id" => $data['refill_order_id'],
                        "refill_data" => $refillString
                    ];

                    $insert = Order::create($insertArr);

                    $refill = Refill::where('refill_id', $data['refill_id'])->first();
                    $refill->refill_status = "in-progress";
                    $refill->save();

                    $last_id = "";
                    if ($insert) {
                        $last_id = $insert->order_id;
                        $now_order_id += 1;
                        // order created send mail to admin
                        //$this->sendOrderCreationMail($last_id);
                    }
                    $dripfeed_id = $last_id;
                } else {
                    $dripfeed_id  = 0;
                }
                if (empty($api_charge)) {
                    $api_charge = 0;
                }
                if (empty($order_id)) {
                    $order_id = 0;
                }
                if (empty($posts)) {
                    $posts = 0;
                }
                if (empty($delay)) {
                    $delay = 0;
                }
                if (empty($otoMin)) {
                    $otoMin = 0;
                }
                if (empty($otoMax)) {
                    $otoMax = 0;
                }
                if (empty($expiry)) {
                    $expiry = 0;
                }

                $currency_data = Currency::where('currency_get', $currency)->first();
                $currencycharge = $currency_data->currency_value;
                $rates = Currency::select(CURRENCY_TABLE . '.*')->get()->pluck('currency_value','currency_get')->toArray();
                $current_setting = Setting::where('website_id', WEBSITE_ID)->first();
                $toCurrency = $current_setting->site_currency;
                $fromCurrency = $currency;
                $apiCharge = convertCurrency($api_charge, $toCurrency, $fromCurrency, $rates);

                $insertArr = [
                    "order_id" => $now_order_id,
                    "order_start" => $start_count,
                    "order_error" => $error,
                    "order_detail" => json_encode($order),
                    "client_id" => $user->client_id,
                    "api_orderid" => $order_id,
                    "service_id" => $service_detail->service_id,
                    "order_quantity" => $quantity,
                    "order_charge" => $price / $runs,
                    "order_url" => $link,
                    "order_create" => date("Y.m.d H:i:s"),
                    "order_extras" => $extras,
                    "last_check" => date("Y.m.d H:i:s"),
                    "order_api" => $api_detail->id,
                    "api_serviceid" => $service_detail->api_service,
                    "subscriptions_status" => $subscriptions_status,
                    "subscriptions_type" => $subscriptions,
                    "subscriptions_username" => $username,
                    "subscriptions_posts" => $posts,
                    "subscriptions_delay" => $delay,
                    "subscriptions_min" => $otoMin,
                    "subscriptions_max" => $otoMax,
                    "subscriptions_expiry" => $enddate,
                    "dripfeed_id" => $dripfeed_id,
                    "api_charge" => $api_charge,
                    "api_currencycharge" => $currencycharge,
                    "order_profit" => $apiCharge,
                    "website_id" => $website_id,
                    "is_refill" => true,
                    "refill_order_id" => $data['refill_order_id'],
                    "refill_data" => $refillString
                ];

                $insert = Order::create($insertArr);

                $refill = Refill::where('refill_id', $data['refill_id'])->first();
                $refill->refill_status = "in-progress";
                $refill->save();

                //dd($insert);
                if ($insert) {
                    $last_id = $insert->order_id;
                    // order created send mail to admin
                    //$this->sendOrderCreationMail($last_id);
                }

                $newBalance = $user->balance - $price;
                if ($newBalance < 0) {
                    $remainingDebit = abs($newBalance);
                    $newDebitLimit = $user->debit_limit - $remainingDebit;
                    if ($newDebitLimit >= 0) {
                        $user->debit_limit = $newDebitLimit;
                    } else {
                        $user->debit_limit = 0;
                    }
                }
                $spent = $user->spent + $price;

                $updateArr = [
                    "balance" => $newBalance,
                    "debit_limit" => $user->debit_limit,
                    "spent" => $spent
                ];

                User::where("client_id", $user->client_id)->where("website_id", $website_id)->update($updateArr);

                // $insertArr = [
                //     "client_id" => $user->client_id,
                //     "action" => "A new order worth $" . $price . " has been placed #" . $last_id,
                //     "report_ip" => GetIP(),
                //     "report_date" => date("Y-m-d H:i:s"),
                //     "website_id" => $website_id
                // ];

                // ClientReport::create($insertArr);
                $order_data = ['success' => 1, 'id' => $last_id, "service" => $service_detail->service_name, "service_id" => $service_detail->service_id, "category_id" => $service_detail->category_id, "link" => $link, "quantity" => $quantity, "price" => $price * $currency_detail->currency_value, "balance" => $user->balance * $currency_detail->currency_value];
                Session::flash('order_details', $order_data);

                $defaultCategoryId = $service_detail->category_id;
                Session::flash('defaultCategoryId', $defaultCategoryId);
                return redirect()->back();
                /* api ile sipariş - bitir */
            }
            /* Sipariş ver - bitir */
        }

        if($error == 1){
            $response = [
                'success' => 0,
                'message' => $errorText,
            ];
            return response()->json($response, 400, []);
        }else{
            $response = [
                'success' => 1,
                'message' => 'Success',
            ];
            return response()->json($response, 200, []);
        }
    }
}
