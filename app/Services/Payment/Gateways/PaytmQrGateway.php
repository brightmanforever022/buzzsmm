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
use App\Http\Helpers;

class PaytmQrGateway implements PaymentGatewayInterface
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
    }

    /**
     * Initiate Payment: show JS modal for user to enter Paytm Order ID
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
        modal.id = 'paytmModal';
        modal.style = "position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);display:flex;align-items:center;justify-content:center;z-index:9999;overflow:auto;padding:20px;";
        modal.innerHTML = `
            <div style="background:#fff;padding:18px;border-radius:10px;width:360px;max-width:95%;position:relative;box-shadow:0 4px 12px rgba(0,0,0,0.15);">
                <!-- Close -->
                <span id="paytmClose" style="position:absolute;top:8px;right:12px;font-size:18px;cursor:pointer;">✖</span>

                <!-- Header -->
                <h2 style="text-align:center;margin-bottom:10px;font-size:22px;color:#333;font-weight:bold;">PayTM QR Payment</h2>
                <hr>

                <!-- Step Indicator -->
                <div style="display:flex;justify-content:space-between;margin-bottom:15px;font-size:13px;">
                    <div id="step1tab" style="flex:1;text-align:center;font-weight:bold;color:#00baf2;border-bottom:2px solid #00baf2;padding:5px;">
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
                            <img src="{$qrUrl}" alt="PayTM QR" style="max-width:150px;border:1px solid #eee;padding:4px;border-radius:6px;"/>
                        </div>

                        <!-- Instructions -->
                        <div style="font-size:12px;color:#555;margin-bottom:12px;">
                            <ol style="padding-left:16px;margin:0;">
                                <li>Scan the QR code in your PhanePe App only.</li>
                                <li>Send <b>{$amount} INR</b> to complete the payment.</li>
                                <li>Click <b>Complete Payment</b> after sending.</li>
                            </ol>
                        </div>
                        <hr>
                        <button type="button" id="goToStep2" style="width:100%;padding:10px;background:#00baf2;color:#fff;border:none;border-radius:5px;font-weight:600;font-size:14px;cursor:pointer;">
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
                    <label for="paytm_order_id" style="font-weight:bold;color:#444;font-size:13px;display:block;margin-bottom:6px;">
                        Enter your Transaction ID
                    </label>
                    <input type="text" id="paytm_order_id" placeholder="Transaction ID" 
                           style="width:100%;padding:8px;border:2px solid #ccc;border-radius:5px;font-size:13px;margin-bottom:15px;">

                    <div style="text-align:center;margin-bottom:12px;">
                        <img src="/public/images/paytmqr-example.png" alt="Example Order ID" 
                             style="max-width:180px;border:1px solid #eee;padding:4px;border-radius:5px;"/>
                        <p style="font-size:12px;color:#555;margin-top:7px;">
                            1. Copy the Transaction ID from your PhonePe payment details.
                        </p>
                        <p style="font-size:12px;color:#555;margin-top:7px;">
                            2. Paste it above and click "Verify Payment".
                        </p>
                    </div>
                    <hr>
                    <button type="button" id="paytm_verify_btn" 
                            style="width:100%;padding:10px;background:#00baf2;color:#fff;border:none;border-radius:5px;font-weight:600;font-size:14px;cursor:pointer;">
                        Verify Payment
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);

        // Close
        document.getElementById('paytmClose').addEventListener('click', function(){
            document.getElementById('paytmModal').remove();
            window.location.reload();
        });

        // Switch to Step 2
        document.getElementById('goToStep2').addEventListener('click', function(){
            document.getElementById('step1').style.display = 'none';
            document.getElementById('step2').style.display = 'block';
            document.getElementById('step1tab').style.color = '#aaa';
            document.getElementById('step1tab').style.borderBottom = '2px solid #eee';
            document.getElementById('step2tab').style.color = '#00baf2';
            document.getElementById('step2tab').style.borderBottom = '2px solid #00baf2';
            setTimeout(()=> document.getElementById('paytm_order_id').focus(), 200);
        });

        // Verify submit
        document.getElementById('paytm_verify_btn').addEventListener('click', function(){
            let orderId = document.getElementById('paytm_order_id').value.trim();
            if(!orderId){ toastr.warning('Please enter Transaction ID'); return; }

            fetch('/addfunds/verify/paytmqr', {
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
        'message' => 'Paytm QR modal loaded.'
    ];
}



    /**
     * Verify Payment: use **user-entered Order ID** only
     */
    public function verifyPayment($orderId): bool
    {
        try {
            // Log::info('Paytm verifyPayment called', ['order_id'=>$orderId]);

            $payload = ["MID"=>$this->config['merchant_mid'], "ORDERID"=>$orderId];

            $response = Http::asForm()->post(
                "https://securegw.paytm.in/merchant-status/getTxnStatus",
                ['JsonData'=>json_encode($payload)]
            );

            $result = $response->json();
            // Log::info('Paytm verifyPayment response', $result);

            return isset($result['STATUS']) && $result['STATUS'] === "TXN_SUCCESS";

        } catch (\Exception $e) {
            // Log::error('Paytm Verification Error: '.$e->getMessage());
            return false;
        }
    }

    /**
     * Handle Manual Verification request from JS
     */
    public function handleManualVerification(Request $request): array
    {
        $orderId = $request->input('order_id'); // user-entered Order ID
        $icid    = $request->input('icid');    // internal wallet ID

        if(!$orderId || !$icid){
            return ['success'=>false,'message'=>'Missing Transaction ID or ICID'];
        }

        if(!$this->verifyPayment($orderId)){
            return ['success'=>false,'message'=>'Invelid Transaction ID.'];
        }

        // Call callback directly to update wallet
        return $this->handleCallback(new Request([
            'order_id' => $orderId,
            'icid'     => $icid
        ]));
    }

    /**
     * Handle Callback: update wallet using ICID
     */
   public function handleCallback(Request $request): array
{
    try {
        // Log::info('Paytm Callback', $request->all());

        $orderId       = $request->input('order_id'); // user-entered Paytm Order ID
        $transactionId = $request->input('icid');    // internal wallet ID

        if (!$orderId || !$transactionId) {
            return ['success' => false, 'message' => 'Missing order_id or icid'];
        }

        // Prevent duplicate internal wallet ID
        $existing = Payment::where('payment_extra', $transactionId)
            ->where('website_id', WEBSITE_ID)
            ->where('payment_status', 3)
            ->first();

        if ($existing) {
            return ['success' => true, 'message' => 'Already processed', 'status' => 'captured'];
        }

        // Prevent duplicate user-entered Order ID
        $existingOrder = Payment::where('memo', $orderId)
            ->where('website_id', WEBSITE_ID)
            ->where('payment_status', 3)
            ->first();

        if ($existingOrder) {
            return [
                'success' => true,
                'message' => 'Payment for this Transaction ID has already been processed.',
                'status' => 'already_processed'
            ];
        }

        // Fetch Paytm transaction details
        $paymentMethod = PaymentMethodDetail::where('website_id', WEBSITE_ID)
            ->where('method_id', $this->methodId)
            ->firstOrFail();

        $payload = ["MID" => $paymentMethod->method_extras['merchant_mid'], "ORDERID" => $orderId];
        $response = Http::asForm()->post(
            "https://securegw.paytm.in/merchant-status/getTxnStatus",
            ['JsonData' => json_encode($payload)]
        );

        $paytmResponse = $response->json();
        // Log::info('Paytm verifyPayment response', $paytmResponse);

        if (!isset($paytmResponse['STATUS']) || $paytmResponse['STATUS'] !== 'TXN_SUCCESS') {
            return ['success' => false, 'message' => 'Payment not successful.'];
        }

        // Raw amount in INR
        $paidAmount = floatval($paytmResponse['TXNAMOUNT']);

        // Get site default currency
        $siteCurrency = DB::table('settings')->value('site_currency'); 

        // Checkout currency is always INR for Paytm
        $checkoutCurrency = 'INR';

        // Convert if currencies differ
        if ($siteCurrency !== $checkoutCurrency) {
            $rates = DB::connection('primary')->table('currency')
                ->pluck('currency_value', 'currency_get')
                ->toArray();

            $finalAmount = convertCurrency($paidAmount, $checkoutCurrency, $siteCurrency, $rates);
        } else {
            $finalAmount = $paidAmount;
        }

        // Fetch or create payment record
        $payment = Payment::where('payment_extra', $transactionId)
            ->where('website_id', WEBSITE_ID)
            ->first();

        $user = Auth::guard('web')->user();

        if (!$payment) {
            $now_payment_id = Payment::where("website_id", WEBSITE_ID)->max('payment_id') + 1;
            $payment = Payment::create([
                "payment_id"         => $now_payment_id,
                "client_id"          => $user->client_id,
                "payment_amount"     => $finalAmount,
                "payment_method"     => $this->methodId,
                "payment_mode"       => "Auto",
                "payment_create_date"=> date("Y-m-d H:i:s"),
                "payment_ip"         => GetIP(),
                "payment_extra"      => $transactionId,
                "memo"               => $orderId,
                "website_id"         => WEBSITE_ID
            ]);
        }

        $clientData = DB::table('clients')
            ->where('website_id', WEBSITE_ID)
            ->where('client_id', $payment->client_id)
            ->first();

        $extras = (array) $paymentMethod->method_extras;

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

        // Update payment record
        $paymentUpdated = Payment::where("payment_id", $payment->payment_id)
            ->where("website_id", WEBSITE_ID)
            ->update([
                "payment_amount"   => $finalAmount,
                "payment_status"   => 3,
                "payment_delivery" => 2,
                "memo"             => $orderId,
                "client_balance"   => $clientData->balance
            ]);

        // Update user balance
        $userUpdated = User::where("client_id", $payment->client_id)
            ->where("website_id", WEBSITE_ID)
            ->update([
                "balance" => $clientData->balance + $finalAmount
            ]);

        if ($paymentUpdated && $userUpdated) {
            DB::commit();
            return [
                'success'        => true,
                'message'        => 'Payment successful!',
                'status'         => 'captured',
                'transaction_id' => $transactionId,
                'amount_added'   => $finalAmount,
                'currency'       => $siteCurrency
            ];
        } else {
            DB::rollBack();
            return ['success' => false, 'message' => 'Wallet update failed.'];
        }

    } catch (\Exception $e) {
        DB::rollBack();
        // Log::error("Paytm Callback Error: ".$e->getMessage());
        return ['success' => false, 'message' => 'Payment verification failed: '.$e->getMessage()];
    }
}


    public function handleWebhook(Request $request): array
    {
        return $this->handleCallback($request);
    }
}
