<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\ClientReport;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\PaymentMethod;
use App\Models\{PaymentBonuses, PaymentMethodDetail};
use App\Models\Pages;
use Illuminate\Support\Facades\Validator;
use Mail;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Http;
use paytm\paytmchecksum\PaytmChecksum;
use App\Paytm\EncdecPaytm;
use App\Perfectmoney\PerfectMoneyApi;
use App\Monetbil\Monetbil;
use Error;
use Ixudra\Curl\Facades\Curl;
use Exception;
use Illuminate\Support\Facades\DB;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use App\Services\PaymentGateways\Razorpay\RazorpayService;
use App\Services\PaymentGateways\PaytmQR\PaytmQRService;
use App\Services\PaymentGateways\PerfectMoney\PerfectMoneyService;
use App\Services\PaymentGateways\Paypal\PaypalService;
use App\Services\PaymentGateways\Paytm\PaytmService;
use App\Services\PaymentGateways\Payeer\PayeerService;
use App\Services\PaymentGateways\Cryptomus\CryptomusService;
use App\Services\PaymentGateways\Binance\BinanceService;
use App\Services\PaymentGateways\Instamojo\InstamojoService;
use App\Services\PaymentGateways\NoonPayments\NoonPaymentsService;
use App\Services\PaymentGateways\PayUmoney\PayUmoneyService;
use App\Services\PaymentGateways\Skrill\SkrillService;
use App\Services\PaymentGateways\Stripe\StripeService;
use App\Services\PaymentGateways\Payoneer\PayoneerService;
use App\Services\PaymentGateways\CoinbaseCommerce\CoinbaseCommerceService;
use App\Services\PaymentGateways\Webmoney\WebmoneyService;
use App\Services\PaymentGateways\CCavenue\CCavenueService;
use App\Services\PaymentGateways\Cloudpay\CloudpayService;
use App\Services\PaymentGateways\Coingate\CoingateService;
use App\Services\PaymentGateways\Coinpayment\CoinpaymentService;
use App\Services\PaymentGateways\Cashfree\CashfreeService;
use App\Services\PaymentGateways\PhonePe\PhonePeService;
// use App\Services\PaymentGateways\Squarepay\SquarepayService;
use App\Services\PaymentGateways\Advcash\AdvcashService;
use App\Services\PaymentGateways\AliPay\AliPayService;
use App\Services\PaymentGateways\Anypay\AnypayService;
use App\Services\PaymentGateways\Airtm\AirtmService;
use App\Services\PaymentGateways\Billplz\BillplzService;
use App\Services\PaymentGateways\Bucksmil\BucksmilService;
use App\Services\PaymentGateways\CashMall\CashMallService;
use App\Services\PaymentGateways\Enot\EnotService;
use App\Services\PaymentGateways\FedaPay\FedaPayService;
use App\Services\PaymentGateways\Gbprime\GbprimeService;
use App\Services\PaymentGateways\Gpay\GpayService;
use App\Services\PaymentGateways\Ipaymu\IpaymuService;
use App\Services\PaymentGateways\Kashier\KashierService;
use App\Services\PaymentGateways\Mollie\MollieService;
use App\Services\PaymentGateways\MyceliumGear\MyceliumGearService;
use App\Services\PaymentGateways\Omise\OmiseService;
use App\Services\PaymentGateways\MyPay\MyPayService;
use App\Services\PaymentGateways\BharatPe\BharatPeService;
use App\Services\PaymentGateways\Helaket\HelaketService;
use App\Services\PaymentGateways\Zarinpal\ZarinpalService;

