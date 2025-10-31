<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentMethodUpdateCurrencyId extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $methods = [
            "Paypal" => "AUD, CAD, CZK, DKK, EUR, HKD, HUF, ILS, JPY, MYR, MXN, NOK, NZD, PHP, PLN, GBP, RUB, SGD, SEK, CHF, TWD, THB, USD",
            "Coinpayments" => "BTC, LTC, ETH, XRP, BCH, DASH, DOGE, USDT, TRX, BNB, ADA, SOL, SHIB, DOT, AVAX, MATIC, LINK, XMR, ZEC, NEO, ETC",
            "PayTM" => "INR",
            "RazorPay" => "INR, USD, EUR, GBP, AED, SGD, AUD, CAD, HKD, JPY, CNY, THB, SAR, BDT, LKR, MYR, QAR, KWD, OMR, ZAR, RUB, MXN, PHP, VND, IDR, CHF, SEK, NOK, DKK, NZD, BRL, TRY,  ▶",
            "PayTM QR" => "INR",
            "Perfect Money" => "USD, EUR, BTC",
            "Qiwi" => "RUB, USD, EUR, KZT",
            "Tinkoff" => "RUB, USD, EUR",
            "InstaMojo" => "INR, USD",
            "EasyPaisa" => "PKR",
            "Ali Pay" => "CNY, HKD, USD, EUR, GBP, AUD, JPY, KRW, SGD, MYR",
            "Authorize Net" => "USD, CAD, EUR, GBP, AUD, JPY, CNY, MXN, SEK, DKK, NOK, NZD, CHF, PLN, SGD, ZAR, HKD, INR, ILS, BGN, RON, HUF, TRY, THB, KRW, ARS, COP, PHP, IDR, KES, BRL, CLP,  ▶",
            "Airtm" => "USD, EUR, ARS, BRL, COP, MXN, PEN, PAB, VEF, ZAR, KES, NGN, CLP, IDR, JPY, GBP, INR, BOB, QAR, RON, HUF, MAD, TND, MYR, PKR, CAD, KZT, AED, GHS, UGX, UYU, BGN,  ▶",
            "Billplz" => "MYR",
            "CashEnvoy" => "USD, EUR, GBP, ZAR, MYR, INR",
            "Cashfree" => "INR, USD, AED, GBP",
            "CashMall" => "INR, USD",
            "CCAvenue" => "INR, USD, GBP, EUR, AED, BHD, SAR, MYR, SGD, THB, LKR, PHP, KWD, CAD, JPY, NZD, IDR, CNY, VND, ZAR, BDT",
            "Cloud Payments" => "USD, EUR, RUB, KZT, BYN, UAH, CNY, GBP, JPY, AED, KWD, SAR, BHD, QAR, OMR, NZD, PLN, INR, TRY, ZAR, COP, BRL",
            "Coinbase Commerce" => "USD, EUR, GBP, AUD, CAD, CHF, JPY, NZD, BRL, INR, ZAR, TRY, CNY",
            "Coingate" => "USD, EUR, GBP, AUD, CAD, CHF, JPY, NZD, BRL, INR, ZAR, CNY, RUB, SEK, NOK, DKK, PLN, MXN, ARS, BGN, CZK, HUF, RON, MYR, IDR, VND, PHP, KRW, TRY, SGD, XOF",
            "CryptoChill" => "USD, EUR, GBP, AUD, CAD, CHF, JPY, NZD, INR, ZAR, CNY, RUB, SEK, NOK, DKK, PLN, MXN, ARS, BGN, CZK, HUF, RON, MYR, IDR, VND, PHP, KRW, TRY, SGD, XOF",
            "Esewa" => "NPR, USD, INR",
            "Flutterwave" => "USD, EUR, GBP, NGN, KES, ZAR, UGX, RWF, GHS, BIF, TZS, ZMW, CDF, RWF, BDT, KWD, AED, XOF",
            "Free-Kassa" => "USD, EUR, RUB, UAH, KZT, BYN, TJS, KGS, KHR, VND, ARS, CNY, THB, TRY, IDR, PHP, MYR, BRL, INR, PKR, KWD",
            "G-Pay" => "USD, INR, EUR, GBP, AUD, CAD, JPY, SGD, NZD, HKD, MXN, BRL, CNY, KRW, AED, SEK, NOK, ZAR, SAR, IDR, PHP, THB, MYR, CLP, DKK",
            "Gcash" => "PHP ",
            "Interkassa" => "USD, EUR, RUB, UAH, KZT, BYN, CNY, TRY, UZS, KGS, AZN, MDL, GEL, TJS, THB, MYR, IDR, PHP, PKR, ARS, COP, BRL, CLP, INR",
            "iPaymu" => "IDR,",
            "Kashier" => "USD, IDR, MYR, PHP",
            "Khalti" => "NPR",
            "Mercado Pago" => "ARS, BRL, CLP, COP, MXN, PEN",
            "Mollie" => "AUD, BGN, CAD, CHF, CZK, DKK, EUR, GBP, HUF, NOK, NZD, PLN, SEK, USD",
            "Mycelium Gear" => "USD, EUR, GBP, CNY, JPY, INR, CAD, AUD, BTC",
            "NganLuong" => "VND, USD, THB, MYR, IDR",
            "Noon payments" => "AED, SAR, EGP, KWD, BHD, OMR, QAR, JOD, LYD",
            "Omies" => "USD, EUR, AED, SAR, KWD, BHD, QAR, JOD, EGP, LBP, OMR",
            "Oplata" => "USD, EUR, RUB, UAH, KZT, BYN, AMD, GEL, KGS, AZN, MDL",
            "Paddle" => "USD, EUR, GBP, AUD, CAD, NZD, JPY, SEK, NOK, DKK, CHF, MXN, INR, ZAR, HKD, SGD, AED",
            "Pay2Pay" => "USD, EUR, GBP, AUD, CAD, INR, JPY, NZD, ZAR, AED, SEK, NOK, DKK, MXN, SGD",
            "Payeer" => "USD, EUR, RUB, CNY, BTC, ETH, BCH, LTC, XRP, TRX, DOGE, UAH, KZT, TRY, BRL, PLN, GBP, ARS, MXN, INR",
            "Payfast" => "ZAR, USD, EUR, GBP, AUD, CAD, NZD",
            "PayGuru" => "USD, INR, EUR, GBP, AED, MYR, BDT",
            "PayKun" => "INR, USD, AED, BDT, MYR, EUR",
            "PayOP" => "USD, EUR, INR, GBP, JPY, RUB, CNY, AED, BDT, MYR, IDR, PHP, THB, VND, ZAR",
            "Payssion" => "USD, EUR, GBP, INR, JPY, CNY, RUB, IDR, MYR, PHP, THB, VND, ZAR, BRL, ARS, COP, MXN, KPW, KZT, PKR, TWD, HKD, SGD",
            "Paystack" => "NGN, USD, EUR, GBP, ZAR, GHS",
            "PayTabs" => "USD, EUR, AED, SAR, EGP, KWD, BHD, OMR, QAR, LBP, JOD, INR, PKR, LKR, BDT, MAD, GHS, TND, YER, AFN",
            "Paytr" => "TRY, USD, EUR, GBP, AED, SAR, RUB, CNY, JPY, KWD, BHD, QAR, LBP, MYR, PKR, INR, MAD, NGN, GHS",
            "PayuMoney" => "INR, USD, AED, BHD, CNY, EUR, GBP, KWD, MYR, PKR, QAR, SAR, SGD, THB, ZAR",
            "PayWant" => "USD, EUR, GBP, INR, MYR, PHP, SGD, THB",
            "Payzela" => "USD, EUR, GBP, INR, MYR, PHP, SGD, AED",
            "Phone Pe" => "INR",
            "PicPay" => "BRL",
            "PrimePay" => "USD, EUR, GBP, AUD, CAD, BRL",
            "Przelewy24" => "PLN, EUR, USD, GBP, CZK, HUF, SEK, DKK, NOK, BGN, HRK, RON, JPY",
            "Payza" => "USD, EUR, GBP, CAD, AUD, INR, MXN, BRL, PHP, ZAR, ARS, BGN, HUF, ILS, MYR, RON, SAR, THB, TRY, VND, CNY",
            "Pix by Paghiper" => "BRL ",
            "payoneer" => "USD, EUR, GBP, JPY, CNY, AUD, CAD, INR, AED, MXN, ZAR, HKD, SGD, BRL, SEK, CHF, NZD, PLN, HUF, MYR, TRY, SAR, BGN, DKK, NOK, RON, COP, TWD, THB, QAR, KWD, MAD",
            "2 Checkout" => "USD, EUR, GBP, AUD, CAD, JPY, INR, MXN, ZAR, BRL, CNY, SEK, CHF, RUB, TRY, ARS, NOK, PLN, NZD, SAR, QAR, TWD, DKK, HUF, KWD",
            "Paytr Havale" => "TRY ",
            "Stripe" => "USD, EUR, GBP, AUD, JPY, CAD, CHF, SEK, NZD, MXN, SGD, HKD, NOK, DKK, INR, BRL, CZK, PLN, ILS, HUF, SEK, TRY, TWD, KRW,",
            "Shopier" => "USD, EUR, GBP, TRY",
            "Senangpay" => "MYR, IDR, SGD, PHP",
            "ShopiNext" => "INR, USD, EUR",
            "Shoplemo" => "USD, EUR, INR",
            "Skrill" => "USD, EUR, GBP, AUD, CAD, CHF, JPY, INR, ZAR",
            "Square Pay" => "USD, CAD, GBP, EUR, AUD, JPY, NZD",
            "SSL Commerz" => "BDT",
            "TAP Pay" => "USD, AED, SAR, KWD, BHD, OMR, QAR, EGP, LBP, JOD",
            "Toyyib Pay" => "MYR, USD, SGD, IDR, THB, PHP, VND, INR, CNY, JPY",
            "Tri Pay" => "IDR, MYR, THB, PHP, VND, USD",
            "Unitpay" => "USD, EUR, RUB, KZT, UAH, BYN, KGS, AZN, AMD, CNY, JPY, TRY, GEL, INR, BGN, RON, BRL, PLN, HUF, MXN, THB, CZK, HRK, SEK, NOK, DKK, ARS, COP, PYG, LKR, BDT, ZAR",
            "Jazz Cash" => "PKR, USD, AED, EUR, GBP, SAR, KWD, BHD, OMR, QAR, JOD, LKR, INR, MYR, CNY",
            "Bucksmil" => "USD, EUR, GBP, INR, MYR, AED, SAR, JOD, KWD, BHD, OMR, QAR, LKR",
            "Bookey" => "USD, EUR, GBP, INR, MYR, AED, SAR, JOD, KWD, BHD, OMR, QAR, LKR",
            "AdvCash" => "USD, EUR, RUB, GBP, UAH, ARS, BRL, CNY, INR, KZT, TJS, TRY, VND, ZAR, IDR, NGN",
            "Adyen" => "USD, EUR, GBP, AUD, CAD, CHF, CNY, INR, JPY, SEK, NOK, DKK, MXN, SGD, HKD, PLN, RUB, ZAR",
            "Cardlink" => "EUR, USD, GBP, AUD, CAD, JPY, SEK, DKK, NOK, CHF, PLN",
            "DotPay" => "PLN, EUR, USD, GBP, CHF, HUF, CZK, BGN, RON, HRK, SEK",
            "FedaPay" => "USD, EUR, GBP, AED, CAD",
            "DOKU" => "IDR, USD, MYR, SGD, THB, PHP",
            "ecPay" => "HKD, CNY, USD, JPY, EUR, GBP, AUD, TWD, MYR, THB, PHP, VND, IDR, SGD, KRW, INR",
            "Fondy" => "USD, EUR, GBP, AUD, CAD, CHF, CZK, DKK, HUF, NOK, PLN, SEK, RUB, UAH, JPY, MYR, THB, VND, INR, ARS, BRL, MXN, ZAR, LKR, KZT, BGN, RON, HRK, TMT, AMD, GEL, BYN",
            "GB Prime" => "THB, USD, EUR, MYR, IDR, PHP, VND, CNY, JPY, SGD, AUD, GBP, CAD, HKD, INR",
            "HyperPay" => "SAR, AED, USD, EUR, EGP, KWD, QAR, BHD, OMR, JOD, LBP, IQD, LYD, YER, KGS, PKR, LKR, KZT, BDT, INR, PHP, MYR, THB, VND, CNY, JPY, SGD, RUB, GBP, CAD",
            "GEidea" => "SAR, AED, USD, EUR, EGP, KWD, QAR, BHD, OMR, JOD, LBP, IQD, LYD, YER, KGS, PKR, LKR, KZT, BDT, INR, PHP, MYR, THB, VND, CNY, JPY, SGD, RUB, GBP, CAD",
            "MyPay" => "MYR, USD, EUR, GBP, SGD, JPY, CNY, IDR, THB, VND, PHP, BND",
            "PayDo" => "USD, EUR, GBP, AED, SAR, BHD, QAR, KWD, OMR, JOD, LBP, EGP, LKR, PKR, INR, MYR, CNY, RUB, TRY",
            "PayHesap" => "TRY, USD, EUR, GBP, AED, SAR, KWD, JOD, QAR, LBP, EGP, PKR, MYR",
            "PayMob" => "EGP, USD, AED, SAR, KWD, QAR, JOD, LBP, BHD, OMR, EEK, RUB, EUR",
            "Payniss" => "USD, EUR, GBP, AED, SAR, KWD, QAR, BHD, OMR, LBP, EGP, PKR, INR",
            "Payrexx" => "USD, EUR, GBP, CHF, CAD, AUD, SEK, NOK, DKK, PLN, CZK, HUF, JPY, MXN, RUB, INR, BRL, ZAR, TRY, KWD, QAR, BHD, AED, SAR, LBP, EGP",
            "FonePay" => "NPR",
            "HyperPay (mada)" => "SAR ",
            "Web Money" => null,
            "WePay" => "USD, CAD, GBP, EUR, AUD, BRL",
            "Zarinpal" => "IRR, USD, EUR, GBP",
            "URWAY" => "AED, USD, EUR, SAR, KWD, OMR, QAR, BHD, JOD, LBP",
            "AnyPay" => "USD, EUR, AED, SAR, QAR, BHD, KWD, OMR, JOD, GBP, LBP",
            "Cardcom" => "USD, EUR, AED, SAR, QAR, BHD, KWD, OMR, JOD, GBP",
            "Cardinity" => "EUR, USD, GBP, CAD, AUD, PLN, CZK, HUF, BGN, RON, SEK, NOK, DKK, CHF",
            "Cryptomus" => "USD",
            "Binance" => "USD",
            "Webmoney" => "USD,EUR,GBP,RUB,CHF,JPY,AUD,CAD,HKD,MYR,MXN,SGD,SEK,NOK,PLN,PHP,TWD,THB,ILS,DKK,CZK,HUF,NZD",
            "Enot" => "USD,EUR,GBP,JPY,AUD,CAD,INR",
            "Omise.co" => "THB,USD,EUR,JPY,SGD,MYR,IDR,GBP",
        ];
        
        foreach ($methods as $method => $currencies) {
             DB::connection('mysql')->table('payment_methods')
                ->where('method_name', $method)
                ->update(['currency_id' => $currencies]);
        }
        
        echo "Payment method currencies updated.\n";
    }
}
