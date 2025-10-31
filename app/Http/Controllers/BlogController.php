<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Blog;
use App\Models\ChildPanel;
use App\Models\ClientReport;
use App\Models\PanelInvoice;
use App\Models\PanelOrder;
use App\Models\PanelPlan;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    public function index()
    {
        $blogs = Blog::where('website_id', WEBSITE_ID)->where('post_visibility', 1)->paginate(8);
        $settings = Setting::where('website_id',WEBSITE_ID)->first();
        if($settings->site_theme){
        return view($settings->site_theme.'.blogs_list', compact('blogs','settings'));
        }
        else{
        return view('blogs_list', compact('blogs','settings'));
        }
    }

    public function blog($slug)
    {
        $blog = Blog::where("post_url", $slug)->where('post_visibility', 1)->where('website_id', WEBSITE_ID)->first();
        $settings = Setting::where('website_id',WEBSITE_ID)->first();

        if($settings->site_theme){
            return view($settings->site_theme.'.blog', compact('blog','settings'));
        }else{
            return view('blog', compact('blog','settings'));
        }
        // return view('blog', compact('blog'));
    }

    public function renew(Request $request)
    {

        $user =  Auth::guard('web')->user();
        $renewal_date = date("Y-m-d");

        $renew_id = $request->renew_id;

        $childorders = ChildPanel::where("id", $renew_id)->where("website_id", WEBSITE_ID)->first();

        if ($user->balance < $childorders->charge) {

            $updateArr = ['status' => "terminated"];

            ChildPanel::where("id", $renew_id)->where("website_id", WEBSITE_ID)->update($updateArr);

            return redirect()->route('child-panels')->with('error', "Your Balance is not enough.");
        } else {
            $renewal_date = date("Y-m-d", strtotime("+1 month", strtotime(date("Y-m-d"))));

            $price = $childorders->charge;
            $updateArr = ['status' => "active", "renewal_date" => $renewal_date];

            $insert = ChildPanel::where("id", $renew_id)->where("website_id", WEBSITE_ID)->update($updateArr);

            $update = User::where("client_id", $user->client_id)->where("website_id", WEBSITE_ID)->update(["balance" => ($user->balace - $price), "spent" => ($user->spent + $price)]);

            $insertArr = [
                "client_id" => $user->client_id,
                "action" => "Child Panel Renewed with id : " . $renew_id . ", ip : " . GetIP() . ", date : " . date("Y-m-d H:i:s"),
                "report_ip" => GetIP(),
                "report_date" => date("Y-m-d H:i:s"),
                "website_id" => WEBSITE_ID
            ];

            $insert2 = ClientReport::create($insertArr);
            if ($insert && $update && $insert2) {
                return redirect()->route('child-panels')->with('success', "Child Panel has been renewed.");
            }
            return redirect()->route('child-panels')->with('error', "There was some problem with renewal.");
        }
    }

    public function order(Request $request)
    {

        $this->validate($request, [
            'domain' => 'required',
            'currency' => 'required',
            'username' => 'required',
            'password' => 'min:6|required_with:password_confirm|same:password_confirm',
            'password_confirm' => 'required'
        ]);


        $ip               = GetIP();
        $domain           = $request->domain;
        $currency         = $request->currency;
        $username         = $request->username;
        $password         = $request->password;
        $re_password      = $request->password_confirm;

        $renewal_date = date("Y-m-d", strtotime("+1 month", strtotime(date("Y-m-d"))));

        $user =  Auth::guard('web')->user();

        $plan = PanelPlan::where("id", 1)->first();

        $settings = Setting::where("website_id", WEBSITE_ID)->first();

        if ($settings->childpanel_price == "0" || empty($settings->childpanel_price)) {
            $price = $plan->price;
        } else {
            $price = $settings->childpanel_price;
        }

        $provider = PanelOrder::where("id", WEBSITE_ID)->first();

        $insertArr = [
            'plan_id' => 1,
            "ids" => md5(time()),
            "uid" => $provider->uid,
            "parent_website_id" => WEBSITE_ID,
            "charge" => $plan->price,
            "type" => "child",
            "cust_id" => $user->client_id,
            "domain" => $domain,
            "currency" => $currency,
            "username" => $username,
            "password" => $password,
            "renewal_date" => $renewal_date,
            "changed" => date("Y.m.d H:i:s"),
            "created" => date("Y.m.d H:i:s")
        ];

        $insert = PanelOrder::create($insertArr);
        $last_id = $insert->id;

        $insertArr = [
            "ids" => md5(time()),
            "order_id" => $last_id,
            "uid" => $provider->uid,
            "invoice_description" => "First invoice for " . $domain,
            "invoice_charge" => $plan->price,
            "create_cpanel" => 1,
            "changed" => date("Y.m.d H:i:s"),
            "created" => date("Y.m.d H:i:s")
        ];
        $insert2 = PanelInvoice::create($insertArr);

        $updateArr = ["balance" => ($user->balance - $price), "spent" => ($user->balance + $price)];

        $update = User::where("client_id", $user->client_id);

        $insertArr = [
            "client_id" => $user->client_id,
            "action" => "New Child Panel Order with id : " . $last_id,
            "report_ip" => GetIP(),
            "report_date" => date("Y-m-d H:i:s"),
            "website_id" => WEBSITE_ID
        ];

        $insert3 = ClientReport::create($insertArr);
        if ($insert && $insert2 && $update && $insert3) {
            return redirect()->route('child-panels')->with('success', "Child Panel order placed");
        } else {
            return redirect()->route('child-panels')->with('error', "Child Panel order failed");
        }
    }

    public function api(){   
        $settings = Setting::where('website_id', WEBSITE_ID)->first();
        if($settings->site_theme){
            return view($settings->site_theme.'.api',compact('settings'));
        }else{
            return view('api',compact('settings'));
        }
    }
}
