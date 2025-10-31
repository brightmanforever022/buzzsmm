<?php

namespace App\Http;

use App\Models\{PaymentBonuses, Payment, User, Currency};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Swift_SmtpTransport;
use Swift_Mailer;
use Swift_Message;
use Sunaoka\LaravelSesTemplateDriver\Mail\SesTemplate;

class Helpers
{
    
    public static function CalculateSettings($method_id, $request, $currency_detail, $extras, $amount = null)
    {
        try {
            DB::beginTransaction();
            $user = Auth::guard('web')->user();

            // Get checkout currency (from gateway config)
            $checkoutCurrency = $extras['checkout_currency'] ?? $currency_detail->currency_get;

            // Get site default currency (from settings table)
            $siteCurrency = $currency_detail->currency_get; // Already passed from controller

            // Normalize amount if gateway uses paise/cents (Razorpay gives paise)
            if (isset($extras['name']) && strtolower($extras['name']) === 'razorpay') {
                $amount = $amount / 100;
            }
            // Convert if checkout currency ≠ site currency
            if ($checkoutCurrency !== $siteCurrency) {
                $rates = \App\Models\Currency::select(CURRENCY_TABLE . '.*')
                    ->get()
                    ->pluck('currency_value','currency_get')
                    ->toArray();

                $paymentAmountInSiteCurrency = convertCurrency($amount, $checkoutCurrency, $siteCurrency, $rates);
            } else {
                $paymentAmountInSiteCurrency = $amount;
            }

            // === Insert or fetch payment record ===
            $payment = Payment::where("payments.payment_extra", $request['ORDERID'])
                ->where("payments.website_id", WEBSITE_ID)
                ->first();

            if (!$payment && $amount != null) {
                $now_payment_id = Payment::where("website_id", WEBSITE_ID)->max("payment_id") + 1;

                $payment = Payment::create([
                    "payment_id" => $now_payment_id,
                    "client_id" => $user->client_id,
                    "payment_amount" => $paymentAmountInSiteCurrency,
                    "payment_method" => $method_id,
                    "payment_mode" => "Auto",
                    "payment_create_date" => date("Y-m-d H:i:s"),
                    "payment_ip" => GetIP(),
                    "payment_extra" => $request['ORDERID'],
                    "website_id" => WEBSITE_ID,
                ]);
            }

            // === Bonus & Fee Adjustments ===
            $clientData = DB::table('clients')
                ->where('website_id', WEBSITE_ID)
                ->where('client_id', $payment->client_id)
                ->first();

            $payment_bonus = PaymentBonuses::where('bonus_method', $method_id)
                ->where('website_id', WEBSITE_ID)
                ->orderBy('bonus_from', 'DESC')
                ->first();

            $finalAmount = $paymentAmountInSiteCurrency;

            if (!empty($payment_bonus)) {
                $finalAmount += ($paymentAmountInSiteCurrency * $payment_bonus->bonus_amount) / 100;
            }

            if (!empty($extras['fee']) && $extras['fee'] > 0) {
                $finalAmount -= ($paymentAmountInSiteCurrency * $extras['fee']) / 100;
            }

            // === Update Payment & User ===
            $paymentUpdated = Payment::where("payment_id", $payment->payment_id)
                ->where("website_id", WEBSITE_ID)
                ->update([
                    "payment_amount" => $finalAmount,
                    "client_balance" => $clientData->balance + $finalAmount,
                    "payment_status" => 3,
                    "payment_delivery" => 2
                ]);

            $userUpdated = User::where("client_id", $payment->client_id)
                ->where("website_id", WEBSITE_ID)
                ->update([
                    "balance" => $clientData->balance + $finalAmount
                ]);

            if ($paymentUpdated && $userUpdated) {
                DB::commit();
                return true;
            } else {
                DB::rollBack();
                return false;
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("CalculateSettings Error: ".$e->getMessage());
            return false;
        }
    }

    public static function CurrencySettings($table, $web_id)
    {
        $currency = DB::connection('primary')->table($table)->where('id', $web_id)->pluck('currency')->first();
        $settings = DB::connection('primary')->table('currency')->where('currency_get', $currency)->first();
        $data = ['currency' => $currency, 'settings' => $settings];
        if ($settings) {
            return $data;
        } else {
            return null;
        }
    }

    public static function generateChecksum($params, $merchantKey)
    {
        // Sort parameters by key (lexicographical order)
        ksort($params);

        // Concatenate the parameters into a string
        $paramString = '';
        foreach ($params as $key => $value) {
            if ($key != 'CHECKSUMHASH') {
                $paramString .= $key . '=' . $value . '&';
            }
        }

        // Append the merchant key at the end
        $paramString .= 'key=' . $merchantKey;

        // Generate checksum using SHA256
        return strtoupper(hash('sha256', $paramString));
    }

    // Verify the checksum of the Paytm response
    public static function verifyChecksum($params, $merchantKey, $checksumHash)
    {
        // Generate checksum again using the response parameters
        $generatedChecksum = self::generateChecksum($params, $merchantKey);

        // Compare the generated checksum with the received checksum
        return $generatedChecksum === $checksumHash;
    }

    public static function MailSending($fromEmail, $fromName, $template, $data, $to, $subject, $currentBranch)
    {
        // config(['mail.mailers.smtp.host' => 'email-smtp.us-west-1.amazonaws.com']);
        // config(['mail.mailers.smtp.port' => 587]);
        // config(['mail.mailers.smtp.username' => 'AKIA3EGVTY4SHEY6QZ6X']);
        // config(['mail.mailers.smtp.password' => 'BBwp1HWeNOY/5NVbKsLeXUZ1rEUxpPvir7f7Ji4CSBVT']);
        // config(['mail.mailers.smtp.encryption' => 'tls']);
        // config(['mail.from.address' => 'poojashingala1998@gmail.com']);
        // config(['mail.from.name' => 'my.aularental.com']);

        // Mail::send($template, $data, function ($message) use ($fromEmail, $fromName, $to, $subject, $currentBranch) {
        //     $message->from($fromEmail, $fromName);
        //     $message->to($to);
        //     $message->subject($subject);
        //     $message->cc($currentBranch);
        // });

        // $transport = (new Swift_SmtpTransport('email-smtp.us-west-1.amazonaws.com', 587, 'tls'))
        //     ->setUsername('AKIA3EGVTY4SB7DBOQ4P')
        //     ->setPassword('BK8ijmFfRovaywMM4ygGzp+Aw+A0HtXZaevol76w8GNF');

        // $mailer = new Swift_Mailer($transport);

        // // Create a message
        // $message = (new Swift_Message('Test Subject'))
        //     ->setFrom([$fromEmail => $fromName])
        //     ->setTo([$to])
        //     ->setBody('This is a test email.');

        // // Send the message
        // $result = $mailer->send($message);

        // return $result;

        $result = Mail::to('poojashingala1998@gmail.com')
            ->cc('cc@my.aularental.com.com')
            ->bcc('bcc@example.com')
            ->send(new SesTemplate($template, $data));
            
        echo $result->getMessageId(); 
    }
}
