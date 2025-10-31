<?php



namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\HomeController;
use App\Models\ClientCategory;
use App\Models\ClientPrice;
use App\Models\ClientReport;
use App\Models\Clients;
use App\Models\ClientService;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Services;
use App\Models\Setting;
use App\Models\ServiceApi;
use App\Models\User;
use App\Models\Refill;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ApiController extends Controller
{

    public function index(Request $request)
    {
        $request->validate([
            'action' => 'required|string',
            'key' => 'required|string',
        ]);

        $action = $request->input('action');

        $key = $request->input('key');

        $client = Clients::where('apikey', $key)->where('website_id', WEBSITE_ID)->first();

        if ($client == null) {

            return response()->json([

                "error" => "API key is incorrect",

            ], 422);
        }

        if ($client->client_type == 1) {

            return response()->json(['error' => 'Your account is inactive'], 403);
        }

        $extras = '';

        $subscriptions_status = 'active';

        switch ($action) {

            case 'balance':

                return $this->getBalance($client);

                break;

            case 'status':

                $request->validate([
                    'order' => 'required_without:orders',
                    'orders' => 'required_without:order',
                ]);

                if(isset($request->orders) && $request->orders != null){
                    $orderId = $request->input('orders');
                    return $this->getMultipleOrderStatus($orderId, $client);
                }elseif(isset($request->order) && $request->order != null){
                    $orderId = $request->input('order');
                    return $this->getOrderStatus($orderId, $client);
                }
                break;
            
            case 'multistatus':

                $request->validate([
                    'orders' => 'required'
                ]);

                $orderId = $request->input('orders');

                return $this->getMultipleOrderStatus($orderId, $client);

                break;

            case 'services':
                return $this->getServices($client);
                break;
            case 'add':

                $request->validate([

                    'service' => 'required',
                    'link' => 'required|url',
                    'quantity' => 'required|numeric|min:1',
                    'runs' => 'nullable|numeric|min:1',
                    'interval' => 'nullable|numeric|min:1',

                ], [

                    'service.required' => 'Service ID is required',
                    'link.required' => 'Link is required',
                    'link.url' => 'Link must be a valid URL',
                    'quantity.required' => 'Quantity is required',
                    'quantity.numeric' => 'Quantity must be a number',
                    'quantity.min' => 'Quantity must be at least :min',
                    'runs.numeric' => 'Runs must be a number',
                    'runs.min' => 'Runs must be at least :min',
                    'interval.numeric' => 'Interval must be a number',
                    'interval.min' => 'Interval must be at least :min',

                ]);

                $serviceId = $request->input('service');

                $link = $request->input('link');

                $quantity = $request->input('quantity');

                $runs = $request->input('runs');

                $interval = $request->input('interval');

                // Additional request parameters

                $username = $request->input('username');

                $otoMin = $request->input('min');

                $otoMax = $request->input('max');

                $posts = $request->input('posts');

                $comments = $request->input('comments');

                $delay = $request->input('delay');

                $expiry = date("Y.m.d", strtotime($request->input("expiry")));

                $subscriptions = 0;

                DB::beginTransaction();
                // $clientBalance = isset($client->balance) && $client->balance ? $client->balance : 0;
                
                $client = Clients::where('client_id', $client->client_id)
                    ->where('website_id', WEBSITE_ID)
                    ->lockForUpdate()
                    ->first();
                
                $clientBalance = $client->balance ?? 0;

                // $nowOrderId = 1;

                // DB::beginTransaction();

                // $nowOrderId = Order::where('website_id', WEBSITE_ID)
                //     ->orderByDesc('order_id')
                //     ->value('order_id') + 1;

                // Fetch service details

                $serviceDetail = Services::select(
                        'services.*',
                        'categories.category_type',
                        'categories.category_secret',
                        // 'service_api.id as api_service'
                    )
                    ->join('categories', 'categories.category_id', '=', 'services.category_id')
                    ->leftJoin('service_api', 'service_api.id', '=', 'services.service_api')
                    ->where('services.service_id', $serviceId)
                    ->where('services.website_id', WEBSITE_ID)
                    ->first();

                if (!$serviceDetail) {
                    return response()->json(['error' => 'Service ID is invalid'], 422);
                }

                $api_detail = [];

                if ($serviceDetail->service_api != 0) {
                    $api_detail = ServiceApi::where("id", $serviceDetail->service_api)->where("website_id", WEBSITE_ID)->first();
                }

                // Validate client's access to the service

                $clientService = ClientService::where('service_id', $serviceId)
                    ->where('client_id', $client->client_id)
                    ->where('website_id', WEBSITE_ID)
                    ->exists();

                $clientCategory = ClientCategory::where('category_id', $serviceDetail->category_id)
                    ->where('client_id', $client->client_id)
                    ->where('website_id', WEBSITE_ID)
                    ->exists();

                if ($serviceDetail->want_username == 2) {
                    $private_type = "username";
                    $countRow = Order::where('order_url', $link)
                        ->whereIn('order_status', ['pending', 'inprogress', 'processing'])
                        ->where('dripfeed', 1)
                        ->where('subscriptions_type', 1)
                        ->where('website_id', WEBSITE_ID)
                        ->count();
                } else {
                    $private_type = "url";
                    $sanitizedLink = preg_replace('#^https?://#', '', $link);
                    $countRow = Order::where('order_url', 'like', '%' . $sanitizedLink . '%')
                        ->whereIn('order_status', ['pending', 'inprogress', 'processing'])
                        ->where('dripfeed', 1)
                        ->where('subscriptions_type', 1)
                        ->where('website_id', WEBSITE_ID)
                        ->count();
                }

                if (($serviceDetail->service_secret == 2 || $clientService)
                    && ($serviceDetail->category_type == 2)
                    && ($serviceDetail->service_type == 2)
                    && ($serviceDetail->category_secret == 2 || $clientCategory)
                ) {
                    $price = ($this->clientPrice($serviceDetail->service_id, $client->client_id) / 1000) * $quantity;

                    if ($runs && $interval) {

                        $dripfeed = 2;

                        $totalcharges = $price * $runs;

                        $totalquantity = $quantity * $runs;

                        $price = $price * $runs;
                    } else {

                        $dripfeed = 1;

                        $totalcharges = "";

                        $totalquantity = "";
                    }
                    // Handle validations

                    $validationErrors = ['error' => 'You must fill in the required fields'];

                    $quantityMinError = ['error' => 'You did not meet the minimum number'];

                    $quantityMaxError = ['error' => 'Maximum number exceeded'];

                    $profileHiddenError = ['error' => 'The profile entered is hidden'];

                    $balanceError = ['error' => 'Your balance is insufficient'];

                    if ((($runs && empty($interval)) || ($interval && empty($runs)))

                        || ($serviceDetail->service_package == 1 && (empty($link) || empty($quantity)))

                        || ($serviceDetail->service_package == 2 && empty($link))

                        || ($serviceDetail->service_package == 3 && (empty($link) || empty($comments)))

                        || ($serviceDetail->service_package == 4 && (empty($link) || empty($comments)))

                        || (in_array($serviceDetail->service_package, [14, 15]) && empty($link))
                    ) {
                        return response()->json($validationErrors, 422);
                    } elseif (

                        !in_array($serviceDetail->service_package, [11, 12, 13])

                        && (($dripfeed == 2 && $totalquantity < $serviceDetail->service_min)

                            || ($dripfeed == 1 && $quantity < $serviceDetail->service_min)

                        )

                    ) {

                        return response()->json($quantityMinError, 422);
                    } elseif (

                        !in_array($serviceDetail->service_package, [11, 12, 13])

                        && (($dripfeed == 2 && $totalquantity > $serviceDetail->service_max)

                            || ($dripfeed == 1 && $quantity > $serviceDetail->service_max)

                        )

                    ) {
                        return response()->json($quantityMaxError, 422);
                    } elseif (in_array($serviceDetail->service_package, [11, 12, 13]) && empty($username)) {

                        return response()->json($validationErrors, 422);
                    } elseif (in_array($serviceDetail->service_package, [11, 12, 13]) && empty($otoMin)) {

                        return response()->json($validationErrors, 422);
                    } elseif (in_array($serviceDetail->service_package, [11, 12, 13]) && empty($otoMax)) {

                        return response()->json($validationErrors, 422);
                    } elseif (in_array($serviceDetail->service_package, [11, 12, 13]) && empty($posts)) {

                        return response()->json($validationErrors, 422);
                    } elseif (in_array($serviceDetail->service_package, [11, 12, 13]) && $otoMax < $otoMin) {

                        return response()->json([

                            "error" => "The minimum number cannot be greater than the maximum number",

                        ], 422);
                    } elseif (

                        in_array($serviceDetail->service_package, [11, 12, 13])

                        && $otoMin < $serviceDetail->service_min

                    ) {

                        return response()->json($quantityMinError, 422);
                    } elseif (

                        in_array($serviceDetail->service_package, [11, 12, 13])

                        && $otoMax > $serviceDetail->service_max

                    ) {

                        return response()->json($quantityMaxError, 422);
                    } elseif (

                        $serviceDetail->instagram_second == 1 && $countRow

                        && (!in_array($serviceDetail->service_package, [11, 12, 13, 14, 15]))

                    ) {

                        return response()->json([

                            "error" => "You cannot enter a new order on the link that is shipping",

                        ], 422);
                    } elseif (
                        instagramProfilecheck(["type" => $private_type, "url" => $link, "return" => "private"])
                        && $serviceDetail->instagram_private == 2
                    ) {
                        return response()->json($profileHiddenError, 422);
                    } elseif ($price > $clientBalance) {
                        return response()->json($balanceError, 422);
                    } 
                    // elseif (($price > $clientBalance + $client->debit_limit) && $price > $client->debit_limit) {

                    //     return response()->json($balanceError, 422);
                    // }
                    else {
                        if (!$runs) {
                            $runs = 1;
                        }

                        if (in_array($serviceDetail->service_package, [3, 4])) {
                            $quantity = count(explode("\n", $comments));
                            $extras = json_encode(["comments" => $comments]);
                            $subscriptions_status = "active";
                            $subscriptions = 1;
                        } elseif (in_array($serviceDetail->service_package, [11, 12, 13])) {
                            $quantity = $otoMin . "-" . $otoMax;
                            $price = 0;
                            $extras = '';
                            $subscriptions = 1;
                        } elseif (in_array($serviceDetail->service_package, [14, 15])) {
                            $quantity = $serviceDetail->service_min;
                            $price = service_price($serviceDetail->service_id);
                            $posts = $serviceDetail->service_autopost;
                            $delay = 0;
                            $time = '+' . $serviceDetail->service_autotime . ' days';
                            $expiry = date('Y-m-d H:i:s', strtotime($time));
                            $otoMin = $serviceDetail->service_min;
                            $otoMax = $serviceDetail->service_min;
                            $extras = '';
                        } else {
                            $posts = 0;
                            $delay = 0;
                            $expiry = "1970-01-01";
                            $extras = '';
                            $subscriptions_status = "active";
                            $subscriptions = 1;
                        }

                        $start_count = ($serviceDetail->start_count == "none") ? "0" : instagramCount(["type" => $private_type, "url" => $link, "search" => $serviceDetail->start_count]);

                        $newBalance = $clientBalance - $price;

                        try {
                            if ($serviceDetail->service_api == 0) {
                                // $canMakeOrder = 1;
                                // $newBalance = $clientBalance - $price;    
                                // if ($newBalance < 0) {
                                //     if ($client->balance_type == "1" && $client->debit_limit > 0) {
                                //         $remainingDebit = abs($newBalance);
                                //         $newDebitLimit = $client->debit_limit - $remainingDebit;
                                //         if ($newDebitLimit >= 0) {
                                //             // $client->debit_limit = $newDebitLimit;
                                //         } else {
                                //             $canMakeOrder = 0;
                                //             //$client->debit_limit = 0;
                                //         }
                                //     } else {
                                //         $canMakeOrder = 0;
                                //     }
                                // }

                                // if ($canMakeOrder == 1) {
                                //     // $currentOrderId = Order::orderByDesc('primary_order_id')->first();

                                //     // if (isset($currentOrderId) && !empty($currentOrderId) && $nowOrderId == $currentOrderId->order_id) {
                                //     //     $nowOrderId = $nowOrderId + 1;
                                //     // }
                                // } else {
                                //     DB::rollBack();
                                //     return response()->json($balanceError, 422);
                                // }
                                $insertArr = [
                                    'order_where' => 'api',
                                    'order_start' => $start_count,
                                    'order_profit' => $price,
                                    'order_error' => '-',
                                    'client_id' => $client->client_id,
                                    'service_id' => $serviceDetail->service_id,
                                    'order_quantity' => $quantity,
                                    'order_charge' => $price,
                                    'order_url' => $link,
                                    'order_create' => date("Y-m-d H:i:s"),
                                    'last_check' => date("Y-m-d H:i:s"),
                                    'website_id' => WEBSITE_ID
                                ];

                                // Manual order
                                $insert = Order::create($insertArr);
                                $insert->order_id = $insert->primary_order_id;
                                $insert->saveQuietly();

                                // Pass the order_id back
                                $return_order_id = $insert->primary_order_id;
                                
                                $client->balance = $newBalance;
                                $client->spent   = $client->spent + $price;
                                $client->save();


                                ClientReport::create([
                                    'client_id' => $client->client_id,
                                    'action' => "via API" . $price . " " . $this->getCurrencyUnit() . "  amount of new order placed",
                                    'report_ip' => GetIP(),
                                    'report_date' => date("Y-m-d H:i:s"),
                                    'website_id' => WEBSITE_ID
                                ]);
                                DB::commit();
                                return response()->json(['order' => $return_order_id], 200);
                            } else {
                               
                                // $canMakeOrder = 1;

                                // $newBalance = $clientBalance - $price;
                                // if ($newBalance < 0) {

                                //     if ($client->balance_type == "1" && $client->debit_limit > 0) {
                                //         $remainingDebit = abs($newBalance);
                                //         $newDebitLimit = $client->debit_limit - $remainingDebit;
                                //         if ($newDebitLimit >= 0) {
                                //             // $client->debit_limit = $newDebitLimit;
                                //         } else {
                                //             $canMakeOrder = 0;
                                //             //$client->debit_limit = 0;
                                //         }
                                //     } else {

                                //         $canMakeOrder = 0;
                                //     }
                                // }

                                // API order
                                $insert = Order::create([

                                    // 'order_id' => $nowOrderId,

                                    'order_where' => 'api',

                                    'order_error' => '-',

                                    'order_detail' => 'cronpending',

                                    'order_status' => 'awaiting',

                                    'client_id' => $client->client_id,

                                    'service_id' => $serviceDetail->service_id,

                                    'order_quantity' => $quantity,

                                    'order_charge' => $price / $runs,

                                    'order_url' => $link,

                                    'order_create' => now(),

                                    'last_check' => now(),

                                    'order_extras' => $extras,

                                    'order_api' => isset($api_detail->id) ? $api_detail->id : null,

                                    'api_serviceid' => $serviceDetail->api_service,

                                    'subscriptions_status' => $subscriptions_status,

                                    'subscriptions_type' => $subscriptions,

                                    'subscriptions_username' => $username,

                                    'subscriptions_posts' => $posts,

                                    'subscriptions_delay' => $delay,

                                    'subscriptions_min' => $otoMin,

                                    'subscriptions_max' => $otoMax,

                                    'subscriptions_expiry' => $expiry,

                                    // "order_profit" => $serviceDetail->service_price - $price,
                                    "order_profit" => 0.00,

                                    'website_id' => WEBSITE_ID

                                ]);

                                $insert->order_id = $insert->primary_order_id;
                                $insert->saveQuietly();

                                $return_order_id = $insert->primary_order_id;
                                
                                $client->balance = $newBalance;
                                $client->spent   = $client->spent + $price;
                                $client->save();

                                ClientReport::create([
                                    'client_id' => $client->client_id,
                                    'action' => "via API" . $price . " " . $this->getCurrencyUnit() . "  amount of new order placed",
                                    'report_ip' => GetIP(),
                                    'report_date' => date("Y-m-d H:i:s"),
                                    'website_id' => WEBSITE_ID
                                ]);

                                DB::commit();
                                return response()->json(['order' => $return_order_id], 200);
                                // if ($canMakeOrder == 1) {

                                // } else {
                                //     DB::rollBack();
                                //     return response()->json($balanceError, 422);
                                // }
                            }
                            DB::commit();
                        
                        } catch (\Throwable $e) {
                            DB::rollBack();
                            return response()->json(['error' => 'An error occurred while placing your order', 'actual' => $e->getMessage()], 500);
                        }
                    }
                }
                DB::rollBack();
                return response()->json(['error' => 'Service is inactive or not found'], 404);

                break;

            case 'cancel':

                $request->validate([
                    'orders' => 'required|string',
                ]);
                $orderIds = $request->input('orders');
                $values = explode(',', $orderIds);



                if (count($values) > 100) {

                    return response()->json(['error' => 'You can cancel up to 100 orders at a time'], 422);
                }



                $response = [];



                foreach ($values as $orderID) {

                    $order = Order::where("order_id", $orderID)->where("website_id", WEBSITE_ID)->first();



                    if ($order) {

                        $order->order_status = "canceled";

                        $order->save();



                        $user = User::where("client_id", $order->client_id)->where("website_id", WEBSITE_ID)->first();

                        $clientBalance = $user->balance;

                        $updateArr = [

                            'balance' => $user->balance + $order->order_charge,

                            "spent" => $user->spent - $order->order_charge

                        ];

                        $user->update($updateArr);



                        $insertArr = [

                            "client_id" => $order->client_id,

                            "action" => "Order number #" . $orderID . " was canceled and $" . $order->order_charge . " fee was refunded. Old balance:" . $clientBalance . " / New balance:" . $user->balance,

                            "report_ip" => GetIP(),

                            "report_date" => date("Y-m-d H:i:s"),

                            "website_id" => WEBSITE_ID

                        ];

                        ClientReport::create($insertArr);



                        $responseItem = ['order' => $orderID, 'cancel' => 1];
                    } else {

                        $responseItem = ['order' => $orderID, 'cancel' => ['error' => 'Incorrect order ID']];
                    }

                    $response[] = $responseItem;
                }



                return response()->json($response, 200);

                break;

            case 'refill':
                $request->validate([
                    'key' => 'required|string',
                    'action' => 'required|string',
                    'orders' => 'required|string',
                ], [
                    'key.required' => 'Key is required',
                    'action.required' => 'action is required',
                    'orders.required' => 'Orders is required',
                ]);
                
                $orderId = $request->input('orders');
                
                ClientReport::create([

                    'client_id' => $client->client_id,

                    'action' => "refill order placed",

                    'report_ip' => GetIP(),

                    'report_date' => date("Y-m-d H:i:s"),

                    'website_id' => WEBSITE_ID

                ]);
                
                $response = [
                    'refill' => $orderId,
                    // 'success' => true
                ];
                return response()->json($response, 200);
                // return $this->getServices($client);
                break;
    
            case 'multirefill':
                $request->validate([
                    'key' => 'required|string',
                    'action' => 'required|string',
                    'orders' => 'required|string',
                ], [
                    'key.required' => 'Key is required',
                    'action.required' => 'Action is required',
                    'orders.required' => 'Orders is required',
                ]);

                $client = Client::where('api_key', $request->input('key'))->first();
                if (!$client) {
                    return response()->json(['error' => 'Invalid API key'], 401);
                }

                $orderIds = explode(',', $request->input('orders'));
                $results = [];

                foreach ($orderIds as $id) {
                    ClientReport::create([
                        'client_id' => $client->client_id,
                        'action' => "refill order placed",
                        'report_ip' => GetIP(),
                        'report_date' => now(),
                        'website_id' => config('app.website_id')
                    ]);

                    $results[] = ['refill' => $id];
                }

                return response()->json($results, 200);
                break;
            case 'refillstatus':
                $request->validate([
                    'refill' => 'required'
                ]);

                $refillId = $request->input('refill');

                return $this->getrefillOrderStatus($refillId, $client);

                break;
            case 'multiRefillStatus':
                $request->validate([
                    'refills' => 'required'
                ]);

                $refillsId = $request->input('refills');

                return $this->getmultiRefillStatus($refillsId, $client);

                break;
            case 'multiOrderCancel':

                $request->validate([
                    'orders' => 'required|string',
                ]);

                $orderIds = $request->input('orders');
                
                $values = explode(',', $orderIds);

                if (count($values) > 100) {
                    return response()->json(['error' => 'You can cancel up to 100 orders at a time'], 422);
                }

                $response = [];

                foreach ($values as $orderID) {
                    $order = Order::where("order_id", $orderID)->where("website_id", WEBSITE_ID)->first();
                    if ($order) {
                        $order->order_status = "canceled";
                        $order->save();

                        $user = User::where("client_id", $order->client_id)->where("website_id", WEBSITE_ID)->first();
                        $clientBalance = $user->balance;
                        $updateArr = [
                            'balance' => $user->balance + $order->order_charge,
                            "spent" => $user->spent - $order->order_charge
                        ];

                        $user->update($updateArr);

                        $insertArr = [
                            "client_id" => $order->client_id,
                            "action" => "Order number #" . $orderID . " was canceled and $" . $order->order_charge . " fee was refunded. Old balance:" . $clientBalance . " / New balance:" . $user->balance,
                            "report_ip" => GetIP(),
                            "report_date" => date("Y-m-d H:i:s"),
                            "website_id" => WEBSITE_ID
                        ];

                        ClientReport::create($insertArr);

                        $responseItem = ['order' => $orderID, 'cancel' => 1];
                    } else {
                        $responseItem = ['order' => $orderID, 'cancel' => ['error' => 'Incorrect order ID']];
                    }
                    $response[] = $responseItem;
                }

                return response()->json($response, 200);

                break;
            default:

                return response()->json([

                    "error" => "Invalid action!",

                ], 422);

                break;
        }
    }



    private function getCurrencyUnit()
    {
        return Setting::where('website_id', WEBSITE_ID)->pluck('site_currency')->first() ?? 'TRY';
    }



    private function handleOrderStatus($order)
    {
        if (!$order) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        if ($order->subscriptions_type == 2) {
            $output = [
                'status' => ucwords($order->subscriptions_status),
                'posts' => $order->subscriptions_posts
            ];
        } elseif ($order->dripfeed != 1) {
            $output = [
                'status' => ucwords($order->subscriptions_status),
                'runs' => $order->dripfeed_runs
            ];
        } else {
            $output = [
                'charge' => $order->order_charge,
                'start_count' => $order->order_start,
                'status' => ucfirst($order->order_status),
                'remains' => $order->order_remains,
                'currency' => $this->getCurrencyUnit()
            ];
        }

        return response()->json($output, 200);
    }



    private function clientHasAccessToService($client, $service)

    {

        $clientService = ClientService::where('service_id', $service->service_id)

            ->where('client_id', $client->client_id)

            ->where('website_id', WEBSITE_ID)

            ->exists();



        $clientCategory = ClientCategory::where('category_id', $service->category_id)

            ->where('client_id', $client->client_id)

            ->where('website_id', WEBSITE_ID)

            ->exists();



        if (($service->service_secret == 2 || $clientService) && ($service->category_secret == 2 || $clientCategory)) {

            return true;
        }



        return false;
    }



    private function clientPrice($serviceId, $userId)

    {

        $clientsPrice = ClientPrice::where('service_id', $serviceId)

            ->where('client_id', $userId)

            ->where('website_id', WEBSITE_ID)

            ->first();



        if ($clientsPrice) {

            $price = $clientsPrice->service_price;
        } else {

            $service = Services::where('service_id', $serviceId)

                ->where('website_id', WEBSITE_ID)

                ->first();



            $price = $service->service_price;
        }



        return $price;
    }



    private function servicePackage($type)

    {

        switch ($type) {

            case 1:

                return "Service";

                break;

            case 2:

                return "Package";

                break;

            case 3:

                return "Custom Comments";

                break;

            case 4:

                return "Custom Comments Package";

                break;

            case 5:

                return "Mentions";

                break;

            case 6:

                return "Mentions Hashtag";

                break;

            case 7:

                return "Mentions Custom List";

                break;

            case 9:

                return "Mentions User Followers";

                break;

            case 10:

                return "Mentions Media Likers";

                break;

            case 11:

                return "Subscription";

                break;

            case 16:

                return "mentions With Hashtag";

                break;

            case 17:

                return "Mentions With Hashtags";

                break;

            case 18:

                return "Subscriptions";

                break;

            case 19:

                return "SEO";

                break;

            case 20:

                return "Poll";

                break;

            case 21:

                return "Comment Replies";

                break;

            case 22:

                return "Comment Likes";

                break;

            case 23:

                return "Invites From Groups";

                break;

            default:

                return "Default";

                break;
        }
    }



   private function filterServices($services, $client)
    {

        if (!$services) {

            return response()->json(['error' => 'Services not found'], 404);
        }

        $output = [];

        foreach ($services as $service) {

            if ($this->clientHasAccessToService($client, $service)) {

                $json = $service->api_detail;
                $detail = [];
                if($json){
                    $detail = json_decode($json, true);
                }
                
                $s['rate'] = $this->clientPrice($service->service_id, $client->client_id);

                $s['service_type'] = isset($service->service_type) ? $service->service_type : 2;

                $s['sync_rate'] = isset($detail['sync_rate']) ? $detail['sync_rate'] : 0;

                $s['service'] = $service->service_id;

                $s['category'] = $service->category_name;

                $s['name'] = $service->service_name;

                $s['desc'] = $service->service_description;

                $s['type'] = $this->servicePackage($service->service_package);

                $s['min'] = $service->service_min;

                $s['sync_status'] = isset($detail['sync_status']) ? $detail['sync_status'] : 0;

                $s['sync_min'] = isset($detail['sync_min']) ? $detail['sync_min'] : 0;

                $s['max'] = $service->service_max;

                $s['sync_max'] = isset($detail['sync_max']) ? $detail['sync_max'] : 0;

                $s['refill'] = $service->service_refill == "1" ? 1 : 0;

                $s['cancel'] = $service->service_cancel == "1" ? 1 : 0;

                $s['dripfeed'] = $service->service_dripfeed == 2 ? 1 : 0;

                $s["auto_status"] = isset($detail['auto_status']) ? $detail['auto_status'] : false;

                $s["auto_rate"] = isset($detail['auto_rate']) ? $detail['auto_rate'] : false;

                $s["auto_min"] = isset($detail['auto_min']) ? $detail['auto_min'] : false;

                $s["auto_max"] = isset($detail['auto_max']) ? $detail['auto_max'] : false;

                $output[] = $s;
            }
        }

        return response()->json($output, 200);
    }



    private function getBalance($client)

    {

        $balance = isset($client->balance) && $client->balance ? $client->balance : 0;

        $currency = $this->getCurrencyUnit();

        return response()->json(['balance' => $balance, 'currency' => $currency], 200);
        // return response()->json(['balance' => $balance, 'currency' => 'EUR'], 200);
    }



    private function getOrderStatus($orderId, $client)
    {
        try {
            $orderDetail = Order::where('order_id', $orderId)
                ->where('client_id', $client->client_id)
                ->where('website_id', WEBSITE_ID)
                ->first();

            return $this->handleOrderStatus($orderDetail);
        } catch (Exception $e) {
            return response()->json(['error' => 'Something went wrong!'], 500);
        }
    }

    private function getrefillOrderStatus($refillId, $client) {
        try {
            $refill = Refill::where('refill_id', $refillId)->first();

            ClientReport::create([
                'client_id' => $client->client_id,
                'action' => "refill order placed",
                'report_ip' => GetIP(),
                'report_date' => date("Y-m-d H:i:s"),
                'website_id' => WEBSITE_ID
            ]);
                
            $response = [
                'refill' => $refillId,
                'status' => $refill->refill_status,
            ];

            return response()->json($response, 200);

        } catch (Exception $e) {
            return response()->json(['error' => 'Something went wrong!'], 500);
        }
    }

    private function getmultiRefillStatus($refillIds, $client) {
        try {
            $refillIds = explode(',', $refillIds);
            $results = [];
            foreach($refillIds as $refill){
                $refill_data = Refill::where('refill_id', $refill)->first();

                ClientReport::create([
                    'client_id' => $client->client_id,
                    'action' => "refill order placed",
                    'report_ip' => GetIP(),
                    'report_date' => date("Y-m-d H:i:s"),
                    'website_id' => WEBSITE_ID
                ]);
                    
                $results[] = [
                    'refill' => $refill,
                    'status' => $refill_data->refill_status,
                ];
            }

            return response()->json($results, 200);

        } catch (Exception $e) {
            return response()->json(['error' => 'Something went wrong!'], 500);
        }
    }

    private function getMultipleOrderStatus($ordersIds, $client){
        $orderIds = explode(',', $ordersIds);

        try {
            $orderDetail = Order::whereIn('order_id', $orderIds)
                ->where('client_id', $client->client_id)
                ->where('website_id', WEBSITE_ID)
                ->get();

            $results = [];
            $output = null;
            foreach($orderDetail as $order){
                if ($order->subscriptions_type == 2) {
                    $output = [
                        'status' => ucwords($order->subscriptions_status),
                        'posts' => $order->subscriptions_posts
                    ];
                } elseif ($order->dripfeed != 1) {
                    $output = [
                        'status' => ucwords($order->subscriptions_status),
                        'runs' => $order->dripfeed_runs
                    ];
                } else {
                    $output = [
                        'charge' => $order->order_charge,
                        'start_count' => $order->order_start,
                        'status' => ucfirst($order->order_status),
                        'remains' => $order->order_remains,
                        'currency' => $this->getCurrencyUnit()
                    ];
                }
                $results[$order->order_id] = $output;
            }
            // return count($results);
            return $results;
        } catch (Exception $e) {
            return response()->json(['error' => 'Something went wrong!'], 500);
        }
    }


    private function getServices($client)
    {
        try {

            $services = Services::select('services.*', 'categories.category_name', 'categories.category_line', 'categories.category_secret')

                ->join('categories', 'categories.category_id', '=', 'services.category_id')

                ->where('categories.category_type', 2)

                // ->where('services.service_type', 2)

                ->where('services.website_id', WEBSITE_ID)

                ->orderBy('categories.category_line', 'ASC')

                ->orderBy('services.service_line', 'ASC')

                ->get();

            return $this->filterServices($services, $client);
        } catch (Exception $e) {

            return response()->json(['error' => 'Something went wrong!'], 500);
        }
    }

}
