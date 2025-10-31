<?php

namespace App\Http\Controllers;

use App\Models\Pages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Refill;
use App\Models\Setting;
use Illuminate\Support\Facades\Validator;
use DB;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class RefillController extends Controller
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
        if (Auth::guard('web')->check()) {
            $user =  Auth::guard('web')->user();

            $currency_detail = current_currency();
            $currency_symbol = $currency_detail->currency_symbol;
            $currency_value = $currency_detail->currency_value;

            if (empty($currency_detail->currency_value)) {
                $currency_detail->currency_value = 1;
            }

            $curr = $currency_detail->currency_value;

            if ($request->ajax()) {

                $status = (!empty($request->filter_status)) ? $request->filter_status : '';

                $data = Refill::join('services', 'refill.refill_service_id', '=', 'services.service_id')
                    ->join('orders', 'refill.refill_order_id', '=', 'orders.order_id')
                    ->where("refill.website_id", WEBSITE_ID)
                    ->where("refill.refill_client_id", $user->client_id);
                if ($status != '') {
                    $data->where('orders.refill_status', $status);
                }
                $data = $data->orderBy("orders.order_id", "DESC")->get();

                return DataTables::of($data)

                    ->addColumn('ID', function ($row) {
                        return $row['refill_id'];
                    })
                    ->addColumn('order_id', function ($row) {
                        return $row['refill_order_id'];
                    })
                    ->addColumn('start_count', function ($row) {
                        return $row['order_start'];
                    })
                    ->addColumn('Quantity', function ($row) {
                        return $row['order_quantity'];
                    })
                    ->addColumn('Remains', function ($row) {
                        return $row['order_remains'];
                    })
                    ->addColumn('link', function ($row) {
                        return $row['order_url'];
                    })
                    ->addColumn('service', function ($row) {
                        return $row['service_name'];
                    })
                    ->addColumn('status', function ($row) {
                        return ucfirst(strtolower($row['refill_status']));
                    })
                    ->addColumn('created', function ($row) {
                        return Carbon::parse($row['refill_created'])->format('Y-m-d H:i A');
                    })
                    ->make(true);
            } else {
                $status = '';
                if ($id) {
                    $status =  $id;
                }
                $data = Refill::join('services', 'refill.refill_service_id', '=', 'services.service_id')
                    ->join('orders', 'refill.refill_order_id', '=', 'orders.order_id')
                    ->where("refill.website_id", WEBSITE_ID)
                    ->where("refill.refill_client_id", $user->client_id);
                if ($status != '') {
                    $data->where('refill.refill_status', $status);
                }
                $data = $data->orderBy("orders.order_id", "DESC")->get();
            }

            $pageContent = Pages::join('pages_content', 'pages_content.page_id', '=', 'pages.page_id')
                ->where('pages.page_get', "refills")
                ->where('pages_content.website_id', WEBSITE_ID)
                ->first();
            $settings = Setting::where('website_id', WEBSITE_ID)->first();
            if ($settings->site_theme) {
                return view($settings->site_theme . '.refills', compact('pageContent', 'settings', 'data'));
            } else {
                return view('refills', compact('pageContent', 'settings'));
            }
        } else {
            return redirect('login');
        }
    }
}
