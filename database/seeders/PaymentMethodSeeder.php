<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Delete unwanted methods 
        $unwanted = ['Helaket', 'Binance', 'TestMethod', 'DuplicateXYZ'];
    
        DB::connection('mysql')->table('payment_methods')
            ->whereIn('method_name', $unwanted)
            ->delete();
            
            
        
        $payment_methods = [
            [
                'currency_id' => 'USD',
                'method_name' => 'Cryptomus',
                'method_get' => 'Cryptomus',
                'method_logo' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRlyGeFUCppTzT2yBzqzPtH1FsaDqk-tIDdQA&s'
            ],
            [
                'currency_id' => 'USD',
                'method_name' => 'Binance Pay Gateway',
                'method_get' => 'binancepay',
                'method_logo' => 'https://images.seeklogo.com/logo-png/32/2/binance-exchange-logo-png_seeklogo-323353.png?v=1958564466840038312'
            ],
            [
                'currency_id' => 'INR',
                'method_name' => 'BharatPe',
                'method_get' => 'bharatpe',
                'method_logo' => 'https://bp-wp-website-prod.s3.ap-south-1.amazonaws.com/wp-content/uploads/2023/09/bharatpe-logo-new-transp.png'
            ],
            [
                'currency_id' => 'USD',
                'method_name' => 'Heleket',
                'method_get' => 'heleket',
                'method_logo' => 'https://bp-wp-website-prod.s3.ap-south-1.amazonaws.com/wp-content/uploads/2023/09/bharatpe-logo-new-transp.png'
            ],
            [
                'currency_id' => 'AZN',
                'method_name' => 'Epoint.az',
                'method_get' => 'epoint',
                'method_logo' => 'https://epoint.az/images/logo.svg'
            ],
        ];

        foreach($payment_methods as $method){
            $already = DB::connection('mysql')->table('payment_methods')->where('method_name', $method['method_name'])->first();
            if($already == null){
                DB::connection('mysql')->table('payment_methods')->insert([
                    'currency_id' => $method['currency_id'],
                    'method_name' => $method['method_name'],
                    'method_get' => $method['method_get'],
                    'method_logo' => $method['method_logo'],
                ]);
            }
        }
    }
}
