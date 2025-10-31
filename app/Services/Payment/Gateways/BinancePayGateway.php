<?php

namespace App\Services\Payment\Gateways;

use App\Services\Payment\PaymentGatewayInterface;
use App\Models\Payment;
use App\Models\PaymentMethodDetail;
use App\Models\PaymentBonuses;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class BinancePayGateway implements PaymentGatewayInterface
{
    protected $config;
    protected $methodId;

    public function __construct($methodId)
    {
        $this->methodId = $methodId;
        $gateway = PaymentMethodDetail::where('method_id', $methodId)
            ->where('website_id', WEBSITE_ID)
            ->firstOrFail();

        $this->config = (array) $gateway->method_extras; 
        // stores api_key, secret_key, qr_code_url, min, max
    }

    /**
     * Initiate Payment: show modal with QR and Order ID entry
     */
      public function initiatePayment($amount, $currency, $user, $icid)
    {
        if ($amount < $this->config['min']) {
            throw new \Exception('Minimal amount $' . number_format($this->config['min'], 2));
        }
    
        if ($amount > $this->config['max']) {
            throw new \Exception('Maximum amount $' . number_format($this->config['max'], 2));
        }
    
        $qrUrl     = $this->config['qr_code_url'] ?? '';
        $binanceId = $this->config['binance_id'] ?? '';
    
        
        $paymentLink = null;
        try {
            if (!empty($qrUrl)) {
                $qrPath = storage_path('app/public/binance_tmp.png');
                file_put_contents($qrPath, file_get_contents($qrUrl));
    
                if (class_exists(\Zxing\QrReader::class)) {
                    $qrcode = new \Zxing\QrReader($qrPath);
                    $text   = $qrcode->text();
                    if ($text && str_starts_with($text, 'http')) {
                        $paymentLink = $text;
                    }
                }
            }
        } catch (\Exception $e) {
            // \Log::error("Binance QR decode failed: ".$e->getMessage());
        }
    
        $openBtn = $paymentLink
            ? "<a href='{$paymentLink}' target='_blank' style='display:inline-block;margin-top:8px;padding:6px 12px;background:#f3ba2f;color:#000;border-radius:5px;text-decoration:none;font-weight:600;font-size:13px;'>Open Binance App</a>"
            : "";
    
        $modalScript = <<<JS
        (function(){
            let modal = document.createElement('div');
            modal.id = 'binanceModal';
            modal.style = "position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);display:flex;align-items:center;justify-content:center;z-index:9999;overflow:auto;padding:20px;";
            modal.innerHTML = `
                <div style="background:#fff;padding:18px;border-radius:10px;width:360px;max-width:95%;position:relative;box-shadow:0 4px 12px rgba(0,0,0,0.15);">
                    <!-- Close -->
                    <span id="binanceClose" style="position:absolute;top:8px;right:12px;font-size:18px;cursor:pointer;">✖</span>
    
    
                    <!-- Header -->
                    <h2 style="text-align:center;margin-bottom:10px;font-size:26px;color:#333;font-weight:bold;">Binance Internal Transfer</h2>
                    <hr>
    
                    <!-- Step Indicator -->
                    <div style="display:flex;justify-content:space-between;margin-bottom:15px;font-size:13px;">
                        <div id="step1tab" style="flex:1;text-align:center;font-weight:bold;color:#337AB7;border-bottom:2px solid #f3ba2f;padding:5px;">
                            Step 1: Make Payment
                        </div>
                        <div id="step2tab" style="flex:1;text-align:center;font-weight:bold;color:#aaa;border-bottom:2px solid #eee;padding:5px;">
                            Step 2: Verify
                        </div>
                    </div>
    
                    <!-- Step 1 -->
                    
                     <div style="display:flex;gap:15px;margin-bottom:15px;">
                            <!-- Amount -->
                        <div style="flex:1;">
                            <label style="display:block;font-weight:bold;color:#444;font-size:13px;margin-bottom:4px;">
                                Amount
                            </label>
                            <div style="padding:10px;text-align:center;
                                        background:#eee;
                                        border-radius:6px;">
                                <span style="font-size:16px;color:#444;">{$amount}</span>
                                <span style="font-size:14px;color:#444;margin-left:3px;">USDT</span>
                            </div>
                        </div>
                    
                        <!-- Binance ID -->
                        <div style="flex:1;">
                            <label style="display:block;font-weight:bold;color:#444;font-size:13px;margin-bottom:4px;">
                                Binance ID
                            </label>
                            <div style="padding:10px;text-align:center;
                                        background:#eee;
                                        border-radius:6px;
                                        position:relative;">
                                <span id="binanceIdText" style="font-size:16px;color:#444;">{$binanceId}</span>
                                <i id="copyBinanceId" class="fa fa-copy"
                                   style="position:absolute;right:14px;top:50%;
                                          transform:translateY(-50%);
                                          cursor:pointer;
                                          color:#777;
                                          font-size:15px;"></i>
                            </div>
                        </div>
                    </div>
    
    
    
                        <!-- QR Code -->
                        <div id="step1" style="border:1px solid #ddd;border-radius:6px;padding:12px;">
                        <div style="text-align:center;margin-bottom:8px;">
                            <img src="{$qrUrl}" alt="Binance QR" style="max-width:150px;border:1px solid #eee;padding:4px;border-radius:6px;"/>
                        </div>
    
                        <!-- Open in Binance App -->
                        <div style="text-align:center;margin-bottom:10px;">
                            {$openBtn}
                        </div>
    
                        <!-- Instructions -->
                        <div style="font-size:12px;color:#555;margin-bottom:12px;">
                            <ol style="padding-left:16px;margin:0;">
                                <li>Copy the Binance ID or scan the QR code.</li>
                                <li>Send <b>{$amount} {$currency}</b> from your Binance App.</li>
                                <li>Click <b>Complete Payment</b> after sending.</li>
                            </ol>
                        </div>
                         <hr>
                        <button type="button" id="goToStep2" style="width:100%;padding:10px;background:#337AB7;color:#fff;border:none;border-radius:5px;font-weight:600;font-size:14px;cursor:pointer;">
                            Complete Payment
                        </button>
                    </div>
    
                    <!-- Step 2 -->
                <div id="step2" style="display:none;">
                
                    <!-- Order ID OUTSIDE the bordered box -->
                    <label for="binance_order" style="font-weight:bold;color:#444;font-size:13px;display:block;margin-bottom:6px;">
                        Enter your Binance Order ID
                    </label>
                    <input type="text" id="binance_order" placeholder="Order ID" 
                           style="width:100%;padding:8px;border:2px solid #ccc;
                                  border-radius:5px;font-size:13px;margin-bottom:15px;">
                
                    <!-- Instructions + Verify button INSIDE box -->
                         <br>
                         <br>
                        <div style="text-align:center;margin-bottom:12px;">
                            <img src="/public/images/binance-example.png" alt="Example Order ID" 
                                 style="max-width:180px;border:1px solid #eee;padding:4px;border-radius:5px;"/>
                            
                            <p style="font-size:12px;color:#555;margin-top:7px;">
                                1. Copy the Order ID from the successful payment details in your Binance account.
                            </p>
                            <p style="font-size:12px;color:#555;margin-top:7px;">
                                2. Paste it into the field above and tap "Verify Payment".
                            </p>
                        </div>
                        <hr>
                        <button type="button" id="binance_verify_btn" 
                                style="width:100%;padding:10px;background:#337AB7;color:#fff;
                                       border:none;border-radius:5px;font-weight:600;
                                       font-size:14px;cursor:pointer;">
                            Verify Payment
                        </button>
                    </div>
                </div>
    
            `;
            document.body.appendChild(modal);
    
            document.getElementById('binanceClose').addEventListener('click', function(){
                document.getElementById('binanceModal').remove();
                window.location.reload(); // 🔄 refresh current page
            });
    
            // Copy Binance ID
            document.getElementById('copyBinanceId').addEventListener('click', function(){
                const text = document.getElementById('binanceIdText').innerText;
                navigator.clipboard.writeText(text).then(()=>{
                    toastr.success('Binance ID copied!');
                });
            });
    
            // Switch to Step 2
            document.getElementById('goToStep2').addEventListener('click', function(){
                document.getElementById('step1').style.display = 'none';
                document.getElementById('step2').style.display = 'block';
                document.getElementById('step1tab').style.color = '#aaa';
                document.getElementById('step1tab').style.borderBottom = '2px solid #eee';
                document.getElementById('step2tab').style.color = '#337AB7';
                document.getElementById('step2tab').style.borderBottom = '2px solid #337AB7';
                setTimeout(()=> document.getElementById('binance_order').focus(), 200);
            });
    
            // Verify submit
            document.getElementById('binance_verify_btn').addEventListener('click', function(){
                let orderId = document.getElementById('binance_order').value.trim();
                if(!orderId){ toastr.warning('Please enter Binance Order ID'); return; }
    
                fetch('/addfunds/verify/binancepay', {
                    method: 'POST',
                    headers: {
                        'Content-Type':'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ order_id: orderId, icid: '{$icid}' })
                })
                .then(res => res.json())
                .then(data => {
                    if(data.success){
                        if(data.status === 'already_processed'){
                            toastr.warning(data.message);
                        } else {
                            toastr.success('' + data.message);
                            setTimeout(() => { window.location.href = '/addfunds'; }, 1500);
                        }
                    } else {
                        toastr.error('' + (data.message || 'Verification failed.'));
                    }
                })
                .catch(err => {
                    toastr.error('Network error. Try again.');
                    console.error(err);
                });
            });
    })();
JS;
    
        return [
            'success' => true,
            'script'  => $modalScript,
            'icid'    => $icid,
            'message' => 'Binance Pay modal loaded.'
        ];
    }

    /**
     * Verify Binance Pay Payment by Order ID
     */
    public function verifyPayment($orderId): bool
    {
        try {
            $baseUrl = "https://api.binance.com";
            $apiKey = $this->config['api_key'];
            $secretKey = $this->config['secret_key'];

            $params = [
                "limit" => 50,
                "timestamp" => round(microtime(true) * 1000),
            ];

            $query = http_build_query($params);
            $signature = hash_hmac('sha256', $query, $secretKey);
            $query .= "&signature={$signature}";

            $response = Http::withHeaders([
                "X-MBX-APIKEY" => $apiKey
            ])->get("{$baseUrl}/sapi/v1/pay/transactions?{$query}");

            $transactions = $response->json();

            if (empty($transactions['data'])) {
                return false;
            }

            foreach ($transactions['data'] as $txn) {
                if (
                    isset($txn['orderId']) &&
                    $txn['orderId'] === $orderId &&
                    floatval($txn['amount']) > 0
                ) {
                    return true;
                }
            }

            return false;

        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Manual Verification
     */
    public function handleManualVerification(Request $request): array
    {
        $orderId = $request->input('order_id'); 
        $icid    = $request->input('icid');  

        if(!$orderId || !$icid){
            return ['success'=>false,'message'=>'Missing Order ID or ICID'];
        }

        if(!$this->verifyPayment($orderId)){
            return ['success'=>false,'message'=>'Invalid or Unverified Order ID.'];
        }

        return $this->handleCallback(new Request([
            'order_id' => $orderId,
            'icid'     => $icid
        ]));
    }

    /**
     * Callback → update wallet
     */
    public function handleCallback(Request $request): array
    {
        try {
            $orderId       = $request->input('order_id'); 
            $transactionId = $request->input('icid');   
    
            if (!$orderId || !$transactionId) {
                return ['success' => false, 'message' => 'Missing order_id or icid'];
            }
    
            // Prevent duplicate processing
            $existing = Payment::where('memo', $orderId)
                ->where('website_id', WEBSITE_ID)
                ->where('payment_status', 3)
                ->first();
    
            if ($existing) {
                return [
                    'success' => true,
                    'message' => 'Payment already processed.',
                    'status'  => 'already_processed'
                ];
            }
    
            // Call Binance API for transactions
            $baseUrl   = "https://api.binance.com";
            $apiKey    = $this->config['api_key'];
            $secretKey = $this->config['secret_key'];
    
            $params = [
                "limit" => 50,
                "timestamp" => round(microtime(true) * 1000),
            ];
            $query = http_build_query($params);
            $signature = hash_hmac('sha256', $query, $secretKey);
            $query .= "&signature={$signature}";
    
            $response = Http::withHeaders([
                "X-MBX-APIKEY" => $apiKey
            ])->get("{$baseUrl}/sapi/v1/pay/transactions?{$query}");
    
            $binanceResponse = $response->json();
    
            if (empty($binanceResponse['data'])) {
                return ['success' => false, 'message' => 'No transactions returned from Binance.'];
            }
    
            // Strict transaction match
            $match = null;
            foreach ($binanceResponse['data'] as $txn) {
                if (
                    isset($txn['orderId']) &&
                    $txn['orderId'] === $orderId &&
                    floatval($txn['amount']) > 0
                ) {
                    $match = $txn;
                    break;
                }
            }
    
            if (!$match) {
                return ['success' => false, 'message' => 'Payment not successful or transaction not found.'];
            }
    
            // Payment matched � continue wallet update
            $paidAmount       = floatval($match['amount']);
            $checkoutCurrency = 'USD'; // default for Binance Pay
            $siteCurrency     = DB::table('settings')->value('site_currency');
    
            if ($siteCurrency !== $checkoutCurrency) {
                $rates = DB::connection('primary')->table('currency')
                    ->pluck('currency_value', 'currency_get')
                    ->toArray();
                $finalAmount = convertCurrency($paidAmount, $checkoutCurrency, $siteCurrency, $rates);
            } else {
                $finalAmount = $paidAmount;
            }
    
            $payment = Payment::where('payment_extra',$transactionId)
                ->where('website_id', WEBSITE_ID)
                ->first();
    
            $user = Auth::guard('web')->user();
    
            if (!$payment) {
                $now_payment_id = Payment::where("website_id", WEBSITE_ID)->max('payment_id') + 1;
                $payment = Payment::create([
                    "payment_id" => $now_payment_id,
                    "client_id" => $user->client_id,
                    "payment_amount" => $finalAmount,
                    "payment_method" => $this->methodId,
                    "payment_mode" => "Manual",
                    "payment_create_date" => date("Y-m-d H:i:s"),
                    "payment_ip" => $request->ip(),
                    "payment_extra" => $transactionId,
                    "memo" => $orderId,
                    "website_id" => WEBSITE_ID
                ]);
            }
    
            // Update wallet
            $clientData = DB::table('clients')
                ->where('website_id', WEBSITE_ID)
                ->where('client_id', $payment->client_id)
                ->first();
    
            $extras = (array) $this->config;
    
            // Bonus
            $payment_bonus = PaymentBonuses::where('bonus_method', $this->methodId)
                ->where('website_id', WEBSITE_ID)
                ->orderBy('bonus_from', 'DESC')
                ->first();
    
            if (!empty($payment_bonus)) {
                $finalAmount += ($finalAmount * $payment_bonus->bonus_amount) / 100;
            }
    
            // Fee
            if (!empty($extras['fee']) && $extras['fee'] > 0) {
                $finalAmount -= ($finalAmount * $extras['fee']) / 100;
            }
    
            Payment::where("payment_id",$payment->payment_id)
                ->where("website_id",WEBSITE_ID)
                ->update([
                    "payment_amount"=>$finalAmount,
                    "payment_status"=>3,
                    "payment_delivery"=>2,
                    "memo"=>$orderId,
                    "client_balance"=>$clientData->balance
                ]);
    
            User::where("client_id",$payment->client_id)
                ->where("website_id",WEBSITE_ID)
                ->update([
                    "balance"=>$clientData->balance + $finalAmount
                ]);
    
            return [
                'success' => true,
                'message' => 'Payment successful!',
                'status'  => 'captured',
                'transaction_id' => $transactionId,
                'order_id' => $orderId,
                'amount_added' => $finalAmount,
                'currency' => $siteCurrency
            ];
    
        } catch (\Exception $e) {
            return ['success'=>false,'message'=>'Payment verification failed: '.$e->getMessage()];
        }
    }


    public function handleWebhook(Request $request): array
    {
        return $this->handleCallback($request);
    }
}
