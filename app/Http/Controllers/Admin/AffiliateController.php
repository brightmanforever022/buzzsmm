<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Payout;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Lang;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AffiliateController extends Controller
{
    public function index(Request $request)
    {
        $access = Session::get('access');  
        $access = json_decode($access);

        if(isset($access->additionals_affiliates) && $access->additionals_affiliates == 1){
        $currency = current_currency();

        if ($request->ajax()) {

            $total_visits = User::where("website_id", WEBSITE_ID)
                ->where("pending_referrals","!=",0)
                ->orderBy("total_visits", "desc")
                ->get();

            return DataTables::of($total_visits)
                ->addColumn('client_id', function ($row) {
                    return (!empty($row->client_id)) ? $row->client_id : '';
                })
                ->addColumn('username', function ($row) {
                    return (!empty($row->username)) ? $row->username : '';
                })
                ->addColumn('affiliate_status', function ($row) {
                    $status = "Disabled";
                    if ($row->affiliate_status == "1") {
                        $status =  "Enabled";
                    }
                    return $status;
                })
                ->addColumn('total_visits', function ($row) {
                    return (!empty($row->total_visits)) ? $row->total_visits : '';
                })
                ->addColumn('pending_referrals', function ($row) {
                    return (!empty($row->pending_referrals)) ? $row->pending_referrals : '';
                })
                ->addColumn('successful_referrals', function ($row) {
                    return (!empty($row->username)) ? $row->successful_referrals : '';
                })
                ->addColumn('conversion_rate', function ($row) {
                    $rate = 0;
                    if ($row->total_visits != "0") {
                        $rate = ($row->successful_referrals / $row->total_visits) * 100;
                    }
                    return $rate . '%';
                })
                ->addColumn('total_earnings', function ($row) use ($currency) {
                    return (!empty($row->total_earnings)) ? $currency->currency_symbol . ' ' . getCurrentCurrencyExchnage($row->total_earnings, $currency->currency_value) : '';
                })
                ->addColumn('available_earnings', function ($row) use ($currency) {
                    return (!empty($row->available_earnings)) ? $currency->currency_symbol . ' ' . getCurrentCurrencyExchnage($row->available_earnings, $currency->currency_value) : '';
                })
                ->addColumn('status', function ($row) {
                    $html = "";
                    if ($row->affiliate_status == "0") {
                        $html = '<a class="btn btn-success btn-sm" href="' . url('admin/affiliates/status/' . $row->client_id) . '">Enable</a>';
                    } else {
                        $html = '<a class="btn btn-danger btn-sm" href="' . url('admin/affiliates/status/' . $row->client_id) . '">Disable</a>';
                    }
                    return $html;
                    // $html = '<label class="switch">
                    //             <input type="checkbox" data-url="' . url('admin/affiliates/status/' . $row->client_id) . '" ' . ($row->affiliate_status == "1" ? 'checked' : '') . '>
                    //             <span class="slider round"></span>
                    //          </label>';
                    // return $html;
                })
                ->rawColumns(['status'])
                ->make(true);
        }
        $action = "affiliates";
        return view('admin.affiliates.index', compact('action'));
    }else{
        return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
    }
    }

    public function referrals(Request $request)
    {
        $currency = current_currency();

        if ($request->ajax()) {
            $ref_logs =  DB::connection('mysql')->table('clients')
                ->select('client_id', 'referral_id', 'username', 'referral_payments', 'total_commission')
                ->where('referral_id', '!=', '')
                ->where('website_id', WEBSITE_ID)
                ->orderby('client_id', 'DESC')
                ->get();

            $ref_logsList = [];

            foreach ($ref_logs as $ref_log) {
                $o['client_id']   = $ref_log->client_id;

                $reff = DB::connection('mysql')->table('clients')
                    ->select('username')
                    ->where('affiliate_id', $ref_log->referral_id)
                    ->where('website_id', WEBSITE_ID)
                    ->first();

                if ($reff != null) {
                    $o['affiliate']  = $reff->username;
                    $o['referral']   = $ref_log->username;
                    $o['payments']   = $ref_log->referral_payments;
                    $o['commission']  = $currency->currency_symbol . ' ' . getCurrentCurrencyExchnage($ref_log->total_commission, $currency->currency_value);
                }

                array_push($ref_logsList, $o);
            }

            return DataTables::of($ref_logsList)
                ->addColumn('user_id', function ($row) {
                    return (!empty($row['client_id'])) ? $row['client_id'] : '';
                })
                ->addColumn('affiliate', function ($row) {
                    return (!empty($row['affiliate'])) ? $row['affiliate'] : '';
                })
                ->addColumn('referral', function ($row) {
                    return (!empty($row['referral'])) ? $row['referral'] : '';
                })
                ->addColumn('payments', function ($row) {
                    return (!empty($row['payments'])) ? $row['payments'] : '';
                })
                ->addColumn('commission', function ($row) {
                    return (!empty($row['commission'])) ? $row['commission'] : '';
                })
                ->rawColumns(['user_id', 'affiliate', 'referral', 'payments', 'commission'])
                ->make(true);
        }
        $action = "referrals";
        return view('admin.affiliates.referrals', compact('action'));
    }

    public function payouts(Request $request)
    {
        $currency = current_currency();

        if ($request->ajax()) {

            $payouts = Payout::select('payouts.*', 'clients.username')
                ->join("clients", "clients.client_id", "=", "payouts.client_id")
                ->where("payouts.website_id", WEBSITE_ID)
                ->orderby('payouts.updated', 'DESC')
                ->get();

            return DataTables::of($payouts)
                ->addColumn('user_id', function ($row) {
                    return (!empty($row->client_id)) ? $row->client_id : '';
                })
                ->addColumn('username', function ($row) {
                    return (!empty($row->username)) ? $row->username : '';
                })
                ->addColumn('payout_amount', function ($row) use ($currency) {
                    return (!empty($row->payout_amount)) ? $currency->currency_symbol . ' ' . getCurrentCurrencyExchnage($row->payout_amount, $currency->currency_value) : '';
                })
                ->addColumn('created', function ($row) {
                    return (!empty($row->created)) ? $row->created : '';
                })
                ->addColumn('updated', function ($row) {
                    return (!empty($row->updated)) ? $row->updated : '';
                })
                ->addColumn('status', function ($row) {
                    return (!empty($row->status)) ? ucfirst($row->status) : '';
                })
                ->addColumn('mode', function ($row) {
                    return (!empty($row->mode)) ? ucfirst($row->mode) : '';
                })
                ->addColumn('action', function ($row) {
                    $html = "";
                    if ($row->status == "pending") {

                        $html .= '<a class="btn btn-danger btn-sm" href="' . url('admin/affiliates/paystatus/approved/' . $row->payout_id) . '">Approve</a>';
                        $html .= '<a class="btn btn-danger btn-sm" href="' . url('admin/affiliates/paystatus/rejected/' . $row->payout_id) . '">Reject</a>';
                    }
                    return $html;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        $action = "payouts";
        return view('admin.affiliates.payouts', compact('action'));
    }

    public function AffiliatesStatus($id)
    {

        $user = User::where('client_id', $id)->where('website_id', WEBSITE_ID)->first();

        if ($user->affiliate_status == "0") {
            $status1 = "1";
        } else {
            $status1 = "0";
        }

        $update =  User::where('client_id', $id)->where('website_id', WEBSITE_ID)->update([
            'affiliate_status' => $status1
        ]);

        return redirect()->route('admin.affiliates');
    }

    public function AffiliatespayStatus($id)
    {

        $user = User::where('client_id', $id)->where('website_id', WEBSITE_ID)->first();

        if ($user->affiliate_status == "0") {
            $status1 = 1;
        } else {
            $status1 = 0;
        }

        $update =  User::where('client_id', $id)->where('website_id', WEBSITE_ID)->update([
            'affiliate_status' => $status1
        ]);

        return redirect()->route('affiliates');
    }

    public function paystatus($paystatus, $id)
    {
        if ($paystatus == "approved") {
            $status1 = 'approved';

            $payout = DB::connection('mysql')->table('payouts')->where('payout_id', $id)->where('website_id', WEBSITE_ID)->first();
            $update =  DB::connection('mysql')->table('payouts')->where('payout_id', $id)->where('website_id', WEBSITE_ID)->update([
                'status' => $status1,
                'updated' => date("Y-m-d H:i:s")
            ]);

            $user = DB::connection('mysql')->table('clients')->where('client_id', $payout->client_id)->where('website_id', WEBSITE_ID)->first();
            $update2 =  DB::connection('mysql')->table('clients')->where('client_id', $payout->client_id)->where('website_id', WEBSITE_ID)->update([
                'balance' => $user->balance + $payout->payout_amount,
            ]);

            return redirect()->route('admin.payouts');
        } else {
            $status1 = 'rejected';

            $payout = DB::connection('mysql')->table('payouts')->where('payout_id', $id)->where('website_id', WEBSITE_ID)->first();
            $update =  DB::connection('mysql')->table('payouts')->where('payout_id', $id)->where('website_id', WEBSITE_ID)->update([
                'status' => $status1,
                'updated' => date("Y-m-d H:i:s")
            ]);

            return redirect()->route('admin.payouts');
        }
    }
}
