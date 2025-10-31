<?php

namespace App\Http\Controllers;

use App\Models\Pages;
use App\Models\Payout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Setting;

class AffiliateController extends Controller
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
    public function index(Request $request)
    {
        if (Auth::guard('web')->check()) {

            $user =  Auth::guard('web')->user();

            $settings = Setting::where("website_id", WEBSITE_ID)->first();
            if ($settings->affiliates == 2) {
                return redirect()->route('neworder');
            }

            $currency_detail = current_currency();
            // $currency_symbol = $currency_detail->currency_symbol;
            // $currency_value = $currency_detail->currency_value;

            if (empty($currency_detail->currency_value)) {
                $currency_detail->currency_value = 1;
            }
            // $curr = $currency_detail->currency_value;

            $pageContent = Pages::join('pages_content', 'pages_content.page_id', '=', 'pages.page_id')
                ->where('pages.page_get', "affiliate")
                ->where('pages_content.website_id', WEBSITE_ID)
                ->first();
               if($settings->site_theme){
            return view($settings->site_theme.'.affiliates', compact('user', 'settings', 'pageContent', 'currency_detail'));
               }else{
            return view('affiliates', compact('user', 'settings', 'pageContent', 'currency_detail'));
               }
        } else {
            return redirect('login');
        }
    }

    public function withdraw(Request $request)
    {

        $user =  Auth::guard('web')->user();
        $settings = Setting::where("website_id", WEBSITE_ID)->first();

        if ($user->available_earnings > $settings->affiliate_payout) {
            if ($settings->affiliate_payout_type == "auto") {
                $insertArr = [
                    "payout_amount" => $user->available_earnings,
                    "client_id" => $user->client_id,
                    "mode" => $settings->affiliate_payout_type,
                    "status" => "approved",
                    "updated" => date("Y-m-d H:i:s"),
                    "created" => date("Y-m-d H:i:s"),
                    "website_id" => WEBSITE_ID
                ];

                $insert = Payout::create($insertArr);

                $updateArr = [
                    "available_earnings" => 0,
                    "balance" => $user->balance,
                ];

                $update = User::where("client_id", $user->client_id)->where("website_id", WEBSITE_ID)->update($updateArr);

                if ($insert && $update) {
                    return redirect()->back()->with(['status' => '1', 'message' => 'Withdrawal request successful']);
                } else {
                    return redirect()->back()->with(['status' => '0', 'message' => 'Withdrawal request unsuccessful.']);
                }
            } else {
                $insertArr = [
                    "payout_amount" => $user->available_earnings,
                    "client_id" => $user->client_id,
                    "mode" => $settings->affiliate_payout_type,
                    "status" => "pending",
                    "updated" => date("Y-m-d H:i:s"),
                    "created" => date("Y-m-d H:i:s"),
                    "website_id" => WEBSITE_ID
                ];

                $insert = Payout::create($insertArr);

                $updateArr = [
                    "available_earnings" => 0,
                ];

                $update = User::where("client_id", $user->client_id)->where("website_id", WEBSITE_ID)->update($updateArr);

                if ($insert && $update) {
                    return redirect()->back()->with(['status' => '1', 'message' => 'Withdrawal request successful']);
                } else {
                    return redirect()->back()->with(['status' => '0', 'message' => 'Withdrawal request unsuccessful.']);
                }
            }
        } else {
            return redirect()->back()->with(['status' => '0', 'message' => 'Earnings are less than minimum payout']);
        }
    }
}
