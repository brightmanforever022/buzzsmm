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
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class BharatPeGateway implements PaymentGatewayInterface
{
    protected $config;
    protected $methodId;

    public function __construct($methodId)
    {
        $this->methodId = $methodId;
        $gateway = PaymentMethodDetail::where('method_id', $methodId)
            ->where('website_id', WEBSITE_ID)
            ->firstOrFail();

        $this->config = (array) $gateway->method_extras; // store token in method_extras['token']
    }

    /**
     * Initiate Payment: show modal for UTR ID entry
     */
    public function initiatePayment($amount, $currency, $user, $icid)
{
    if ($amount < $this->config['min']) {
        throw new \Exception('Minimal amount ₹' . number_format($this->config['min'], 2));
    }

    if ($amount > $this->config['max']) {
        throw new \Exception('Maximum amount ₹' . number_format($this->config['max'], 2));
    }

    $qrUrl = $this->config['qr_code_url'] ?? '';

    $modalScript = <<<JS
    (function(){
        let modal = document.createElement('div');
        modal.id = 'bharatpeModal';
        modal.style = "position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);display:flex;align-items:center;justify-content:center;z-index:9999;overflow:auto;padding:20px;";
        modal.innerHTML = `
            <div style="background:#fff;padding:18px;border-radius:10px;width:360px;max-width:95%;position:relative;box-shadow:0 4px 12px rgba(0,0,0,0.15);">
                <!-- Close -->
                <span id="bharatpeClose" style="position:absolute;top:8px;right:12px;font-size:18px;cursor:pointer;">✖</span>

                <!-- Header -->
                <h2 style="text-align:center;margin-bottom:10px;font-size:22px;color:#333;font-weight:bold;">BharatPe Payment</h2>
                <hr>

                <!-- Step Indicator -->
                <div style="display:flex;justify-content:space-between;margin-bottom:15px;font-size:13px;">
                    <div id="step1tab" style="flex:1;text-align:center;font-weight:bold;color:#00afcb;border-bottom:2px solid #00afcb;padding:5px;">
                        Step 1: Make Payment
                    </div>
                    <div id="step2tab" style="flex:1;text-align:center;font-weight:bold;color:#aaa;border-bottom:2px solid #eee;padding:5px;">
                        Step 2: Verify
                    </div>
                </div>

                <!-- Step 1 -->
                <div id="step1">
                    <div style="margin-bottom:15px;">
                        <label style="display:block;font-weight:bold;color:#444;font-size:13px;margin-bottom:4px;">
                            Amount
                        </label>
                        <div style="padding:10px;text-align:center;background:#eee;border-radius:6px;">
                            <span style="font-size:16px;color:#444;">{$amount}</span>
                            <span style="font-size:14px;color:#444;margin-left:3px;">INR</span>
                        </div>
                    </div>

                    <!-- QR Code -->
                    <div style="border:1px solid #ddd;border-radius:6px;padding:12px;">
                        <div style="text-align:center;margin-bottom:8px;">
                            <img src="{$qrUrl}" alt="BharatPe QR" style="max-width:150px;border:1px solid #eee;padding:4px;border-radius:6px;"/>
                        </div>

                        <!-- Instructions -->
                        <div style="font-size:12px;color:#555;margin-bottom:12px;">
                            <ol style="padding-left:16px;margin:0;">
                                <li>Scan the QR code in your <b>any UPI App</b>.</li>
                                <li>Send <b>{$amount} INR</b> to complete the payment.</li>
                                <li>Click <b>Complete Payment</b> after sending.</li>
                            </ol>
                        </div>
                        <hr>
                        <button type="button" id="goToStep2" style="width:100%;padding:10px;background:#00afcb;color:#fff;border:none;border-radius:5px;font-weight:600;font-size:14px;cursor:pointer;">
                            Complete Payment
                        </button>
                    </div>
                </div>

                <!-- Step 2 -->
                <div id="step2" style="display:none;">
                
                    <div style="padding:10px;text-align:center;background:#eee;border-radius:6px;">
                        <span style="font-size:16px;color:#444;">{$amount}</span>
                        <span style="font-size:14px;color:#444;margin-left:3px;">INR</span>
                    </div>
                    <label for="bharatpe_utr" style="font-weight:bold;color:#444;font-size:13px;display:block;margin-bottom:6px;">
                        Enter your UTR ID
                    </label>
                    <input type="text" id="bharatpe_utr" placeholder="UTR ID" 
                           style="width:100%;padding:8px;border:2px solid #ccc;border-radius:5px;font-size:13px;margin-bottom:15px;">

                    <div style="text-align:center;margin-bottom:12px;">
                        <img src="/public/images/bharatpe-example.png" alt="Example UTR ID" 
                             style="max-width:180px;border:1px solid #eee;padding:4px;border-radius:5px;"/>
                        <p style="font-size:12px;color:#555;margin-top:7px;">
                            1. Copy the UTR ID from your UPI app payment details.
                        </p>
                        <p style="font-size:12px;color:#555;margin-top:7px;">
                            2. Paste it above and click "Verify Payment".
                        </p>
                    </div>
                    <hr>
                    <button type="button" id="bharatpe_verify_btn" 
                            style="width:100%;padding:10px;background:#00afcb;color:#fff;border:none;border-radius:5px;font-weight:600;font-size:14px;cursor:pointer;">
                        Verify Payment
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);

        // Close
        document.getElementById('bharatpeClose').addEventListener('click', function(){
            document.getElementById('bharatpeModal').remove();
            window.location.reload();
        });

        // Switch to Step 2
        document.getElementById('goToStep2').addEventListener('click', function(){
            document.getElementById('step1').style.display = 'none';
            document.getElementById('step2').style.display = 'block';
            document.getElementById('step1tab').style.color = '#aaa';
            document.getElementById('step1tab').style.borderBottom = '2px solid #eee';
            document.getElementById('step2tab').style.color = '#00afcb';
            document.getElementById('step2tab').style.borderBottom = '2px solid #00afcb';
            setTimeout(()=> document.getElementById('bharatpe_utr').focus(), 200);
        });

        // Verify submit
        document.getElementById('bharatpe_verify_btn').addEventListener('click', function(){
            let utrId = document.getElementById('bharatpe_utr').value.trim();
            if(!utrId){ toastr.warning('Please enter UTR / Transaction ID'); return; }

            fetch('/addfunds/verify/bharatpe', {
                method: 'POST',
                headers: {
                    'Content-Type':'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ utr_id: utrId, icid: '{$icid}' })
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
        'message' => 'BharatPe QR modal loaded.'
    ];
}



    /**
     * Verify BharatPe Payment
     */
    public function verifyPayment($utrId): bool
    {
        try {
            // Log::info('BharatPe verifyPayment called', ['utr_id' => $utrId]);

            $url = "https://api.greathost.in/bharatpe/api.php?token={$this->config['token']}&txn_id={$utrId}";
            $response = Http::withOptions([
                'verify' => false // disable SSL verify
            ])->get($url);

            $result = $response->json();
            // Log::info('BharatPe verifyPayment response', $result);

            return isset($result['status']) && strtolower($result['status']) === 'success';

        } catch (\Exception $e) {
            // Log::error('BharatPe Verification Error: '.$e->getMessage());
            return false;
        }
    }

    /**
     * Handle Manual Verification
     */
    public function handleManualVerification(Request $request): array
    {
        $utrId = $request->input('utr_id'); 
        $icid  = $request->input('icid');  

        if(!$utrId || !$icid){
            return ['success'=>false,'message'=>'Missing UTR ID or ICID'];
        }

        if(!$this->verifyPayment($utrId)){
            return ['success'=>false,'message'=>'Invalid or Unverified UTR ID.'];
        }

        return $this->handleCallback(new Request([
            'utr_id' => $utrId,
            'icid'   => $icid
        ]));
    }

    /**
     * Handle Callback
     */
    public function handleCallback(Request $request): array
{
    try {
        // Log::info('BharatPe Callback', $request->all());

        $utrId        = $request->input('utr_id'); 
        $transactionId= $request->input('icid');   

        if (!$utrId || !$transactionId) {
            return ['success' => false, 'message' => 'Missing utr_id or icid'];
        }

        // prevent duplicates
        $existingOrder = Payment::where('memo', $utrId)
            ->where('website_id', WEBSITE_ID)
            ->where('payment_status', 3)
            ->first();

        if ($existingOrder) {
            return [
                'success' => true,
                'message' => 'Payment for this UTR ID has already been processed.',
                'status'  => 'already_processed'
            ];
        }

        // verify with BharatPe API
        $url = "https://api.greathost.in/bharatpe/api.php?token={$this->config['token']}&txn_id={$utrId}";
        $response = Http::withOptions(['verify' => false])->get($url);
        $bharatResponse = $response->json();

        // Log::info('BharatPe verifyPayment response', $bharatResponse);

        if (!isset($bharatResponse['status']) || strtolower($bharatResponse['status']) !== 'success') {
            return ['success' => false, 'message' => 'Payment not successful.'];
        }

        // ✅ Get actual amount from BharatPe API response
        $paidAmount = isset($bharatResponse['amount']) ? floatval($bharatResponse['amount']) : 0;

        if ($paidAmount <= 0) {
            return ['success' => false, 'message' => 'Invalid amount in BharatPe response.'];
        }

        // Checkout currency is always INR for BharatPe
        $checkoutCurrency = 'INR';

        // Get site default currency
        $siteCurrency = DB::table('settings')->value('site_currency');

        // Convert if currencies differ
        if ($siteCurrency !== $checkoutCurrency) {
            $rates = DB::connection('primary')->table('currency')
                ->pluck('currency_value', 'currency_get')
                ->toArray();

            $finalAmount = convertCurrency($paidAmount, $checkoutCurrency, $siteCurrency, $rates);
        } else {
            $finalAmount = $paidAmount;
        }

        // Fetch payment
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
                "payment_mode" => "Auto",
                "payment_create_date" => date("Y-m-d H:i:s"),
                "payment_ip" => GetIP(),
                "payment_extra" => $transactionId,
                "memo" => $utrId,
                "website_id" => WEBSITE_ID
            ]);
        }

        // update client & wallet
        $clientData = DB::table('clients')
            ->where('website_id', WEBSITE_ID)
            ->where('client_id', $payment->client_id)
            ->first();

        $extras = (array) $this->config;

        // Apply bonus
        $payment_bonus = PaymentBonuses::where('bonus_method', $this->methodId)
            ->where('website_id', WEBSITE_ID)
            ->orderBy('bonus_from', 'DESC')
            ->first();

        if (!empty($payment_bonus)) {
            $finalAmount += ($finalAmount * $payment_bonus->bonus_amount) / 100;
        }

        // Apply fee
        if (!empty($extras['fee']) && $extras['fee'] > 0) {
            $finalAmount -= ($finalAmount * $extras['fee']) / 100;
        }

        Payment::where("payment_id",$payment->payment_id)
            ->where("website_id",WEBSITE_ID)
            ->update([
                "payment_amount"=>$finalAmount,
                "payment_status"=>3,
                "payment_delivery"=>2,
                "memo"=>$utrId,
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
            'utr_id' => $utrId,
            'amount_added' => $finalAmount,
            'currency' => $siteCurrency
        ];

    } catch (\Exception $e) {
        // Log::error("BharatPe Callback Error: ".$e->getMessage());
        return ['success'=>false,'message'=>'Payment verification failed: '.$e->getMessage()];
    }
}


    public function handleWebhook(Request $request): array
    {
        return $this->handleCallback($request);
    }
}
