<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Payment;
use App\Models\User;
use App\Models\Setting;
use App\Models\Pages;
use App\Models\PaymentMethodDetail;
use App\Models\PaymentBonuses;
use App\Services\Payment\PaymentManager;


class AddFundsController extends Controller
{
    protected $paymentManager;


   public function __construct(PaymentManager $paymentManager)
    {
        $this->middleware('auth');
        $this->paymentManager = $paymentManager;
    }


    public function index(Request $request)
    {
        if (Auth::guard('web')->check()) {
            $siteSettings = Setting::where('website_id', WEBSITE_ID)->first();
            $currency = current_currency();
            $currency_detail = DB::connection('primary')->table('currency')
                ->where('currency_id', $currency->currency_id)
                ->first();

            $user = Auth::guard('web')->user();

            $paymentsList = PaymentMethodDetail::join('payment_methods', 'payment_methods_details.method_id', '=', 'payment_methods.id')
                ->where('payment_methods_details.method_type', 2)
                ->where('payment_methods_details.website_id', WEBSITE_ID)
                ->orderBy('payment_methods_details.method_line', 'asc')
                ->get();

            $transactions = Payment::join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method')
                ->where('payments.client_id', $user->client_id)
                ->where('payments.payment_status', 3)
                ->where('payments.website_id', WEBSITE_ID)
                ->orderBy('payments.primary_payment_id', 'desc')
                ->get();

            $pageContent = Pages::join('pages_content', 'pages_content.page_id', '=', 'pages.page_id')
                ->where('pages.page_get', 'addfunds')
                ->where('pages_content.website_id', WEBSITE_ID)
                ->first();

            $settings = Setting::where('website_id', WEBSITE_ID)->first();

            return view($settings->site_theme ? $settings->site_theme . '.addfunds.index' : 'addfunds.index', 
                compact('user', 'paymentsList', 'transactions', 'pageContent', 'currency', 'currency_detail', 'settings'));
        } else {
            return redirect('login');
        }
    }

    public function initiatePayment(Request $request)
    {
        $user = Auth::user();
        $currency = current_currency(); // or define default
        $amount = $request->amount;
        $methodId = $request->method_id;
    
        $paymentMethod = PaymentMethodDetail::with('method')
            ->where('method_id', $methodId)
            ->where('website_id', WEBSITE_ID)
            ->first();
    
        if (!$paymentMethod) {
            return response()->json(['success' => false, 'message' => 'Invalid payment method.']);
        }
    
        $icid = md5(uniqid(rand(), true));
        $gateway = (new PaymentManager())->gateway($methodId);
    
        try {
            DB::beginTransaction();
    
            $paymentId = DB::table('payments')->where('website_id', WEBSITE_ID)->max('payment_id') + 1;
    
            DB::table('payments')->insert([
                'payment_id' => $paymentId,
                'website_id' => WEBSITE_ID,
                'client_id' => $user->client_id,
                'payment_amount' => $amount,
                'payment_method' => $methodId,
                'payment_mode' => 'Auto',
                'payment_create_date' => now(),
                'payment_ip' => $request->ip(),
                'payment_extra' => $icid,
                'payment_status' => 1,
            ]);
    
            DB::commit();
    
            $response = $gateway->initiatePayment($amount, $paymentMethod->method_extras['checkout_currency'] ?? $currency->currency_get, $user, $icid);
    
        //     return response()->json(['success' => true] + $response);
        // } catch (\Exception $e) {
        //     DB::rollBack();
        //     \Log::error('Initiate Razorpay Payment Error: ' . $e->getMessage());
        //     return response()->json(['success' => false, 'message' => 'Payment could not be initiated.']);
        
        return response()->json(['success' => true] + $response);
    
        } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Initiate Razorpay Payment Error: ' . $e->getMessage());
    
        return response()->json([
            'success' => false,
            'message' => $e->getMessage() // e.g. "Minimal amount $1.00"
        ]);
    
            
        }
    }
    
    
 
 /**
     * Handle user redirect callback (e.g., Razorpay)
     */
    public function handleCallback(Request $request, $gatewayName)
    {
        return $this->processGatewayRequest($request, $gatewayName, 'callback');
    }

    /**
     * Handle webhook (automatic confirmation, e.g., Heleket)
     */
    public function handleWebhook(Request $request, $gatewayName)
    {
        return $this->processGatewayRequest($request, $gatewayName, 'webhook');
    }


    /**
     * Handle manual verification (API check, e.g., PaytmQR)
     */
    public function handleManualVerification(Request $request, $gatewayName)
    {
        return $this->processGatewayRequest($request, $gatewayName, 'verify');
    }

    /**
     * Dynamic handler for all gateways
     */
    protected function processGatewayRequest(Request $request, $gatewayName, $type = 'callback')
    {
        try {
            // Get method ID dynamically
            $methodId = PaymentMethodDetail::where('method_extras->name', $gatewayName)
                ->where('website_id', WEBSITE_ID)
                ->value('method_id');

            if (!$methodId) {
                $message = "Invalid payment gateway: {$gatewayName}";
                Log::error($message);
                return $this->responseBasedOnType($type, ['success' => false, 'message' => $message]);
            }

            $gateway = $this->paymentManager->gateway($methodId);

            // Determine which method to call
            switch ($type) {
                case 'webhook':
                    if (!method_exists($gateway, 'handleWebhook')) {
                        throw new \Exception("Gateway {$gatewayName} does not support webhooks.");
                    }
                    $result = $gateway->handleWebhook($request);
                    break;

                case 'verify':
                    if (method_exists($gateway, 'handleManualVerification')) {
                        $result = $gateway->handleManualVerification($request);
                    } else if (method_exists($gateway, 'verifyPayment')) {
                        $transactionId = $request->input('icid');
                        $status = $gateway->verifyPayment($transactionId);
                        $result = [
                            'success' => $status,
                            'message' => $status ? 'Payment verified successfully.' : 'Payment verification failed.',
                            'transaction_id' => $transactionId,
                        ];
                    } else {
                        throw new \Exception("Gateway {$gatewayName} does not support manual verification.");
                    }
                    break;


                case 'callback':
                default:
                    if (!method_exists($gateway, 'handleCallback')) {
                        throw new \Exception("Gateway {$gatewayName} does not support callback handling.");
                    }
                    $result = $gateway->handleCallback($request);
                    break;
            }

            return $this->responseBasedOnType($type, $result);

        } catch (\Exception $e) {
            Log::error("Gateway {$gatewayName} {$type} error: " . $e->getMessage());
            return $this->responseBasedOnType($type, ['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Return response based on type
     */
    protected function responseBasedOnType($type, array $result)
    {
        switch ($type) {
            case 'webhook':
            case 'verify':
                // JSON response for webhook or manual verification
                return response()->json($result);

            case 'callback':
            default:
                // Redirect for user callback
                if (!empty($result['success']) && $result['success'] === true) {
                    return redirect()->route('addfunds')->with('success', $result['message'] ?? 'Payment successful.');
                } else {
                    return redirect()->route('addfunds')->with('error', $result['message'] ?? 'Payment failed.');
                }
        }
    }
}