class AddFundsController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */

    protected $razorpayService;
    protected $paytmqrService;
    protected $perfectmoneyService;
    protected $paypalService;
    protected $paytmService;
    protected $payeerService;
    protected $cryptomusService;
    protected $binanceService;
    protected $instamojoService;
    protected $noonPaymentsService;
    protected $payUmoneyService;
    protected $skrillService;
    protected $stripeService;
    protected $payoneerService;
    protected $coinbaseCommerceService;
    protected $webmoneyService;
    protected $ccavenueService;
    protected $cloudpayService;
    protected $coingateService;
    protected $cashfreeService;
    // protected $squarepayService;
    protected $advcashService;
    protected $aliPayService;
    protected $anypayService;
    protected $airtmService;
    protected $billplzService;
    protected $bucksmilService;
    protected $cashMallService;
    protected $enotService;
    protected $fedaPayService;
    protected $gbprimeService;
    protected $gpayService;
    protected $ipaymuService;
    protected $kashierService;
    protected $mollieService;
    protected $myceliumGearService;
    protected $omiseService;
    protected $coinpaymentService;
    protected $myPayService;
    protected $bharatPeService;
    protected $phonePeService;
    protected $helaketService;
    protected $zarinpalService;

    public function __construct(
        RazorpayService $razorpayService,
        PaytmQRService $paytmqrService,
        PerfectMoneyService $perfectmoneyService,
        PaypalService $paypalService,
        PaytmService $paytmService,
        PayeerService $payeerService,
        CryptomusService $cryptomusService,
        BinanceService $binanceService,
        InstamojoService $instamojoService,
        NoonPaymentsService $noonPaymentsService,
        PayUmoneyService $payUmoneyService,
        SkrillService $skrillService,
        StripeService $stripeService,
        PayoneerService $payoneerService,
        CoinbaseCommerceService $coinbaseCommerceService,
        WebmoneyService $webmoneyService,
        CCavenueService $ccavenueService,
        CloudpayService $cloudpayService,
        CoingateService $coingateService,
        CashfreeService $cashfreeService,
        // SquarepayService $squarepayService,
        AdvcashService $advcashService,
        AliPayService $aliPayService,
        AnypayService $anypayService,
        AirtmService $airtmService,
        BillplzService $billplzService,
        BucksmilService $bucksmilService,
        CashMallService $cashMallService,
        EnotService $enotService,
        FedaPayService $fedaPayService,
        GbprimeService $gbprimeService,
        GpayService $gpayService,
        IpaymuService $ipaymuService,
        KashierService $kashierService,
        MollieService $mollieService,
        MyceliumGearService $myceliumGearService,
        OmiseService $omiseService,
        CoinpaymentService $coinpaymentService,
        MyPayService $myPayService,
        BharatPeService $bharatPeService,
        PhonePeService $phonePeService,
        HelaketService $helaketService,
        ZarinpalService $zarinpalService
    ) {
        $this->middleware('auth');
        $this->razorpayService = $razorpayService;
        $this->paytmqrService = $paytmqrService;
        $this->perfectmoneyService = $perfectmoneyService;
        $this->paypalService = $paypalService;
        $this->paytmService = $paytmService;
        $this->payeerService = $payeerService;
        $this->cryptomusService = $cryptomusService;
        $this->binanceService = $binanceService;
        $this->instamojoService = $instamojoService;
        $this->noonPaymentsService = $noonPaymentsService;
        $this->payUmoneyService = $payUmoneyService;
        $this->skrillService = $skrillService;
        $this->stripeService = $stripeService;
        $this->payoneerService = $payoneerService;
        $this->coinbaseCommerceService = $coinbaseCommerceService;
        $this->webmoneyService = $webmoneyService;
        $this->ccavenueService = $ccavenueService;
        $this->cloudpayService = $cloudpayService;
        $this->coingateService = $coingateService;
        $this->cashfreeService = $cashfreeService;
        // $this->squarepayService = $squarepayService;
        $this->advcashService = $advcashService;
        $this->aliPayService = $aliPayService;
        $this->anypayService = $anypayService;
        $this->airtmService = $airtmService;
        $this->billplzService = $billplzService;
        $this->bucksmilService = $bucksmilService;
        $this->cashMallService = $cashMallService;
        $this->enotService = $enotService;
        $this->fedaPayService = $fedaPayService;
        $this->gbprimeService = $gbprimeService;
        $this->gpayService = $gpayService;
        $this->ipaymuService = $ipaymuService;
        $this->kashierService = $kashierService;
        $this->mollieService = $mollieService;
        $this->myceliumGearService = $myceliumGearService;
        $this->omiseService = $omiseService;
        $this->coinpaymentService = $coinpaymentService;
        $this->myPayService = $myPayService;
        $this->bharatPeService = $bharatPeService;
        $this->phonePeService = $phonePeService;
        $this->helaketService = $helaketService;
        $this->zarinpalService = $zarinpalService;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        if (Auth::guard('web')->check()) {

            $siteSettings = Setting::where("website_id", WEBSITE_ID)->first();

            $currency = current_currency();

            $currency_detail = DB::connection("primary")->table('currency')->where('currency_id', $currency->currency_id)->first();

            // $currency_symbol = $currency->currency_symbol;
            // $currency_value = $currency->currency_value;

            $user = Auth::guard('web')->user();

            $paymentsList = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
                ->where("payment_methods_details.method_type", 2)
                ->where("payment_methods_details.website_id", WEBSITE_ID)
                ->orderBy("payment_methods_details.method_line", "asc")
                ->get();

            $transactions = Payment::join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method')
                ->where("payments.client_id", $user->client_id)
                ->where("payments.payment_status", 3)
                ->where("payments.website_id", WEBSITE_ID)
                ->orderBy("payments.primary_payment_id", "desc")
                ->get();

            $pageContent = Pages::join('pages_content', 'pages_content.page_id', '=', 'pages.page_id')
                ->where('pages.page_get', "addfunds")
                ->where('pages_content.website_id', WEBSITE_ID)
                ->first();

            $settings = Setting::where('website_id', WEBSITE_ID)->first();

            $omise_method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
                ->where("payment_methods_details.method_id", 123)
                ->where("payment_methods_details.website_id", WEBSITE_ID)
                ->first();
    
            $extra = isset($omise_method->method_extras) ? json_decode($omise_method->method_extras, true) : null;
            $public_key = isset($extra) && isset($extra['public_key']) ? $extra['public_key'] : null;
            $public_key = $public_key != null ? $public_key : null;

            if ($settings->site_theme) {
                return view($settings->site_theme . '.addfunds/index', compact('public_key','user', 'paymentsList', 'transactions', 'pageContent', 'currency', 'currency_detail', 'settings'));
            } else {
                return view('addfunds/index', compact('user', 'paymentsList', 'transactions', 'pageContent', 'currency', 'currency_detail', 'settings'));
            }
        } else {
            return redirect('login');
        }
    }

    public function makePayment(Request $request)
    {
        // dd($request->all());
        $user = Auth::guard('web')->user();
        $currency = current_currency();
        $amount = $request->payment_amount;
        $payment_methods = PaymentMethod::select('payment_methods.*', 'payment_methods_details.method_min', 'payment_methods_details.method_max')
            ->where(['payment_methods_details.method_type' => 2, 'payment_methods_details.website_id' => WEBSITE_ID, 'payment_methods.method_name' => $request->payment_type])
            ->join('payment_methods_details', 'payment_methods_details.method_id', '=', 'payment_methods.id')
            ->first();

        $methodId = $payment_methods->id;
        
        $payment_method_details = PaymentMethodDetail::select("*")
            ->join("payment_methods", "payment_methods.id", "=", "payment_methods_details.method_id")
            ->where("payment_methods.id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $method_extras = json_decode($payment_method_details->method_extras, true);
        unset($method_extras['fee']);
        unset($method_extras['notice']);
        unset($method_extras['min']);
        unset($method_extras['max']);
        unset($method_extras['method_type']);
        unset($method_extras['name']);
        unset($method_extras['endpoint']);
        
        $nullKeys = [];

        if($method_extras){    
            $nullKeys = array_keys(array_filter($method_extras, function ($value) {
                return is_null($value);
            }));
        }
       
        // dd($nullKeys);
        if ($methodId == "" && $request->payment_type != "PayTM QR") {
            return redirect()->route('addfunds')->with('error', "Please select valid Payment method");
        } elseif (!is_numeric($amount) && $request->payment_type != "PayTM QR") {
            return redirect()->route('addfunds')->with('error', "Please enter a valid amount.");
        } elseif (($amount < $payment_methods->method_min) && $request->payment_type != "PayTM QR") {
            return redirect()->route('addfunds')->with('error', "Minimum payment amount $currency->currency_symbol$payment_methods->method_min");
        } elseif (($amount > $payment_methods->method_max && $payment_methods->method_max != 0) && $request->payment_type != "PayTM QR") {
            return redirect()->route('addfunds')->with('error', "Maximum payment amount $currency->currency_symbol$payment_methods->method_max");
        } elseif (count($nullKeys) > 0){
            return redirect()->route('addfunds')->with('error', "Payment gateway key's & other credentials not fill");
        }

        $method_id = $methodId;
        if ($request->payment_type == "Monetbil") {
            $MonetbilData = $this->setMonetbil($methodId, $user, $amount, $request);
            return redirect($MonetbilData['redirectURL']);
        } else if ($request->payment_type == "Paypal") {
            $returnPaypalData = $this->paypalService->createPayment($method_id, $user, $amount);
            $paramList = $returnPaypalData['paramList'];
            $user = $returnPaypalData['user'];
            $icid = $returnPaypalData['icid'];
            $amount = $returnPaypalData['amount'];
            return view('addfunds/paypal', compact('paramList', 'user', 'icid', 'amount'));
        } else if ($request->payment_type == "RazorPay") {
            // new code
            $result = $this->razorpayService->createPayment($method_id, $user, $amount);
            $paramList = $result['paramList'];
            $user = $result['user'];
            $icid = $result['icid'];
            $amount = $result['amount'];
            $currency = (isset($method_extras) && $method_extras['checkout_currency'] != null) ? $method_extras['checkout_currency'] : 'INR';
            return view('addfunds.razorpay', compact('paramList', 'user', 'icid', 'amount', 'currency'));

        } else if ($request->payment_type == "PayTM") {
            $returnPaytmData = $this->paytmService->createPayment($methodId, $user, $amount);
            $mid = $returnPaytmData['MID'];
            $orderId = $returnPaytmData['ORDERID'];
            return view('addfunds/paytm', compact('returnPaytmData', 'mid', 'orderId'));
        } else if ($request->payment_type == "Perfect Money") {
            $returnPerfectMoneyData = $this->perfectmoneyService->createPayment($methodId, $user, $amount);
            
            $paramList = $returnPerfectMoneyData['paramList'];
            $user = $returnPerfectMoneyData['user'];
            $amount = $returnPerfectMoneyData['amount'];

            return view('addfunds/perfect-money', compact('paramList', 'user', 'amount'));
        } else if ($request->payment_type == "PayTM QR") {
            $order_id = $request->order_id;
            $result = $this->paytmqrService->createPayment($method_id, $user, $order_id);
            // $result = $this->paytmqrService->bankTransactionID($method_id, $user, $order_id);
            // dd($result);
            // $returnPaytmQrData = $this->setPaytmQr($methodId, $user, $amount);
            // $paramList = $returnPaytmQrData['paramList'];
            // $user = $returnPaytmQrData['user'];
            // $icid = $returnPaytmQrData['icid'];
            // $amount = $returnPaytmQrData['amount'];
            // $checkSum = $returnPaytmQrData['checkSum'];

            //return view('addfunds/paytm-qr',compact('paramList','user','icid','amount','checkSum'));
        } else if ($request->payment_type == "Coinpayments") {
            // $returnCoinData = $this->setCoinPayments($methodId, $user, $amount);
            $returnCoinData = $this->coinpaymentService->createPayment($methodId, $user, $amount);
            dd($returnCoinData);
            $paramList = $returnCoinData['paramList'];
            $user = $returnCoinData['user'];
            //$icid=$returnCoinData['icid'];
            $amount = $returnCoinData['amount'];

            return view('addfunds/coin-payments',compact('paramList','user','amount'));
        } else if ($request->payment_type == "Bank Transfer") {
            //
        } else if ($request->payment_type == "Binance") {           
            $result = $this->binanceService->createPayment($method_id, $user, $amount);
            if ($result['status'] === 'SUCCESS') {
                return redirect()->to($result['data']['checkoutUrl']);
            }
            // return view('addfunds/binance', compact('returnData'));
        } else if ($request->payment_type == "Phone Pe") {
            $result = $this->phonePeService->createPayment($method_id, $user, $amount);
            dd($result);
            // $returnData = $this->setPhonePe($methodId, $user, $amount);
            $paramList = $returnData['paramList'];
            $user = $returnData['user'];
            $amount = $returnData['amount'];
            return redirect()->to($paramList['url']);
            // return view('addfunds/binance', compact('returnData'));

        } else if ($request->payment_type == "Stripe") {
            $stripeToken = $request->stripeToken;
            $result = $this->stripeService->createPayment($method_id, $user, $amount, $stripeToken);
            $externalUrl = $result->original;
            return redirect()->away($externalUrl);
        } else if ($request->payment_type == "Payeer") {
            $result = $this->payeerService->createPayment($method_id, $user, $amount);
            $m_amount = $result['m_amount'];
            $m_shop = $result['m_shop'];
            $m_orderid = $result['m_orderid'];
            $m_curr = $result['m_curr'];
            $m_desc = $result['m_desc'];
            $sign = $result['m_sign'];

            return view('addfunds.payeer', compact('m_shop', 'm_orderid', 'm_amount', 'm_curr', 'm_desc', 'sign'));
        } else if ($request->payment_type == "Cryptomus") {
            $payment_key = '2f04fa7fe46594e7cc23c4518fca8f457342f2e2';
            $uuid = '482fd7ec-8812-4ec4-90e2-83ace12d3011';
            // $payment_key = 'uQ4LFWCBE3dT84uQnt7ycL7p9WcSwjkSPQaZbik3ChoWO0egw51f4EAaZQKmefhPP0F1cX8OpRcl2c3HexNedoR7FGEYGA1mTgMPI8lzKl7Ct2I43R6SSC3gVDS3rkGX';
            // $uuid = 'c26b80a8-9549-4a66-bb53-774f12809249';
            $payment = \Cryptomus\Api\Client::payment($payment_key, $uuid);
            dump($payment);

            $payout_key = 'VOANzeO8uWrhVQ3o6kR0IIEQqzSVkLZmgMJwVPqqyn5v6yyd2Rd2nlpeU7vOBhyLtTlWEGAjHNw6w1azpunA3Gq2TWEjU55X8sXJ4BP7d9CiqxpZuaiLkZQ9uvewizWA';
            // $uuid = 'c26b80a8-9549-4a66-bb53-774f12809249';

            $payout = \Cryptomus\Api\Client::payout($payout_key, $uuid);
            dump($payout);

            $data = [
                'amount' => '15',
                'currency' => 'USD',
                'network' => 'TRON',
                'order_id' => '555321',
                'address' => 'TXguLRFtrAFrEDA17WuPfrxB84jVzJcNNV',
                'is_subtract' => '1',
                'url_callback' => route('cryptomus.callback')
            ];

            $result = $payout->create($data);
            dd($result);
            // $response = $this->cryptomusService->getPaymentServices();
            // dd($response);
            // $result = $this->cryptomusService->createPayment($method_id, $user, $amount);
            // dd($result);
        } else if ($request->payment_type == "InstaMojo") {
            $result = $this->instamojoService->createPayment($method_id, $user, $amount);
            dump("=========");
            dd($result);
        } else if ($request->payment_type == "Noon payments") {
            $result = $this->noonPaymentsService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "PayuMoney") {
            
            $result = $this->payUmoneyService->createPayment($method_id, $user, $amount);

            $hash = isset($result['hash']) ? $result['hash'] : null;
            $action = isset($result['action']) ? $result['action'] : null;
            $merchant_key = isset($result['merchant_key']) ? $result['merchant_key'] : null;
            $txnid = isset($result['txnid']) ? $result['txnid'] : null;
            $successurl = isset($result['successurl']) ? $result['successurl'] : null;
            $failurl = isset($result['failurl']) ? $result['failurl'] : null;
            $name = isset($result['name']) ? $result['name'] : null;
            $email = isset($result['email']) ? $result['email'] : null;
            $amount = isset($result['amount']) ? $result['amount'] : null;      

            return view('bootstrap.addfunds.payu', compact('hash','action','merchant_key','txnid','successurl','failurl','name','email','amount'));
        } else if ($request->payment_type == "MyPay") {
            $result = $this->myPayService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "Skrill") {
            $result = $this->skrillService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "payoneer") {
            $result = $this->payoneerService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "Coinbase Commerce") {
            $result = $this->coinbaseCommerceService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "Webmoney") {
            $result = $this->webmoneyService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "CCAvenue") {
            $result = $this->ccavenueService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "Cloud Payments") {
            $result = $this->cloudpayService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "Coingate") {
            $result = $this->coingateService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "BharatPe") {
            $result = $this->bharatPeService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "Helaket") {
            $result = $this->helaketService->createPayment($method_id, $user, $amount);
            // dump($result);
            // dd(".........");
            if(isset($result['result']) && $result['result']){
                if(isset($result['result']['url']) && $result['result']['url'] != null){
                    return redirect()->away($result['result']['url']);
                }
            }else{
                return redirect()->back();
            }
        } else if ($request->payment_type == "Zarinpal") {
            $result = $this->zarinpalService->createPayment($method_id, $user, $amount);
            if($result['data']['message'] == "Success"){
                return redirect()->away('https://payment.zarinpal.com/pg/StartPay/' . $result['data']["authority"]);
            }else{
                return redirect()->back();
            }
        } else if ($request->payment_type == "Cashfree") {
            $result = $this->cashfreeService->createPayment($method_id, $user, $amount);
            dd($result);
            $responseContent = $result->getContent();
            dd($responseContent);
            $dataArray = json_decode($responseContent, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                $paymentSessionId = $dataArray[0]['payment_session_id'] ?? null; // Use null coalescing to avoid undefined index error
                
                return view('simple.addfunds.cashfree', compact('paymentSessionId'));
            } else {
                echo "Failed to decode JSON: " . json_last_error_msg();
            }
        } 
        // else if ($request->payment_type == "Square Pay") {
        //     $result = $this->squarepayService->createPayment($method_id, $user, $amount);
        //     dd($result);
        // } 
        else if ($request->payment_type == "AdvCash") {
            $result = $this->advcashService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "Ali Pay") {
            $result = $this->aliPayService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "AnyPay") {
            $result = $this->anypayService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "Airtm") {
            $result = $this->airtmService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "Airtm") {
            $result = $this->airtmService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "Billplz") {
            $result = $this->billplzService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "Bucksmil") {
            $result = $this->bucksmilService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "CashMall") {
            $result = $this->cashMallService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "Enot") {
            $result = $this->enotService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "FedaPay") {
            $result = $this->fedaPayService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "GB Prime") {
            $result = $this->gbprimeService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "G-Pay") {
            $result = $this->gpayService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "iPaymu") {
            $result = $this->ipaymuService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "Kashier") {
            $result = $this->kashierService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "Mollie") {
            $result = $this->mollieService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "Mycelium Gear") {
            $result = $this->myceliumGearService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "Omise.co") {
            $result = $this->omiseService->createPayment($method_id, $user, $amount);
            dd($result);
        } else if ($request->payment_type == "Stripe") {
            $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
                ->where("payment_methods_details.method_id", $methodId)
                ->where("payment_methods_details.website_id", WEBSITE_ID)
                ->first();

            $extra = json_decode($method->method_extras, true);


            // return view('addfunds.stripe');
            // $result = $this->stripeService->createPayment($method_id, $user, $amount);
            // dd($result);
        } else {
            $returnData = $this->commonSetPaymentMethod($methodId, $user, $amount, $request->payment_type);
            $paramList = $returnData['paramList'];
            $user = $returnData['user'];
            $amount = $returnData['amount'];
            $fileName = str_replace(" ", "", $request->payment_type);
            $viewFileName = 'addfunds/' . strtolower($fileName);
            return view($viewFileName, compact('paramList', 'user', 'amount'));
        }

        if ($request->payment_type == "RazorPay") {
            $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
                ->where("payment_methods_details.method_id", $method_id)
                ->where("payment_methods_details.website_id", WEBSITE_ID)
                ->first();

            $extra = json_decode($method->method_extras, true);

            $checkSum = "";
            $paramList = array();

            $icid = md5(rand(1, 999999));
            $ptm_amount = 1;

            $paramList["public_key"] = isset($extra['public_key']) ? $extra['public_key'] : null;
            $paramList["ORDER_ID"] = $icid;
            $paramList["CUST_ID"] = $user->client_id;
            $paramList["EMAIL"] = $user->email;
            $paramList["INDUSTRY_TYPE_ID"] = "Retail";
            $paramList["CHANNEL_ID"] = "WEB";
            $paramList["TXN_AMOUNT"] = $ptm_amount;
            $paramList["WEBSITE"] = $extra['merchant_website'];
            $paramList["CALLBACK_URL"] = route('addfunds.razorpay');

            $now_payment_id = 1;
            $last_payment = Payment::where("website_id", WEBSITE_ID)->orderBy("payment_id", "DESC")->first();

            if (!empty($last_payment)) {
                $now_payment_id = $last_payment->payment_id + 1;
            }

            $insertArr = [
                "payment_id" => $now_payment_id,
                "client_id" => $user->client_id,
                "payment_amount" => $amount,
                "payment_method" => $method_id,
                "payment_mode" => "Otomatik",
                "payment_create_date" => date("Y.m.d H:i:s"),
                "payment_ip" => GetIP(),
                "payment_extra" => $icid,
                "website_id" => WEBSITE_ID
            ];

            $payment = Payment::create($insertArr);

            $siteSettings = Setting::where("website_id", WEBSITE_ID)->first();

            $sendmail = $sendsms = 0;
            $successText = 'Your payment notification has been received.';
            if ($siteSettings->alert_newbankpayment == 2) {
                if ($siteSettings->alert_type == 3) {
                    $sendmail = 1;
                    $sendsms = 1;
                } elseif ($siteSettings->alert_type == 2) {
                    $sendmail = 1;
                    $sendsms = 0;
                } elseif ($siteSettings->alert_type == 1) {
                    $sendmail = 0;
                    $sendsms = 1;
                }
                if ($sendsms) {
                    // SMSUser($siteSettings->admin_telephone, "New payment request created on your site and ID is: #" . $payment->primary_payment_id);
                }
                if ($sendmail) {
                    // sendMail(["subject" => "New payment request", "body" => "New payment request created on your site and ID is: #" . $payment->primary_payment_id, "mail" => $siteSettings->admin_mail]);
                }
            }
            return view('addfunds/razorpay', compact('paramList', 'user', 'icid', 'amount'));
        } else {
            return redirect()->back();
        }
    }

    public function setMonetbil($methodId, $user, $amount, $request)
    {
        $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->pluck('currency');
        $settings = DB::connection('primary')->table('currency')->where('currency_get', $currency)->first();

        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();


        $extra = json_decode($method->method_extras, true);

        $amInUsd = $amount * json_decode(current_currency(), true)['currency_value'];

        //  exit();
        /*if ($site_settings->site_currency == "USD") {
                if ($currentCurrency->currency_get != "USD") {
                    $currency_detail = DB::connection("primary")->table('currency')->where('currency_id', 2)->first();
                    $paymentAmountInDollarUSD = $paymentAmount / $currency_detail->currency_value;
                }
            } */
        $currency_detail = DB::connection("primary")->table('currency')->where('currency_id', 41)->first();
        $amountInXAF = $amInUsd * $currency_detail->currency_value;

        //if ($settings->currency_get == "USD") {
        //$amount = $amount * $settings->currency_value;
        //}
        $amount = (float)$amount;

        $icid = md5(rand(1, 999999));
        $TXN_AMOUNT = $amount;

        Monetbil::setServiceKey($extra['client_id']);
        Monetbil::setServiceSecret($extra['client_secret']);

        // To use responsive widget, set version to v2.1
        Monetbil::setWidgetVersion('v2.1');
        // Setup Monetbil arguments
        Monetbil::setAmount($amountInXAF);
        Monetbil::setCurrency('XAF');
        Monetbil::setLocale('en'); // Display language fr or en
        Monetbil::setPhone('');
        Monetbil::setCountry('');
        Monetbil::setItem_ref('2536');
        Monetbil::setPayment_ref(md5(uniqid()));
        Monetbil::setUser($user->client_id);
        Monetbil::setFirst_name($user->name);
        Monetbil::setLast_name('');
        Monetbil::setEmail($user->email);
        Monetbil::setReturn_url(url('addfunds/Monetbil'));
        Monetbil::setNotify_url(url('addfunds/test'));
        Monetbil::setLogo('https://storage.googleapis.com/cdn.ucraft.me/userFiles/ukuthulamovies/images/937-your-logo.png');
        $client_id = $user->client_id ?? null;
        $amountSetSession = $client_id . '-' . $amInUsd;



        $request->session()->put('Monetbil_' . $client_id, $amountSetSession);

        // This example show payment url
        return ['redirectURL' => Monetbil::url()];
    }

    public function MonetbilStorePayment(Request $request)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", 115)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();


        $extra = json_decode($method->method_extras, true);
        $data = $request->all();

        Monetbil::setServiceKey($extra['client_id']);
        Monetbil::setServiceSecret($extra['client_secret']);

        $params   = $data;

        $service_secret = Monetbil::getServiceSecret();

        if (!Monetbil::checkSign($service_secret, $params)) {
            // header('HTTP/1.0 403 Forbidden');
            //  exit('Error: Invalid signature');
        }

        $service = Monetbil::getPost('service');
        $transaction_id = $data['transaction_id'];
        $transaction_uuid = Monetbil::getPost('transaction_uuid');
        $phone = Monetbil::getPost('msisdn');
        $amount = Monetbil::getPost('amount');
        $fee = Monetbil::getPost('fee');
        $status = Monetbil::getPost('status');
        $message = Monetbil::getPost('message');
        $country_name = Monetbil::getPost('country_name');
        $country_iso = Monetbil::getPost('country_iso');
        $country_code = Monetbil::getPost('country_code');
        $mccmnc = Monetbil::getPost('mccmnc');
        $operator = Monetbil::getPost('mobile_operator_name');
        $currency = Monetbil::getPost('currency');
        $user = Monetbil::getPost('user');
        $item_ref = Monetbil::getPost('item_ref');
        $payment_ref = Monetbil::getPost('payment_ref');
        $first_name = Monetbil::getPost('first_name');
        $last_name = Monetbil::getPost('last_name');
        $email = Monetbil::getPost('email');

        list($payment_status)  = Monetbil::checkPayment($transaction_id);

        $user =  Auth::guard('web')->user();
        $client_id = $user->client_id ?? null;
        $sesstonAmount = $request->session()->get('Monetbil_' . $client_id);

        $parts = explode("-", $sesstonAmount);
        $number = $parts[1] ?? 0;
        $user = $client_id;

        if ($_GET['status'] == 'success') {
        }
        if (Monetbil::STATUS_SUCCESS == $payment_status) {
            // Successful payment!
            // Mark the order as paid in your system
            $now_payment_id = 1;
            $last_payment = Payment::where("website_id", WEBSITE_ID)->orderBy("payment_id", "DESC")->first();

            if (!empty($last_payment)) {
                $now_payment_id = $last_payment->payment_id + 1;
            }
            $currency_detail = DB::connection("primary")->table('currency')->where('currency_id', 41)->first();
            $amountInUsd = $amount / $currency_detail->currency_value;
            $amInHMC = $amountInUsd  * json_decode(current_currency(), true)['currency_value'];

            $insertArr = [
                "payment_id" => $now_payment_id,
                "client_id" => $user,
                "payment_amount" => $amInHMC,
                "payment_method" => 115,
                "payment_mode" => "Otomatik",
                "payment_create_date" => date("Y-m-d H:i:s"),
                "payment_ip" => GetIP(),
                "payment_extra" => $transaction_id,
                "website_id" => WEBSITE_ID
            ];

            $payment = Payment::create($insertArr);
            $clientData = DB::table('clients')->where('website_id', WEBSITE_ID)->where('client_id', $user)->first();

            $payment_bonus = PaymentBonuses::where('bonus_method', 15)->where('website_id', WEBSITE_ID)->orderBy('bonus_from', 'DESC')->first();
            if (!empty($payment_bonus)) {
                $paymentAmount = $payment->payment_amount + (($payment->payment_amount * $payment_bonus->bonus_amount) / 100);
            } else {
                $paymentAmount = $payment->payment_amount;
            }
            if (isset($extras['fee']) && $extras['fee'] > 0) {
                $paymentAmount = $paymentAmount - (($payment->payment_amount * $extras['fee']) / 100);
            }
            $paymentAmountInDollarUSD = $paymentAmount;
            $updateArr = [
                "balance" => $clientData->balance + $paymentAmountInDollarUSD
            ];

            $UpdateClient = User::where("client_id", $user)
                ->where("website_id", WEBSITE_ID)
                ->update($updateArr);
            return redirect()->route('addfunds')->with('success', "Payment was successful");
        } elseif (Monetbil::STATUS_CANCELLED == $payment_status) {
            return redirect()->route('addfunds')->with('error', "Payment was not successful");
        } else {
            return redirect()->route('addfunds')->with('error', "Payment was not successful");
        }
    }
    public function getTransactionStatus($transactionId, $apiKey)
    {

        try {
            // Make a GET request to fetch transaction details
            $response = $this->client->get("transaction/24061016244754768699", [
                'headers' => [
                    'Authorization' => 'Bearer z4KBhkfzLqXu7KbY80n1XJWwPbovhRcm',
                    'Accept' => 'application/json'
                ],
            ]);

            // Decode the JSON response
            $transactionDetails = json_decode($response->getBody(), true);

            // Return the transaction details
            return $transactionDetails;
        } catch (\Exception $e) {
            // Log the error or handle it as needed
            // For now, we'll just return null
            return null;
        }
    }
    //setCoinPayments
    public function setCoinPayments($methodId, $user, $amount)
    {
        $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->pluck('currency');
        $settings = DB::connection('primary')->table('currency')->where('currency_get', $currency)->first();

        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();


        $extra = json_decode($method->method_extras, true);

        //print_r($extra);exit;

        $paramList = array();

        if ($settings->currency_get == "USD") {
            $amount = $amount * $settings->currency_value;
        }
        //$amount = (double)$amount;
        $cp_amount = str_replace(',', '.', $amount);
        //$cp_amount = str_replace(',', '.', $amount_fee);
        $currency1 = $settings->currency_get;
        //$extra["coinpayments_currency"];
        $currency2 = 'BTC';
        $buyerEmail = $user->email;
        $address = "";
        $buyerName = $user->name;
        // Enter additional transaction details
        $itemName = 'Add Balance';
        $itemNumber = 1;
        $custom = 'Express order';
        $invoice = 'addbalancetosmm001';

        $ipn_url = site_url('payment/coinpayments');
        $success_url = site_url('payment/coinpayments');
        $cancel_url = site_url('payment/coinpayments');
        $cp_array = array(
            "amount" => $cp_amount,
            "currency1" => "USD",
            "currency2" => $currency2,
            "buyer_email" => $buyerEmail,
            "address" => $address,
            "buyer_name" => $buyerName,
            "item_name" => $itemName,
            "item_number" => $itemNumber,
            "invoice" => $invoice,
            "custom" => $custom,
            "ipn_url" => $ipn_url,
            "success_url" => $success_url,
            "cancel_url" => $cancel_url
        );
        try {
            $transaction_response = $this->coinPaymentsApiCall("create_transaction", $cp_array);
            print_r($transaction_response);
            exit;
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
            exit();
        }

        $now_payment_id = 1;
        $last_payment = Payment::where("website_id", WEBSITE_ID)->orderBy("payment_id", "DESC")->first();

        if (!empty($last_payment)) {
            $now_payment_id = $last_payment->payment_id + 1;
        }


        if ($transaction_response['error'] == 'ok') {
            $tnx_id = $transaction_response['result']['txn_id'];
            $insertArr = [
                "payment_id" => $now_payment_id,
                "client_id" => $user->client_id,
                "payment_amount" => $amount,
                "payment_method" => $methodId,
                "payment_mode" => "Otomatik",
                "payment_create_date" => date("Y-m-d H:i:s"),
                "payment_ip" => GetIP(),
                "payment_extra" => $tnx_id,
                "website_id" => WEBSITE_ID
            ];
            $payment = Payment::create($insertArr);

            $siteSettings = Setting::where("website_id", WEBSITE_ID)->first();
            $sendmail = $sendsms = 0;
            $successText = 'Your payment notification has been received.';
            if ($siteSettings->alert_newbankpayment == 2) {
                if ($siteSettings->alert_type == 3) {
                    $sendmail = 1;
                    $sendsms = 1;
                } elseif ($siteSettings->alert_type == 2) {
                    $sendmail = 1;
                    $sendsms = 0;
                } elseif ($siteSettings->alert_type == 1) {
                    $sendmail = 0;
                    $sendsms = 1;
                }
                if ($sendsms) {
                    //SMSUser($siteSettings->admin_telephone, "New payment request created on your site and ID is: #" . $payment->primary_payment_id);
                }
                if ($sendmail) {
                    // sendMail(["subject" => "New payment request", "body" => "New payment request created on your site and ID is: #" . $payment->primary_payment_id, "mail" => $siteSettings->admin_mail]);
                }
            }
            print_r($transaction_response['result']['checkout_url']);
            exit;
        } else {
        }

        // print_r($amount);exit;
        $arrData = [];
        $arrData['paramList'] = $paramList;
        $arrData['user'] = $user;
        $arrData['amount'] = $amount;

        return $arrData;
    }

    public function coinPaymentsApiCall($cmd, $req = array())
    {
        // Fill these in from your API Keys page
        $public_key = "6fcbf7b5acebc29b919bc85f68c0ce8a24498ee8c28a2012d703ac81a19a9135";
        $private_key = "2e1713922f693289dB5f5Ccb045a93d907b834281d993F0b33f468C8E4fD600F";

        // Set the API command and required fields
        $req['version'] = 1;
        $req['cmd'] = $cmd;
        $req['key'] = $public_key;
        $req['format'] = 'json'; //supported values are json and xml

        // Generate the query string
        $post_data = http_build_query($req, '', '&');

        // Calculate the HMAC signature on the POST data
        $hmac = hash_hmac('sha512', $post_data, $private_key);

        // Create cURL handle and initialize (if needed)
        static $ch = NULL;
        if ($ch === NULL) {
            $ch = curl_init('https://www.coinpayments.net/api.php');
            curl_setopt($ch, CURLOPT_FAILONERROR, TRUE);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        }
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('HMAC: ' . $hmac));
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);

        // Execute the call and close cURL handle
        $data = curl_exec($ch);
        // Parse and return data if successful.
        if ($data !== FALSE) {
            if (PHP_INT_SIZE < 8 && version_compare(PHP_VERSION, '5.4.0') >= 0) {
                // We are on 32-bit PHP, so use the bigint as string option. If you are using any API calls with Satoshis it is highly NOT recommended to use 32-bit PHP
                $dec = json_decode($data, TRUE, 512, JSON_BIGINT_AS_STRING);
            } else {
                $dec = json_decode($data, TRUE);
            }
            if ($dec !== NULL && count($dec)) {
                return $dec;
            } else {
                // If you are using PHP 5.5.0 or higher you can use json_last_error_msg() for a better error message
                return array('error' => 'Unable to parse JSON result (' . json_last_error() . ')');
            }
        } else {
            return array('error' => 'cURL error: ' . curl_error($ch));
        }
    }

    public function setPaypal($methodId, $user, $amount)
    {
        $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->pluck('currency');
        $settings = DB::connection('primary')->table('currency')->where('currency_get', $currency)->first();

        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();
        $extra = json_decode($method->method_extras, true);
        //print_r($extra);exit;
        $checkSum = "";
        $paramList = array();


        if ($settings->currency_get == "USD") {
            $amount = $amount * $settings->currency_value;
        }

        $icid = md5(rand(1, 999999));
        $ptm_amount = 1;

        $paramList["client_id"] = $extra['client_id'];
        $paramList["client_secret"] = $extra['client_secret'];
        $paramList["ORDER_ID"] = $icid;
        $paramList["CUST_ID"] = $user->client_id;
        $paramList["EMAIL"] = $user->email;
        $paramList["INDUSTRY_TYPE_ID"] = "Retail";
        $paramList["CHANNEL_ID"] = "WEB";
        $paramList["TXN_AMOUNT"] = $ptm_amount;
        //$paramList["WEBSITE"] = $extra['merchant_website'];
        $paramList["CALLBACK_URL"] = route('addfunds.paypal');

        $now_payment_id = 1;
        $last_payment = Payment::where("website_id", WEBSITE_ID)->orderBy("payment_id", "DESC")->first();

        if (!empty($last_payment)) {
            $now_payment_id = $last_payment->payment_id + 1;
        }
        // print_r($amount);exit;
        $arrData = [];
        $arrData['paramList'] = $paramList;
        $arrData['user'] = $user;
        $arrData['icid'] = $icid;
        $arrData['amount'] = $amount;
        return $arrData;
    }

    public function razorpay(Request $request)
    {
        $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->first();
        //print_r($currency);exit;
        $settings = DB::connection('primary')->table('currency')->where('currency_get', $currency->currency)->first();
        $site_settings = DB::connection('mysql')->table('settings')->where('website_id', WEBSITE_ID)->first();
        // print_r($settings);exit;
        $amount = $request->amount;
        $token  = $request->razorpay_payment_id;

        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", 13)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();


        $extras = json_decode($method->method_extras, true);

        $razorpayClientID = $extras['public_key'];
        $razorpaySecret = $extras['key_secret'];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.razorpay.com/v1/payments/' . $token . '/capture');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "amount=" . ($amount * 100) . "&currency=" . $settings->currency_get);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_USERPWD, $razorpayClientID . ":" . $razorpaySecret);

        $headers = array();
        $headers[] = 'Content-Type: application/x-www-form-urlencoded';
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $result = curl_exec($ch);
        curl_close($ch);

        $currency_detail = DB::connection('primary')->table('currency')->where('currency_id', 2)->first();

        $capture_payment =  JSON_DECODE($result);

        $orderID = "ORDS" . strtotime(now());

        if ($capture_payment->status == 'captured') {

            $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
                ->where("payment_methods_details.method_id", 13)
                ->where("payment_methods_details.website_id", WEBSITE_ID)
                ->first();

            $payment = Payment::where("payments.payment_extra", $request->ORDERID)
                ->where("payments.website_id", WEBSITE_ID)
                ->first();
            $clientData = DB::table('clients')->where('website_id', WEBSITE_ID)->where('client_id', $payment->client_id)->first();

            $payment_bonus = PaymentBonuses::where('bonus_method', 13)->where('website_id', WEBSITE_ID)->orderBy('bonus_from', 'DESC')->first();

            if (!empty($payment_bonus)) {
                $paymentAmount = $payment->payment_amount + (($payment->payment_amount * $payment_bonus->bonus_amount) / 100);
            } else {
                $paymentAmount = $payment->payment_amount;
            }

            if ($extras['fee'] > 0) {
                $paymentAmount = $paymentAmount - (($payment->payment_amount * $extras['fee']) / 100);
            }

            $paymentAmountInDollarUSD = $paymentAmount;

            $currentCurrency = current_currency();
            /*if ($site_settings->site_currency == "USD") {
                if ($currentCurrency->currency_get != "USD") {
                    $currency_detail = DB::connection("primary")->table('currency')->where('currency_id', 2)->first();
                    $paymentAmountInDollarUSD = $paymentAmount / $currency_detail->currency_value;
                }
            } */
            $currency_detail = DB::connection("primary")->table('currency')->where('currency_id', 2)->first();
            $paymentAmountInDollarUSD = $paymentAmount / $currency_detail->currency_value;

            $updateArr = [
                "payment_amount" => $paymentAmountInDollarUSD,
                "client_balance" => $clientData->balance + $paymentAmountInDollarUSD,
                "payment_status" => 3,
                "payment_delivery" => 2
            ];

            $UpdatePayment = Payment::where("payment_id", $payment->payment_id)
                ->where("website_id", WEBSITE_ID)
                ->update($updateArr);

            $updateArr = [
                "balance" => $clientData->balance + $paymentAmountInDollarUSD
            ];

            $UpdateClient = User::where("client_id", $payment->client_id)
                ->where("website_id", WEBSITE_ID)
                ->update($updateArr);


            return redirect()->route('addfunds')->with('success', "Payment was successful");
        } else {
            return redirect()->route('addfunds')->with('error', "Payment was not successful");
        }
    }

    public function paypal(Request $request)
    {

        $site_settings = DB::table('settings')->where('website_id', WEBSITE_ID)->first();
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();
        $response = $provider->capturePaymentOrder($request['token']);
        if (isset($response['status']) && $response['status'] == 'COMPLETED') {
            //echo 'Transaction complete.';exit;
            $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
                ->where("payment_methods_details.method_id", 1)
                ->where("payment_methods_details.website_id", WEBSITE_ID)
                ->first();
            $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
                ->where("payment_methods_details.method_id", 13)
                ->where("payment_methods_details.website_id", WEBSITE_ID)
                ->first();
            $payment = Payment::where("payments.payment_extra", $request->ORDERID)
                ->where("payments.website_id", WEBSITE_ID)
                ->first();
            $clientData = DB::table('clients')->where('website_id', WEBSITE_ID)->where('client_id', $payment->client_id)->first();

            $payment_bonus = PaymentBonuses::where('bonus_method', 13)->where('website_id', WEBSITE_ID)->orderBy('bonus_from', 'DESC')->first();
            if (!empty($payment_bonus)) {
                $paymentAmount = $payment->payment_amount + (($payment->payment_amount * $payment_bonus->bonus_amount) / 100);
            } else {
                $paymentAmount = $payment->payment_amount;
            }

            $extras = json_decode($method->method_extras, true);
            if ($extras['fee'] > 0) {
                $paymentAmount = $paymentAmount - (($payment->payment_amount * $extras['fee']) / 100);
            }
            $paymentAmountInDollarUSD = $paymentAmount;

            $currentCurrency = current_currency();
            if ($site_settings->site_currency == "USD") {
                if ($currentCurrency->currency_get != "USD") {
                    $currency_detail = DB::connection("primary")->table('currency')->where('currency_id', 2)->first();
                    $paymentAmountInDollarUSD = $paymentAmount / $currency_detail->currency_value;
                }
            }
            // echo '<pre>';  print_r($paymentAmountInDollarUSD);exit;

            $updateArr = [
                "payment_amount" => $amount,
                "client_balance" => $clientData->balance + $paymentAmountInDollarUSD,
                "payment_status" => 3,
                "payment_delivery" => 2
            ];

            $UpdatePayment = Payment::where("payment_id", $payment->payment_id)
                ->where("website_id", WEBSITE_ID)
                ->update($updateArr);

            $updateArr = [
                "balance" => $clientData->balance + $paymentAmountInDollarUSD
            ];

            $UpdateClient = User::where("client_id", $payment->client_id)
                ->where("website_id", WEBSITE_ID)
                ->update($updateArr);


            return redirect()->route('addfunds')->with('success', "Payment was successful");
        } else {
            echo 'Something went wrong.';
            exit;
            /*return redirect()
                ->route('create.payment')
                ->with('error', $response['message'] ?? 'Something went wrong.');*/
        }
    }

    public function paypalCancel()
    {
        // 'You have canceled the transaction';
        return redirect()
            ->route('addfunds')
            ->with('error', $response['message'] ?? 'You have canceled the transaction.');
    }

    public function paytm(Request $request)
    {
        //print_r($_POST);exit;

        /*$currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->pluck('currency');
        $settings = DB::connection('primary')->table('currency')->where('currency_get',$currency)->first();*/
        $site_settings = DB::connection('primary')->table('settings')->where('website_id', WEBSITE_ID)->first();

        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")->where("payment_methods_details.method_id", 12)->where("payment_methods_details.website_id", WEBSITE_ID)->first();

        $extra = json_decode($method->method_extras, true);
        // $extra['merchant_mid']; $extra['merchant_key'];
        $paytmChecksum = "";
        $paramList = array();
        $isValidChecksum = "FALSE";
        $merchant_id = $extra['merchant_mid'];
        $merchant_key = $extra['merchant_key'];
        $paramList = $_POST;
        //TXNAMOUNT
        $amount = $request->TXNAMOUNT;
        $paytmChecksum = isset($_POST["CHECKSUMHASH"]) ? $_POST["CHECKSUMHASH"] : ""; //Sent by Paytm pg
        $encdecptmObj = new EncdecPaytm();
        $isValidChecksum = $encdecptmObj->verifychecksum_e($paramList, $merchant_key, $paytmChecksum);
        if ($isValidChecksum == "TRUE") {
            //echo 'valid ';TXNAMOUNT
            //print_r($_POST);exit;
            $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
                ->where("payment_methods_details.method_id", 12)
                ->where("payment_methods_details.website_id", WEBSITE_ID)
                ->first();

            $payment = Payment::where("payments.payment_extra", $request->ORDERID)
                ->where("payments.website_id", WEBSITE_ID)
                ->first();

            $clientData = DB::table('clients')->where('website_id', WEBSITE_ID)->where('client_id', $payment->client_id)->first();

            $payment_bonus = PaymentBonuses::where('bonus_method', 12)->where('website_id', WEBSITE_ID)->orderBy('bonus_from', 'DESC')->first();
            if (!empty($payment_bonus)) {
                $paymentAmount = $payment->payment_amount + (($payment->payment_amount * $payment_bonus->bonus_amount) / 100);
            } else {
                $paymentAmount = $payment->payment_amount;
            }

            if ($extra['fee'] > 0) {
                $paymentAmount = $paymentAmount - (($payment->payment_amount * $extra['fee']) / 100);
            }
            $paymentAmountInDollarUSD = $paymentAmount;

            $currentCurrency = current_currency();
            if ($site_settings->site_currency == "USD") {
                if ($currentCurrency->currency_get != "USD") {
                    $currency_detail = DB::connection("primary")->table('currency')->where('currency_id', 2)->first();
                    $paymentAmountInDollarUSD = $paymentAmount / $currency_detail->currency_value;
                }
            }
            // echo '<pre>';  print_r($paymentAmountInDollarUSD);exit;

            $updateArr = [
                "payment_amount" => $paymentAmountInDollarUSD,
                "client_balance" => $clientData->balance + $paymentAmountInDollarUSD,
                "payment_status" => 3,
                "payment_delivery" => 2
            ];

            $UpdatePayment = Payment::where("payment_id", $payment->payment_id)
                ->where("website_id", WEBSITE_ID)
                ->update($updateArr);

            $updateArr = [
                "balance" => $clientData->balance + $paymentAmountInDollarUSD
            ];

            $UpdateClient = User::where("client_id", $payment->client_id)
                ->where("website_id", WEBSITE_ID)
                ->update($updateArr);

            return redirect()->route('addfunds')->with('success', "Payment was successful");
        } else {
            echo 'Invalid checksume';
            print_r($_POST);
            exit;
        }
    }

    //perfectMoney
    public function perfectMoney(Request $request)
    {
        // print_r($request->PAYMENT_AMOUNT);exit;
        /*
		$currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->pluck('currency');
        $settings = DB::connection('primary')->table('currency')->where('currency_get',$currency)->first();*/
        $site_settings = DB::connection('primary')->table('settings')->where('website_id', WEBSITE_ID)->first();
        $amount = $request->PAYMENT_AMOUNT;
        //$token  = $request->PAYMENT_ID;

        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", 15)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();
        $extras = json_decode($method->method_extras, true);
        $tnx_id = $request->PAYMENT_ID;
        /*
        $getfrompay = $conn->prepare("SELECT * FROM payments WHERE payment_extra=:payment_extra && website_id='$web_id' ");
        $getfrompay->execute(array("payment_extra" => $tnx_id));
        $getfrompay = $getfrompay->fetch(PDO::FETCH_ASSOC);

        $user = $conn->prepare("SELECT * FROM clients WHERE client_id=:client_id && website_id='$web_id' ");
        $user->execute(array("client_id" => $getfrompay['client_id']));
        $user = $user->fetch(PDO::FETCH_ASSOC);	*/
        $extras12['passphrase'] = $extras['client_id'];
        // check V2_hash
        $v2_hash = false;
        $perfectMoneyApiObj = new PerfectMoneyApi();
        $v2_hash = $perfectMoneyApiObj->check_v2_hash($extras12['passphrase']);
        // print_r($v2_hash);
        // exit;
        if ($v2_hash) {
            $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
                ->where("payment_methods_details.method_id", 15)
                ->where("payment_methods_details.website_id", WEBSITE_ID)
                ->first();
            $payment = Payment::where("payments.payment_extra", $tnx_id)
                ->where("payments.website_id", WEBSITE_ID)
                ->first();

            $clientData = DB::table('clients')->where('website_id', WEBSITE_ID)->where('client_id', $payment->client_id)->first();

            $payment_bonus = PaymentBonuses::where('bonus_method', 15)->where('website_id', WEBSITE_ID)->orderBy('bonus_from', 'DESC')->first();
            if (!empty($payment_bonus)) {
                $paymentAmount = $payment->payment_amount + (($payment->payment_amount * $payment_bonus->bonus_amount) / 100);
            } else {
                $paymentAmount = $payment->payment_amount;
            }

            if ($extras['fee'] > 0) {
                $paymentAmount = $paymentAmount - (($payment->payment_amount * $extras['fee']) / 100);
            }
            // $method_extras = json_decode($method->method_extras);
            // $commission = ($paymentAmount * $method_extras->fee)/100;
            // $paymentAmount = $paymentAmount - $commission;
            $paymentAmountInDollarUSD = $paymentAmount;

            /*$currentCurrency = current_currency();
            if ($site_settings->site_currency == "USD") {
                if ($currentCurrency->currency_get != "USD") {
                    $currency_detail = DB::connection("primary")->table('currency')->where('currency_id', 2)->first();
                    $paymentAmountInDollarUSD = $paymentAmount / $currency_detail->currency_value;
                }
            } */
            // echo '<pre>';  print_r($paymentAmountInDollarUSD);exit;

            $updateArr = [
                "payment_amount" => $paymentAmountInDollarUSD,
                "client_balance" => $clientData->balance + $paymentAmountInDollarUSD,
                "payment_status" => 3,
                "payment_delivery" => 2
            ];

            $UpdatePayment = Payment::where("payment_id", $payment->payment_id)
                ->where("website_id", WEBSITE_ID)
                ->update($updateArr);

            $updateArr = [
                "balance" => $clientData->balance + $paymentAmountInDollarUSD
            ];

            $UpdateClient = User::where("client_id", $payment->client_id)
                ->where("website_id", WEBSITE_ID)
                ->update($updateArr);

            return redirect()->route('addfunds')->with('success', "Payment was successful");
        }
    }

    public function paytmQrPayment()
    {
        /*return view('addfunds.set-paytmqr', [
            'user' => User::findOrFail($id)]);*/

        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", 14)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras);
        $notice = $extra->notice;

        $paymentsList = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_type", 2)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->orderBy("payment_methods_details.method_line", "asc")
            ->get();

        $settings = Setting::where('website_id', WEBSITE_ID)->first();
        if ($settings->site_theme) {
            // return response()->json($notice, 200, 'success');
            return view($settings->site_theme . '.addfunds.set-paytmqr', compact('notice', 'paymentsList', 'settings'));
        } else {
            // return response()->json(null, 400, 'error');
            return view('addfunds.set-paytmqr', compact('notice', 'paymentsList', 'settings'));
        }
    }

    public function checkpaytmQrOrderId(Request $request)
    {
        /**
         * import checksum generation utility
         * You can get this utility from https://developer.paytm.com/docs/checksum/
         */
        require_once("PaytmChecksum.php");

        /* initialize an array */
        $paytmParams = array();

        /* body parameters */
        $paytmParams["body"] = array(

            /* Find your MID in your Paytm Dashboard at https://dashboard.paytm.com/next/apikeys */
            "mid" => "YOUR_MID_HERE",

            /* Enter your order id which needs to be check status for */
            "orderId" => "YOUR_ORDER_ID",
        );

        /**
         * Generate checksum by parameters we have in body
         * Find your Merchant Key in your Paytm Dashboard at https://dashboard.paytm.com/next/apikeys 
         */
        $checksum = PaytmChecksum::generateSignature(json_encode($paytmParams["body"], JSON_UNESCAPED_SLASHES), "YOUR_MERCHANT_KEY");

        /* head parameters */
        $paytmParams["head"] = array(

            /* put generated checksum value here */
            "signature"    => $checksum
        );

        /* prepare JSON string for request */
        $post_data = json_encode($paytmParams, JSON_UNESCAPED_SLASHES);

        /* for Staging */
        $url = "https://securegw-stage.paytm.in/v3/order/status";

        /* for Production */
        // $url = "https://securegw.paytm.in/v3/order/status";

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        $response = curl_exec($ch);
        dd("new code");
        /*return view('addfunds.set-paytmqr', [
            'user' => User::findOrFail($id)]);*/

        //return view('addfunds.set-paytmqr');
        $user =  Auth::guard('web')->user();
        //$amount = $request->payment_amount;
        $orderId = $request->order_id;
        $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->pluck('currency');
        $settings = DB::connection('primary')->table('currency')->where('currency_get', $currency)->first();
        $methodId = 14;
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", 14)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);
        // $extra['merchant_mid']; $extra['merchant_key'];
        $checkSum = "";
        $paramList = array();

        $icid = $orderId;
        // $orderId = 'ORDER_' . uniqid(date('YmdHis')); 
        //$TXN_AMOUNT = $amount;
        $merchant_mid = $extra['merchant_mid'];
        $paramList["MID"] = $merchant_mid;
        $paramList["ORDERID"] = $orderId;
        $paramList["TXNID"] = "CICAgljNlePEJQ_";
        // $paramList["UTR"] = $orderId;

        //$merchant_key = $extra['merchant_key'];
        dump($paramList);
        $encdecptmObj = new EncdecPaytm();

        $responseParamList = $encdecptmObj->getTxnStatusNew($paramList);
        dd($responseParamList);

        $checkPaymentData = Payment::where("payments.payment_extra", $icid)
            ->where("payments.website_id", WEBSITE_ID)
            ->where("payments.payment_status", 3)
            ->where("payments.payment_method", 14)
            ->first();
        if (!$checkPaymentData) {
            //print_r($responseParamList);exit;
            if ($responseParamList['STATUS'] == 'TXN_SUCCESS') {
                $amount = $responseParamList['TXNAMOUNT'];

                $extras = json_decode($method->method_extras, true);

                // if ($extras['fee'] > 0) {
                //     $paymentAmount = $payment->payment_amount - (($payment->payment_amount * $extras['fee']) / 100);
                // }

                if ($settings->currency_get == "USD") {
                    $amount = $amount * $settings->currency_value;
                }
                $now_payment_id = 1;
                $last_payment = Payment::where("website_id", WEBSITE_ID)->orderBy("payment_id", "DESC")->first();

                if (!empty($last_payment)) {
                    $now_payment_id = $last_payment->payment_id + 1;
                }

                $insertArr = [
                    "payment_id" => $now_payment_id,
                    "client_id" => $user->client_id,
                    "payment_amount" => $paymentAmountInDollarUSD,
                    "payment_method" => $methodId,
                    "payment_mode" => "Otomatik",
                    "payment_create_date" => date("Y-m-d H:i:s"),
                    "payment_ip" => GetIP(),
                    "payment_extra" => $icid,
                    "website_id" => WEBSITE_ID
                ];

                $payment = Payment::create($insertArr);

                $siteSettings = Setting::where("website_id", WEBSITE_ID)->first();

                $sendmail = $sendsms = 0;
                $successText = 'Your payment notification has been received.';
                if ($siteSettings->alert_newbankpayment == 2) {
                    if ($siteSettings->alert_type == 3) {
                        $sendmail = 1;
                        $sendsms = 1;
                    } elseif ($siteSettings->alert_type == 2) {
                        $sendmail = 1;
                        $sendsms = 0;
                    } elseif ($siteSettings->alert_type == 1) {
                        $sendmail = 0;
                        $sendsms = 1;
                    }
                    if ($sendsms) {
                        //SMSUser($siteSettings->admin_telephone, "New payment request created on your site and ID is: #" . $payment->primary_payment_id);
                    }
                    if ($sendmail) {
                        // sendMail(["subject" => "New payment request", "body" => "New payment request created on your site and ID is: #" . $payment->primary_payment_id, "mail" => $siteSettings->admin_mail]);
                    }
                }
                // print_r($amount);exit;

                $site_settings = DB::table('settings')->where('website_id', WEBSITE_ID)->first();
                $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
                    ->where("payment_methods_details.method_id", 14)
                    ->where("payment_methods_details.website_id", WEBSITE_ID)
                    ->first();

                $payment = Payment::where("payments.payment_extra", $icid)
                    ->where("payments.website_id", WEBSITE_ID)
                    ->first();

                $clientData = DB::table('clients')->where('website_id', WEBSITE_ID)->where('client_id', $payment->client_id)->first();

                $payment_bonus = PaymentBonuses::where('bonus_method', 14)->where('website_id', WEBSITE_ID)->orderBy('bonus_from', 'DESC')->first();
                if (!empty($payment_bonus)) {
                    $paymentAmount = $payment->payment_amount + (($payment->payment_amount * $payment_bonus->bonus_amount) / 100);
                } else {
                    $paymentAmount = $payment->payment_amount;
                }

                if ($extras['fee'] > 0) {
                    $paymentAmount = $paymentAmount - (($payment->payment_amount * $extras['fee']) / 100);
                }
                $paymentAmountInDollarUSD = $paymentAmount;

                $currentCurrency = current_currency();
                /*if ($site_settings->site_currency == "USD") {
                    if ($currentCurrency->currency_get != "USD") {
                        $currency_detail = DB::connection("primary")->table('currency')->where('currency_id', 2)->first();
                        $paymentAmountInDollarUSD = $paymentAmount / $currency_detail->currency_value;
                    }
                
                } */
                $currency_detail = DB::connection("primary")->table('currency')->where('currency_id', 2)->first();
                $paymentAmountInDollarUSD = $paymentAmount / $currency_detail->currency_value;

                $updateArr = [
                    "payment_amount" => $paymentAmountInDollarUSD,
                    "client_balance" => $clientData->balance + $paymentAmountInDollarUSD,
                    "payment_status" => 3,
                    "payment_delivery" => 2
                ];

                $UpdatePayment = Payment::where("payment_id", $payment->payment_id)
                    ->where("website_id", WEBSITE_ID)
                    ->update($updateArr);

                $updateArr = [
                    "balance" => $clientData->balance + $paymentAmountInDollarUSD
                ];
                $UpdateClient = User::where("client_id", $payment->client_id)
                    ->where("website_id", WEBSITE_ID)
                    ->update($updateArr);
                return redirect()->route('addfunds')->with('success', "Payment was successful");
            } else {
                return redirect()->back()->with('error', 'Invalid Order Id!');
            }
        } else {
            return redirect()->back()->with('error', ' Order Id Already Used!');
        }
    }

    public function commonSetPaymentMethod($methodId, $user, $amount, $gatewayName)
    {

        $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->pluck('currency');
        $settings = DB::connection('primary')->table('currency')->where('currency_get', $currency)->first();


        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();


        $extra = json_decode($method->method_extras, true);
        $fields = json_decode($method->method_fields, true);

        $checkSum = "";
        $paramList = array();

        $amount = (float)$amount;

        $icid = md5(rand(1, 999999));
        $TXN_AMOUNT = number_format($amount, 2, '.', '');
        $order_id = time();
        $m_key = $extra['apiPass'];

        $arHash = array(
            $extra['apiId'],
            $order_id,
            $TXN_AMOUNT,
            'USD',
            base64_encode("Balance recharge - " .  auth()->user()->email)
        );


        $arHash[] = $m_key;

        $sign = strtoupper(hash('sha256', implode(':', $arHash)));

        /*txn fields to be added here
        
        
        
        */
        $paramList['m_curr'] = 'USD';
        $paramList['m_amount'] = $TXN_AMOUNT;
        $paramList['m_shop'] = $extra['apiId'];
        $paramList['m_orderid'] = $order_id;
        $paramList['m_desc'] = base64_encode("Balance recharge - " .  auth()->user()->email);
        $paramList['m_sign'] = $sign;

        $paramList["CALLBACK_URL"] = route('addfunds.common-gateway');


        $tnx_id = $icid;
        $now_payment_id = 1;
        $last_payment = Payment::where("website_id", WEBSITE_ID)->orderBy("payment_id", "DESC")->first();

        if (!empty($last_payment)) {
            $now_payment_id = $last_payment->payment_id + 1;
        }

        $insertArr = [
            "payment_id" => $now_payment_id,
            "client_id" => $user->client_id,
            "payment_amount" => $amount,
            "payment_method" => $methodId,
            "payment_mode" => "Otomatik",
            "payment_create_date" => date("Y-m-d H:i:s"),
            "payment_ip" => GetIP(),
            "payment_extra" => $tnx_id,
            "website_id" => WEBSITE_ID
        ];

        $payment = Payment::create($insertArr);

        $siteSettings = Setting::where("website_id", WEBSITE_ID)->first();

        $sendmail = $sendsms = 0;
        $successText = 'Your payment notification has been received.';
        if ($siteSettings->alert_newbankpayment == 2) {
            if ($siteSettings->alert_type == 3) {
                $sendmail = 1;
                $sendsms = 1;
            } elseif ($siteSettings->alert_type == 2) {
                $sendmail = 1;
                $sendsms = 0;
            } elseif ($siteSettings->alert_type == 1) {
                $sendmail = 0;
                $sendsms = 1;
            }
            if ($sendsms) {
                // SMSUser($siteSettings->admin_telephone, "New payment request created on your site and ID is: #" . $payment->primary_payment_id);
            }
            if ($sendmail) {
                // sendMail(["subject" => "New payment request", "body" => "New payment request created on your site and ID is: #" . $payment->primary_payment_id, "mail" => $siteSettings->admin_mail]);
            }
        }
        // print_r($amount);exit;
        $arrData = [];
        $arrData['paramList'] = $paramList;
        $arrData['user'] = $user;
        $arrData['amount'] = $amount;

        return $arrData;
    }

    public function commonGateway(Request $request)
    {
        // print_r($request->PAYMENT_AMOUNT);exit;
        /*
		$currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->pluck('currency');
        $settings = DB::connection('primary')->table('currency')->where('currency_get',$currency)->first();*/
        $site_settings = DB::connection('primary')->table('settings')->where('website_id', WEBSITE_ID)->first();
        $amount = $request->PAYMENT_AMOUNT;
        //$token  = $request->PAYMENT_ID;

        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", 15)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();
        $extras = json_decode($method->method_extras, true);
        $tnx_id = $request->PAYMENT_ID;
        /*
        $getfrompay = $conn->prepare("SELECT * FROM payments WHERE payment_extra=:payment_extra && website_id='$web_id' ");
        $getfrompay->execute(array("payment_extra" => $tnx_id));
        $getfrompay = $getfrompay->fetch(PDO::FETCH_ASSOC);

        $user = $conn->prepare("SELECT * FROM clients WHERE client_id=:client_id && website_id='$web_id' ");
        $user->execute(array("client_id" => $getfrompay['client_id']));
        $user = $user->fetch(PDO::FETCH_ASSOC);	*/
        $extras12['passphrase'] = $extras['client_id'];
        // check V2_hash
        $v2_hash = false;
        $perfectMoneyApiObj = new PerfectMoneyApi();
        $v2_hash = $perfectMoneyApiObj->check_v2_hash($extras12['passphrase']);
        // print_r($v2_hash);
        // exit;
        if ($v2_hash) {
            $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
                ->where("payment_methods_details.method_id", 15)
                ->where("payment_methods_details.website_id", WEBSITE_ID)
                ->first();
            $payment = Payment::where("payments.payment_extra", $tnx_id)
                ->where("payments.website_id", WEBSITE_ID)
                ->first();

            $clientData = DB::table('clients')->where('website_id', WEBSITE_ID)->where('client_id', $payment->client_id)->first();

            $payment_bonus = PaymentBonuses::where('bonus_method', 15)->where('website_id', WEBSITE_ID)->orderBy('bonus_from', 'DESC')->first();
            if (!empty($payment_bonus)) {
                $paymentAmount = $payment->payment_amount + (($payment->payment_amount * $payment_bonus->bonus_amount) / 100);
            } else {
                $paymentAmount = $payment->payment_amount;
            }

            if ($extras['fee'] > 0) {
                $paymentAmount = $paymentAmount - (($payment->payment_amount * $extras['fee']) / 100);
            }
            // $method_extras = json_decode($method->method_extras);
            // $commission = ($paymentAmount * $method_extras->fee)/100;
            // $paymentAmount = $paymentAmount - $commission;
            $paymentAmountInDollarUSD = $paymentAmount;

            /*$currentCurrency = current_currency();
            if ($site_settings->site_currency == "USD") {
                if ($currentCurrency->currency_get != "USD") {
                    $currency_detail = DB::connection("primary")->table('currency')->where('currency_id', 2)->first();
                    $paymentAmountInDollarUSD = $paymentAmount / $currency_detail->currency_value;
                }
            } */
            // echo '<pre>';  print_r($paymentAmountInDollarUSD);exit;

            $updateArr = [
                "payment_amount" => $paymentAmountInDollarUSD,
                "client_balance" => $clientData->balance + $paymentAmountInDollarUSD,
                "payment_status" => 3,
                "payment_delivery" => 2
            ];

            $UpdatePayment = Payment::where("payment_id", $payment->payment_id)
                ->where("website_id", WEBSITE_ID)
                ->update($updateArr);

            $updateArr = [
                "balance" => $clientData->balance + $paymentAmountInDollarUSD
            ];

            $UpdateClient = User::where("client_id", $payment->client_id)
                ->where("website_id", WEBSITE_ID)
                ->update($updateArr);

            return redirect()->route('addfunds')->with('success', "Payment was successful");
        }
    }



    public function setBinance($methodId, $user, $amount)
    {
        $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->pluck('currency');
        $settings = DB::connection('primary')->table('currency')->where('currency_get', $currency)->first();

        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();


        $extra = json_decode($method->method_extras, true);

        $checkSum = "";
        $paramList = array();

        $amount = (float)$amount;

        $icid = md5(rand(1, 999999));
        $TXN_AMOUNT = number_format($amount, 2, '.', '');
        $order_id = time();
        $paramList["env"] = array("terminalType" => "APP");
        $paramList["merchantTradeNo"] = $icid;
        $paramList["orderAmount"] = $TXN_AMOUNT;
        $paramList["currency"] = "USD";
        $paramList["goods"] = "Balance recharge - " .  auth()->user()->email;
        $paramList["CALLBACK_URL"] = route('addfunds.binance');

        $tnx_id = $paramList['merchantTradeNo'];

        $now_payment_id = 1;
        $last_payment = Payment::where("website_id", WEBSITE_ID)->orderBy("payment_id", "DESC")->first();

        if (!empty($last_payment)) {
            $now_payment_id = $last_payment->payment_id + 1;
        }

        $insertArr = [
            "payment_id" => $now_payment_id,
            "client_id" => $user->client_id,
            "payment_amount" => $amount,
            "payment_method" => $methodId,
            "payment_mode" => "Otomatik",
            "payment_create_date" => date("Y-m-d H:i:s"),
            "payment_ip" => GetIP(),
            "payment_extra" => $tnx_id,
            "website_id" => WEBSITE_ID
        ];

        $payment = Payment::create($insertArr);

        $siteSettings = Setting::where("website_id", WEBSITE_ID)->first();

        $sendmail = $sendsms = 0;
        $successText = 'Your payment notification has been received.';
        if ($siteSettings->alert_newbankpayment == 2) {
            if ($siteSettings->alert_type == 3) {
                $sendmail = 1;
                $sendsms = 1;
            } elseif ($siteSettings->alert_type == 2) {
                $sendmail = 1;
                $sendsms = 0;
            } elseif ($siteSettings->alert_type == 1) {
                $sendmail = 0;
                $sendsms = 1;
            }
            if ($sendsms) {
                // SMSUser($siteSettings->admin_telephone, "New payment request created on your site and ID is: #" . $payment->primary_payment_id);
            }
            if ($sendmail) {
                // sendMail(["subject" => "New payment request", "body" => "New payment request created on your site and ID is: #" . $payment->primary_payment_id, "mail" => $siteSettings->admin_mail]);
            }
        }
        // print_r($amount);exit;
        $arrData = [];
        $arrData['paramList'] = $paramList;
        $arrData['user'] = $user;
        $arrData['amount'] = $amount;

        return $arrData;
    }

    public function binance(Request $request)
    {


        $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->first();
        //print_r($currency);exit;
        $settings = DB::connection('primary')->table('currency')->where('currency_get', $currency->currency)->first();
        $site_settings = DB::connection('mysql')->table('settings')->where('website_id', WEBSITE_ID)->first();
        // print_r($settings);exit;
        $amount = $request->amount;
        $token  = $request->razorpay_payment_id;

        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", 13)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();


        $extras = json_decode($method->method_extras, true);

        $binance_pay_key = $extras['apiKey'];
        $binance_pay_secret = $extras['secretKey'];

        $icid = md5(rand(1, 999999));
        // Generate nonce string
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $nonce = '';
        for ($i = 1; $i <= 32; $i++) {
            $pos = mt_rand(0, strlen($chars) - 1);
            $char = $chars[$pos];
            $nonce .= $char;
        }
        $ch = curl_init();
        $timestamp = round(microtime(true) * 1000);
        // Request body
        $request = array(
            "env" => array(
                "terminalType" => "APP"
            ),
            "merchantTradeNo" => mt_rand(982538, 9825382937292),
            "orderAmount" => 25.17,
            "currency" => "BUSD",
            "goods" => array(
                "goodsType" => "01",
                "goodsCategory" => "D000",
                "goodsName" => "Ice Cream",
                "goodsDetail" => "Greentea ice cream cone"
            )
        );

        $json_request = json_encode($request);
        $payload = $timestamp . "\n" . $nonce . "\n" . $json_request . "\n";
        $signature = strtoupper(hash_hmac('SHA512', $payload, $binance_pay_secret));
        $headers = array();
        $headers[] = "Content-Type: application/json";
        $headers[] = "BinancePay-Timestamp: $timestamp";
        $headers[] = "BinancePay-Nonce: $nonce";
        $headers[] = "BinancePay-Certificate-SN: $binance_pay_key";
        $headers[] = "BinancePay-Signature: $signature";

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_URL, " ");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json_request);

        $result = curl_exec($ch);
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        }
        curl_close($ch);

        print_r($result);

        $paramList["CALLBACK_URL"] = route('addfunds.common-gateway');


        $tnx_id = $icid;
        $now_payment_id = 1;
        $last_payment = Payment::where("website_id", WEBSITE_ID)->orderBy("payment_id", "DESC")->first();
    }

    public function initiateBinancePay($methodId, $user, $amount)
    {

        // $settings = DB::connection('primary')->table('currency')->where('currency_get', $currency->currency)->first();
        // $site_settings = DB::connection('mysql')->table('settings')->where('website_id', WEBSITE_ID)->first();
        // print_r($settings);exit;


        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", 117)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();


        $extras = json_decode($method->method_extras, true);

        $binance_pay_key = $extras['apiKey'];
        $binance_pay_secret = $extras['secretKey'];
        // Generate nonce string
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $nonce = '';
        for ($i = 1; $i <= 32; $i++) {
            $pos = mt_rand(0, strlen($chars) - 1);
            $char = $chars[$pos];
            $nonce .= $char;
        }
        $ch = curl_init();
        $timestamp = round(microtime(true) * 1000);
        // Request body
        $request = array(
            "env" => array(
                "terminalType" => "APP"
            ),
            "merchantTradeNo" => mt_rand(982538, 9825382937292),
            "orderAmount" => $amount,
            "currency" => "USD",
            "goods" => "Balance recharge - " .  auth()->user()->email
        );

        $json_request = json_encode($request);
        $payload = $timestamp . "\n" . $nonce . "\n" . $json_request . "\n";
        $signature = strtoupper(hash_hmac('SHA512', $payload, $binance_pay_secret));
        $headers = array();
        $headers[] = "Content-Type: application/json";
        $headers[] = "BinancePay-Timestamp: $timestamp";
        $headers[] = "BinancePay-Nonce: $nonce";
        $headers[] = "BinancePay-Certificate-SN: $binance_pay_key";
        $headers[] = "BinancePay-Signature: $signature";

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_URL, "https://bpay.binanceapi.com/binancepay/openapi/v2/order");
        // curl_setopt($ch, CURLOPT_URL, "https://testnet.binance.vision/binancepay/openapi/v2/order");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json_request);

        $result = curl_exec($ch);
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        }
        curl_close($ch);
        return $result;
        //Redirect user to the payment page

    }

    public function setPhonePe($methodId, $user, $amount)
    {
        $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->pluck('currency');
        $settings = DB::connection('primary')->table('currency')->where('currency_get', $currency)->first();

        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();


        $extra = json_decode($method->method_extras, true);

        $checkSum = "";
        $paramList = array();

        if ($settings->currency_get == "USD") {
            $amount = $amount * $settings->currency_value;
        }

        $icid = uniqid();
        // $TXN_AMOUNT = number_format($amount,2,'.','');
        $TXN_AMOUNT = 10000;
        $merchantId = $extra['merchantId'];
        $paramList["merchantId"] = "PGTESTPAYUAT1";
        $paramList["merchantTransactionId"] = $icid;
        $paramList["merchantUserId"] = "MUID123";
        $paramList["amount"] = $TXN_AMOUNT;
        $paramList['redirectUrl'] = route('addfunds.phonepe');
        $paramList['redirectMode'] = 'POST';
        $paramList['callbackUrl'] = route('addfunds.phonepe');
        // $paramList['mobileNumber'] = $user->mobile;
        $paramList['mobileNumber'] = '9999999991';
        $paramList['paymentInstrument'] = array('type' => 'PAY_PAGE');

        // {
        //     "merchantId": "PGTESTPAYUAT",
        //     "merchantTransactionId": "MT7850590068188104",
        //     "merchantUserId": "MUID123",
        //     "amount": 10000,
        //     "redirectUrl": "https://webhook.site/redirect-url",
        //     "redirectMode": "REDIRECT",
        //     "callbackUrl": "https://webhook.site/callback-url",
        //     "mobileNumber": "9999999999",
        //     "paymentInstrument": {
        //       "type": "PAY_PAGE"
        //     }
        //   }


        $encode = base64_encode(json_encode($paramList));


        $saltKey = $extra['saltKey'];
        $saltIndex = $extra['saltIndex'];

        $string = $encode . '/pg/v1/pay' . $saltKey;
        $sha256 = hash('sha256', $string);

        $finalXHeader = $sha256 . '###' . $saltIndex;

        $url = "https://api-preprod.phonepe.com/apis/pg-sandbox/pg/v1/pay";


        $response = Curl::to($url)
            ->withHeader('Content-Type:application/json')
            ->withHeader('X-VERIFY:' . $finalXHeader)
            ->withData(json_encode(['request' => $encode]))
            ->post();

        $rData = json_decode($response);
        dd($rData);
        //print_r($statusCheckSum);exit;

        //print_r($responseParamList);exit;
        $last_payment = Payment::where("website_id", WEBSITE_ID)->orderBy("payment_id", "DESC")->first();

        $now_payment_id = 1;
        $last_payment = Payment::where("website_id", WEBSITE_ID)->orderBy("payment_id", "DESC")->first();

        if (!empty($last_payment)) {
            $now_payment_id = $last_payment->payment_id + 1;
        }

        $insertArr = [
            "payment_id" => $now_payment_id,
            "client_id" => $user->client_id,
            "payment_amount" => $amount,
            "payment_method" => $methodId,
            "payment_mode" => "Otomatik",
            "payment_create_date" => date("Y-m-d H:i:s"),
            "payment_ip" => GetIP(),
            "payment_extra" => $icid,
            "website_id" => WEBSITE_ID
        ];

        $payment = Payment::create($insertArr);

        $siteSettings = Setting::where("website_id", WEBSITE_ID)->first();

        $sendmail = $sendsms = 0;
        $successText = 'Your payment notification has been received.';
        if ($siteSettings->alert_newbankpayment == 2) {
            if ($siteSettings->alert_type == 3) {
                $sendmail = 1;
                $sendsms = 1;
            } elseif ($siteSettings->alert_type == 2) {
                $sendmail = 1;
                $sendsms = 0;
            } elseif ($siteSettings->alert_type == 1) {
                $sendmail = 0;
                $sendsms = 1;
            }
            if ($sendsms) {
                //SMSUser($siteSettings->admin_telephone, "New payment request created on your site and ID is: #" . $payment->primary_payment_id);
            }
            if ($sendmail) {
                // sendMail(["subject" => "New payment request", "body" => "New payment request created on your site and ID is: #" . $payment->primary_payment_id, "mail" => $siteSettings->admin_mail]);
            }
        }
        // print_r($amount);exit;
        $arrData = [];
        $arrData['paramList'] = $paramList;
        $arrData['user'] = $user;
        $arrData['icid'] = $icid;
        $arrData['amount'] = $amount;
        $arrData['url'] = $rData->data->instrumentResponse->redirectInfo->url;
        return $arrData;
    }

    public function phonepe(Request $request)
    {
        $input = $request->all();

        $saltKey = '099eb0cd-02cf-4e2a-8aca-3e6c6aff0399';
        $saltIndex = 1;

        $finalXHeader = hash('sha256', '/pg/v1/status/' . $input['merchantId'] . '/' . $input['transactionId'] . $saltKey) . '###' . $saltIndex;

        $response = Curl::to('https://api-preprod.phonepe.com/apis/pg-sandbox/pg/v1/status/' . $input['merchantId'] . '/' . $input['transactionId'])
            ->withHeader('Content-Type:application/json')
            ->withHeader('accept:application/json')
            ->withHeader('X-VERIFY:' . $finalXHeader)
            ->withHeader('X-MERCHANT-ID:' . $input['transactionId'])
            ->get();

        dd(json_decode($response));
    }

    public function setStripe($amount)
    {
        // dd($amount);
        require_once base_path('vendor') . '\autoload.php';
        // include_once url('/').'vender/stripe/secrets.php';
        $stripeSecretKey = "sk_test_tR3PYbcVNZZ796tH88S4VQ2u";
        $stripe = new \Stripe\StripeClient($stripeSecretKey);
        header('Content-Type: application/json');

        try {
            // retrieve JSON from POST body
            $jsonStr = file_get_contents('php://input');
            $jsonObj = json_decode($jsonStr);

            // Create a PaymentIntent with amount and currency
            $paymentIntent = $stripe->paymentIntents->create([
                'amount' => $amount,
                'currency' => 'usd',
                // In the latest version of the API, specifying the `automatic_payment_methods` parameter is optional because Stripe enables its functionality by default.
                'automatic_payment_methods' => [
                    'enabled' => true,
                ],
            ]);

            $output = [
                'clientSecret' => $paymentIntent->client_secret,
            ];

            return json_encode($output);
            // return redirect(route('addfunds'));
        } catch (Error $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function GpayIndex() {
        return view('simple.addfunds.gpay');
    }
}
