<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\SubscriptionController as AdminSubscriptionController;
use App\Http\Controllers\Admin\DripfeedController as AdminDripfeedController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\TicketController as AdminTicketsController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\BulkTaskController as AdminBulkTaskController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\Admin\BugReportController as AdminBugReportController; 
use App\Http\Controllers\Admin\ChildPanelController as AdminChildPanelController;
use App\Http\Controllers\Admin\AffiliateController as AdminAffiliateController;
use App\Http\Controllers\Admin\RefillController as AdminRefillController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\FilesController as AdminFilesController;
use App\Http\Controllers\Admin\IntegrationsController as AdminIntegrationsController;
use App\Http\Controllers\Admin\PagesController as AdminPagesController;
use App\Http\Controllers\Admin\ManagerController as AdminManagerController;
use App\Http\Controllers\Admin\ThemeController as AdminThemeController;

use App\Http\Controllers\AddFunds\RazorpayController;
use App\Http\Controllers\AddFunds\PaypalController;
use App\Http\Controllers\AddFunds\PerfectMoneyController;
use App\Http\Controllers\AddFunds\PaytmController;
use App\Http\Controllers\AddFunds\PayeerController;
use App\Http\Controllers\AddFunds\CryptomusController;
use App\Http\Controllers\AddFunds\BinancePayController;
use App\Http\Controllers\AddFunds\InstamojoController;
use App\Http\Controllers\AddFunds\NoonpaymentController;
use App\Http\Controllers\AddFunds\CoinbasePaymentController;
use App\Http\Controllers\AddFunds\CoingateController;
use App\Http\Controllers\AddFunds\SquarePaymentController;
use App\Http\Controllers\AddFunds\AdvCashController;
use App\Http\Controllers\AddFunds\AlipayController;
use App\Http\Controllers\AddFunds\AirTmController;
use App\Http\Controllers\AddFunds\Billplzcontroller;
use App\Http\Controllers\AddFunds\CashMallController;
use App\Http\Controllers\AddFunds\FondyController;
use App\Http\Controllers\AddFunds\IpaymuController;
use App\Http\Controllers\AddFunds\KashierController;
use App\Http\Controllers\AddFunds\MollieController;
use App\Http\Controllers\AddFunds\MyceliumController;
use App\Http\Controllers\AddFunds\OmiseController;
use App\Http\Controllers\AddFunds\CoinpaymentController;
use App\Http\Controllers\AddFunds\MypayController;
use App\Http\Controllers\AddFunds\CashfreePaymentController;
use App\Http\Controllers\AddFunds\PhonePayController;
use App\Http\Controllers\AddFunds\BharatPeController;
use App\Http\Controllers\AddFunds\HeleketController;
use App\Http\Controllers\AddFunds\PayuMoneyController;
use App\Http\Controllers\AddFunds\ZarinpalController;
use App\Http\Controllers\AddFunds\StripeController;

use App\Http\Controllers\Google2FAController;
use App\Http\Controllers\GoogleAuthController;

use App\Http\Controllers\Auth\LoginController as LoginController;
use App\Http\Controllers\Auth\RegisterController as RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController as ForgotPasswordController;
use App\Http\Controllers\Auth\GoogleController as GoogleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SuspendedController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\AffiliateController;
use App\Http\Controllers\RefillController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\ChildPanelController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\AddFundsController;
use App\Http\Controllers\DripfeedController;
use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/suspended', [SuspendedController::class, 'index'])->name('suspended');

Route::group(['middleware' => 'maintenance'], function () {
    Auth::routes();
    Route::get('/', [HomeController::class, 'index']);

    Route::get('/terms', [LoginController::class, 'terms'])->name('terms');
    Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');

    Route::get('/api', [BlogController::class, 'api'])->name('api');
    Route::get('/blog/{slug}', [BlogController::class, 'blog'])->name('blog.show');
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/login', [LoginController::class, 'login'])->name('login');
    Route::get('/forgot-password', [ForgotPasswordController::class, 'index'])->name('forgot-password');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'forgotPass'])->name('password.reset');
    Route::get('/signup', [RegisterController::class, 'index'])->name('signup');
    Route::post('/signup', [RegisterController::class, 'store'])->name('signup.store');
    Route::get('auth/google/redirect', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('confirm_signup', [GoogleController::class, 'callback'])->name('google.callback');

    

    Route::get('admin/login', [AdminAuthController::class, 'login'])->name('admin.login');
    Route::post('admin/login_post', [AdminAuthController::class, 'login_process'])->name('admin.login_post');
    Route::get('admin/two-fector', [AdminAuthController::class, 'TwoFector'])->name('admin.two_fector');
    Route::post('admin/two-fector', [AdminAuthController::class, 'TwoFectorPost'])->name('admin.two_fector_post');
    Route::post('web/login_post', [LoginController::class, 'login_process'])->name('web.login_post');
    
Route::middleware(['web'])->group(function () {
    Route::post('admin/verify-otp', [AdminAuthController::class, 'verifyOtpPost'])->name('admin.verifyOtpPost');
    });

    Route::get('services', [ServiceController::class, 'index'])->name('services');
    Route::post('ajax-new-service-api-import-all', [ServiceController::class, 'new_service_api_import_all'])->name('new_service_api_import_all');
    Route::post('new-order-service-selected-api', [ServiceController::class, 'new_order_service_selected_api'])->name('new_order_service_selected_api');
    Route::post('new-order-service-search', [ServiceController::class, 'new_order_service_search'])->name('new_order_service_search');
    Route::post('services/update-service-lines', [ServiceController::class, 'update_service_lines'])->name('services.update_service_lines');

    Route::post('users-list', [AdminUserController::class, 'userList'])->name('userList');

    Route::get('currency_update', [ServiceController::class, 'currencyUpdate'])->name('currencyUpdate');

    Route::group(['middleware' => ['auth', 'prevent-back-history', 'throttle:none']], function () {

        // google authenticator
        // Route::get('/two-factor-setup', [Google2FAController::class, 'showSetupForm'])->name('two-factor.setup');
        // Route::post('/two-factor-enable', [Google2FAController::class, 'enable2FA'])->name('two-factor.enable');
        // Route::post('/two-factor-verify', [Google2FAController::class, 'verify2FAToken'])->name('two-factor.verify');

        Route::get('google/redirect', [GoogleAuthController::class, 'redirect']);
        Route::get('google/callback', [GoogleAuthController::class, 'callback']);

        // Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
        // Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

        // Dashboard
        Route::get('neworder', [HomeController::class, 'index'])->name('neworder');
        Route::post('getServicesByCategory', [HomeController::class, 'getServicesByCategory'])->name('getServicesByCategory');
        Route::post('getServiceDetailsById', [HomeController::class, 'getServiceDetailsById'])->name('getServiceDetailsById');
        Route::post('create-neworder', [HomeController::class, 'createNewOrder'])->name('neworder.create');
        Route::post('create-massorder', [HomeController::class, 'createMassOrder'])->name('massorder.create');
        // Auth
        // Route::get('/profile', [AdminAuthController::class, 'profile'])->name('profile');
        // Route::post('/change-password', [AdminAuthController::class, 'change_password'])->name('change_password');
        Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

        Route::get('change-currency', [HomeController::class, 'change_currency'])->name('change_currency');

        // Users
        Route::get('users', [AdminUserController::class, 'index'])->name('users');
        Route::post('edit-user-modal', [AdminUserController::class, 'edit_user_modal'])->name('edit_user_modal');

        Route::get('refills/{id?}', [RefillController::class, 'index'])->name('refills');

        Route::get('subscriptions/{id?}', [SubscriptionController::class, 'index'])->name('subscriptions');

        Route::get('affiliates', [AffiliateController::class, 'index'])->name('affiliates');
        Route::post('withdraw', [AffiliateController::class, 'withdraw'])->name('withdraw');

        Route::get('account', [AccountController::class, 'index'])->name('account');
        Route::post('account/profile', [AccountController::class, 'profile'])->name('account.profile');
        Route::post('account/password_reset', [AccountController::class, 'password_reset'])->name('account.password_reset');
        Route::post('account/api', [AccountController::class, 'api'])->name('account.api');

        Route::get('child-panels', [ChildPanelController::class, 'index'])->name('child-panels');
        Route::post('child-panels/renew', [ChildPanelController::class, 'renew'])->name('child-panels.renew');
        Route::post('child-panels/order', [ChildPanelController::class, 'order'])->name('child-panels.order');

        Route::get('tickets', [TicketController::class, 'index'])->name('tickets');
        Route::get('tickets/chat/{id}', [TicketController::class, 'chat']);
        Route::post('tickets/sendMessage', [TicketController::class, 'sendMessage'])->name('tickets.sendMessage');
        Route::get('tickets/create', [TicketController::class, 'create'])->name('tickets.create');
        Route::post('tickets/store', [TicketController::class, 'store'])->name('tickets.store');
        Route::get('search-tickets', [TicketController::class, 'searchTickets'])->name('search-tickets');

        Route::get('orders/{id?}', [OrderController::class, 'index'])->name('orders');
        Route::post('get-users-orders', [OrderController::class, 'getUsersOrders'])->name('orders.getUsersOrders');
        Route::post('orders/getInstaFeed', [OrderController::class, 'getInstaFeed'])->name('orders.getInstaFeed');
        Route::post('orders/refillBtn', [OrderController::class, 'refillBtn'])->name('orders.refillBtn');
        Route::post('orders/cancelBtn', [OrderController::class, 'cancelBtn'])->name('orders.cancelBtn');
        Route::get('orders/refillAllOrders', [OrderController::class, 'refillAllOrders'])->name('orders.refillAllOrders');

        // Route::get('addfunds', [AddFundsController::class, 'index'])->name('addfunds');
        // Route::post('addfunds/makePayment', [AddFundsController::class, 'makePayment'])->name('addfunds.makePayment');
        // Route::any('addfunds/Monetbil', [AddFundsController::class, 'MonetbilStorePayment'])->name('addfunds.MonetbilStorePayment')->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
        // // Route::post('addfunds/razorpay', [AddFundsController::class, 'razorpay'])->name('addfunds.razorpay');
        // // Route::post('addfunds/razorpay/{method_id}/{curreny}', [RazorPayController::class, 'index'])->name('addfunds.razorpay');
        // Route::post('addfunds/razorpay/{method_id}/{currency}', [RazorPayController::class, 'index'])->name('addfunds.razorpay');
        
        
      

// Route::middleware('auth')->group(function () {
//     Route::get('addfunds', [AddFundsController::class, 'index'])->name('addfunds');
//     Route::post('addfunds/initiate', [AddFundsController::class, 'initiatePayment'])->name('addfunds.initiate');
//     Route::post('addfunds/callback/{gatewayName}', [AddFundsController::class, 'handleCallback'])
//         ->name('addfunds.callback')
//         ->middleware('redirect.callback.get');
// });


        Route::get('/addfunds', [AddFundsController::class, 'index'])->name('addfunds');
        Route::post('/addfunds/initiate', [AddFundsController::class, 'initiatePayment'])->name('addfunds.initiate');
    //   Route::post('/addfunds/callback/{gatewayName}', [AddFundsController::class, 'handleCallback'])->name('addfunds.callback');
    //   Route::post('/addfunds/callback/heleket', [HeleketController::class, 'callback']);
//   Route::match(['GET', 'POST'], '/addfunds/callback/{gatewayName}', [AddFundsController::class, 'handleCallback'])->name('addfunds.callback');


    


// Route::match(['get', 'post'], '/addfunds/callback/{gatewayName}', [AddFundsController::class, 'handleCallback'])->name('addfunds.callback');


// 1️⃣ Webhook (server-to-server notification from gateway)
//Route::match(['get', 'post'], '/addfunds/webhook/{gatewayName}', [AddFundsController::class, 'handleWebhook'])
   // ->name('addfunds.webhook');
   
   Route::match(['get', 'post'], '/addfunds/webhook/{gatewayName}', 
    [AddFundsController::class, 'handleWebhook']
)->name('addfunds.webhook')->withoutMiddleware(['auth', 'web', 'verified']); 


// 2️⃣ Callback (user redirect after payment)
Route::match(['get', 'post'], '/addfunds/callback/{gatewayName}', [AddFundsController::class, 'handleCallback'])
    ->name('addfunds.callback');

// 3️⃣ Manual verification (optional API verification, e.g., Paytm QR)
Route::post('/addfunds/verify/{gateway}', [AddFundsController::class, 'handleManualVerification']);



// // Heleket webhook route
// Route::post('/addfunds/webhook/heleket', [AddFundsController::class, 'handleWebhook'])->name('addfunds.webhook.heleket');



// Route::post('/payment/webhook/{gatewayName}', [AddFundsController::class, 'handleCallback']);
// Route::match(['get','post'], '/payment/callback/{gatewayName}', [AddFundsController::class, 'handleCallback']);
// Route::get('/payment/verify/{gatewayName}/{transactionId}', [AddFundsController::class, 'handleCallback']);




        
        
        // Route::post('addfunds/callback/{gatewayName}', [AddFundsController::class, 'handleCallback'])
        // ->name('addfunds.callback')
        // ->middleware('redirect.callback.get');
                

        // Route::get('addfunds/gpay', [AddFundsController::class, 'GpayIndex'])->name('addfunds.gpay');
        
        // Route::get('square-payment', [SquarePaymentController::class, 'SquarePayment'])->name('SquarePayment');
        // Route::post('/square/store', [SquarePaymentController::class, 'store'])->name('square.store');
        // // Route::post('addfunds/paypal', [AddFundsController::class, 'paypal'])->name('addfunds.paypal');
        // Route::post('addfunds/paypal', [PaypalController::class, 'index'])->name('addfunds.paypal');
        // Route::post('addfunds/paypal-cancel', [PaypalController::class, 'paypalCancel'])->name('addfunds.paypal-cancel');
        // // Route::get('addfunds/paypal-cancel', [AddFundsController::class, 'paypalCancel'])->name('addfunds.paypal-cancel');

        // Route::post('addfunds/paytm', [AddFundsController::class, 'paytm'])->name('addfunds.paytm');
        // Route::post('addfunds/paytm', [PaytmController::class, 'index'])->name('addfunds.paytm');
        // Route::post('addfunds/paytm-callback', [PaytmController::class, 'PaytmCallback'])->name('addfunds.callback');

        // Route::get('/cashmall/success', [CashMallController::class, 'cashmallSuccess'])->name('cashmall.success');
        // Route::get('/cashmall/failure', [CashMallController::class, 'cashmallFailure'])->name('cashmall.failure');

        // Route::post('/payeer/callback', [PayeerController::class, 'payeerCallback']);
        // Route::get('addfunds/payeer-success', [PayeerController::class, 'PayeerSuccess'])->name('payeer.success');
        // Route::get('addfunds/payeer-fail', [PayeerController::class, 'PayeerFail'])->name('payeer.fail');
        // Route::get('addfunds/payeer-status', [PayeerController::class, 'PayeerStatus'])->name('payeer.status');

        // Route::get('addfunds/advcash-success', [AdvCashController::class, 'AdvcashSuccess'])->name('advcash.success');
        // Route::get('addfunds/advcash-fail', [AdvCashController::class, 'AdvcashFail'])->name('advcash.fail');
        // Route::get('addfunds/advcash-status', [AdvCashController::class, 'AdvcashStatus'])->name('advcash.status');

        // Route::get('addfunds/cryptomus-callback', [CryptomusController::class, 'CryptomusCallback'])->name('cryptomus.callback');
        // Route::get('addfunds/payment-services', [CryptomusController::class, 'getPaymentServices']);
        // Route::post('addfunds/create-payment', [CryptomusController::class, 'createPayment']);
        // Route::get('addfunds/payment-status/{paymentId}', [CryptomusController::class, 'checkPaymentStatus']);

        // // Route::post('addfunds/initiate', [BinancePayController::class, 'initiateBinancePay']);
        // Route::get('addfunds/return', [BinancePayController::class, 'returnCallback']);
        // Route::get('addfunds/cancel', [BinancePayController::class, 'cancelCallback']);
        // Route::post('binancePayWebhookCallbackApi', [BinancePayController::class, 'handleWebhook']);

        // Route::post('addfunds/instamojo', [InstamojoController::class, 'instamojo'])->name('instamojo');
        // Route::post('instamojo/callback', [InstamojoController::class, 'callback'])->name('instamojo.callback');
        // Route::post('instamojo/webhook', [InstamojoController::class, 'webhook'])->name('instamojo.webhook');
        // Route::get('addfunds/success', [InstamojoController::class, 'success'])->name('instamojo.success');
        // Route::get('addfunds/cancel', [InstamojoController::class, 'cancel'])->name('instamojo.cancel');

        // // Route::post('addfunds/noon-payment', [NoonpaymentController::class, 'index'])->name('noonpayment.index');
        // // Route::get('addfunds/noon-payment-callback', [NoonpaymentController::class, 'callback'])->name('noonpayment.callback');
        // Route::get('addfunds/noon-payment-success', [NoonpaymentController::class, 'paymentSuccess'])->name('noonpayment.success');
        // Route::get('addfunds/noon-payment-failure', [NoonpaymentController::class, 'paymentFailure'])->name('noonpayment.failure');


        // Route::post('/addfunds/coinbase-create', [CoinbasePaymentController::class, 'coinbaseCreate'])->name('payment.create');
        // Route::get('/addfunds/coinbase-success', [CoinbasePaymentController::class, 'coinbaseSuccess'])->name('payment.success');
        // Route::get('/addfunds/coinbase-failed', [CoinbasePaymentController::class, 'coinbaseFailed'])->name('payment.failed');

        // Route::post('/addfunds/coingate-create', [CoingateController::class, 'coingateCreate'])->name('coingate.create');
        // Route::get('/addfunds/coingate-success', [CoingateController::class, 'coingateSuccess'])->name('coingate.success');
        // Route::get('/addfunds/coingate-failed', [CoingateController::class, 'coingateFailed'])->name('coingate.failed');

        // Route::post('/addfunds/cc-response', [CoinbasePaymentController::class, 'CcResponse'])->name('payment.create');
        // Route::post('/addfunds/cc-redirect-url', [CoinbasePaymentController::class, 'CcRedirectUrl'])->name('ccavenue.redirect_url');
        // Route::post('/addfunds/cc-cancel-url', [CoinbasePaymentController::class, 'CcCancelUrl'])->name('ccavenue.cancel_url');

        // // Route::post('alipay/payment', [AlipayController::class, 'initiatePayment'])->name('alipay.payment');
        // Route::post('alipay/notify', [AlipayController::class, 'paymentNotify'])->name('alipay.notify');

        // Route::post('billplz/callback', [Billplzcontroller::class, 'handleCallback'])->name('billplz.callback');

        // // coinpayment
        // Route::post('ipn-handler-script', [CoinpaymentController::class, 'coinpayment'])->name('coinpayment.ipn');

        // Route::post('fondy/callback', [FondyController::class, 'handleCallback'])->name('fondy.callback');
        // Route::get('fondy/success', [FondyController::class, 'success'])->name('fondy.success');
        // Route::get('fondy/failed', [FondyController::class, 'cancel'])->name('fondy.failed');

        // Route::get('/ipaymu/success', [IpaymuController::class, 'success'])->name('ipaymu.success');
        // Route::get('/ipaymu/cancel', [IpaymuController::class, 'cancel'])->name('ipaymu.cancel');
        // Route::post('/ipaymu/notify', [IpaymuController::class, 'notify'])->name('ipaymu.notify');

        // Route::get('/kashier/success', [KashierController::class, 'success'])->name('kashier.success');
        // Route::get('/kashier/cancel', [KashierController::class, 'cancel'])->name('kashier.cancel');

        // Route::get('/mypay/success', [MypayController::class, 'success'])->name('mypay.success');
        // Route::get('/mypay/cancel', [MypayController::class, 'cancel'])->name('mypay.cancel');

        // Route::get('/mollie/success', [MollieController::class, 'success'])->name('mollie.success');
        // Route::get('/mollie/notify', [MollieController::class, 'cancel'])->name('mollie.notify');

        // Route::post('/cashfree/callback', [CashfreePaymentController::class, 'callback'])->name('cashfree.callback');
        // Route::get('cashfree/payments/success', [CashfreePaymentController::class, 'success'])->name('cashfree.success');
        // Route::get('cashfree/payments/failer', [CashfreePaymentController::class, 'failer'])->name('cashfree.failer');

        // Route::get('/mycelium/success', [MyceliumController::class, 'success'])->name('mycelium.success');
        // Route::post('/mycelium/notify', [MyceliumController::class, 'notify'])->name('mycelium.notify');

        // Route::get('/omise-payment', [OmiseController::class, 'index'])->name('omise.index');
        // Route::get('/omise-create', [OmiseController::class, 'create'])->name('omise.create');

        // // Route::post('/payment/create', [PaymentController::class, 'createPayment']);
        // Route::post('/airtm/commit/{paymentId}', [AirTmController::class, 'commitPayment']);
        // Route::get('/airtm/status/{paymentId}', [AirTmController::class, 'getPaymentStatus']);
        // Route::post('/addfunds/airtm-success', [AirTmController::class, 'AirtmSuccess'])->name('airtm.success');
        // Route::post('/addfunds/airtm-failer', [AirTmController::class, 'AirtmFailer'])->name('airtm.failure');

        // Route::get('addfunds/pay', [InstamojoController::class, 'index'])->name('instamojo.index');
        // Route::post('/instamojo/callback', [InstamojoController::class, 'callback'])->name('instamojo.callback');
        // Route::post('addfunds/instamojo/payment', [InstamojoController::class, 'createPayment'])->name('instamojo.create');

        // Route::any('/payumoney/callback', [PayuMoneyController::class, 'callback'])->name('payumoney.callback');
        // Route::any('/payumoney/view',[PayUMoneyController::class,'payUMoneyView'])->name('payumoney.view');
        // Route::any('/payumoney/response',[PayUMoneyController::class,'payUResponse'])->name('payumoney.response');
        // Route::any('/payumoney/cancel',[PayUMoneyController::class,'payUCancel'])->name('payumoney.cancel');

        // // Route::post('addfunds/payeer', [PaypalController::class, 'index'])->name('addfunds.payeer');
        // // Route::post('addfunds/payeer-cancel', [PaypalController::class, 'PayeerCancel'])->name('addfunds.payeer-cancel');

        // // Route::get('paywithpaypal', array('as' => 'paywithpaypal','uses' => 'PaypalController@payWithPaypal',));
        // // Route::post('paypal', array('as' => 'paypal','uses' => 'PaypalController@postPaymentWithpaypal',));
        // // Route::get('paypal', array('as' => 'status','uses' => 'PaypalController@getPaymentStatus',));
        // // Route::get('paywithpaypal', [PaypalController::class, 'payWithPaypal'])->name('paywithpaypal');
        // // Route::post('paypal', [PaypalController::class, 'postPaymentWithpaypal'])->name('paypal');
        // // Route::get('paypal', [PaypalController::class, 'getPaymentStatus'])->name('status');

        // // Route::get('paywithpaypal', [PayPalController::class, 'payWithPaypal'])->name('paywithpaypal');
        // // Route::get('paypal-status', [PayPalController::class, 'getPaymentStatus'])->name('status');

        // Route::get('create-transaction', [PayPalController::class, 'createTransaction'])->name('createTransaction');
        // Route::post('process-transaction', [PayPalController::class, 'processTransaction'])->name('processTransaction');
        // Route::get('success-transaction', [PayPalController::class, 'successTransaction'])->name('successTransaction');
        // Route::get('cancel-transaction', [PayPalController::class, 'cancelTransaction'])->name('cancelTransaction');
        // Route::post('paypal/webhook', [PayPalController::class, 'handleWebhook']);

        //  Route::post('addfunds/perfect-money', [AddFundsController::class, 'perfectMoney'])->name('addfunds.perfect-money');
        // Route::post('addfunds/perfect-money', [PerfectMoneyController::class, 'index'])->name('addfunds.perfect-money');
        // Route::post('addfunds/paytm-qr', [AddFundsController::class, 'paytmQr'])->name('addfunds.paytm-qr');
        // Route::get('addfunds/paytm-qr-payment', [AddFundsController::class, 'paytmQrPayment'])->name('addfunds.paytm-qr-payment');
        // Route::post('addfunds/check-paytm-qr-orderid', [AddFundsController::class, 'checkpaytmQrOrderId'])->name('addfunds.check-paytm-qr-orderid');
        // Route::post('addfunds/common-gateway', [AddFundsController::class, 'commonGateway'])->name('addfunds.common-gateway');
        // Route::post('addfunds/binance', [AddFundsController::class, 'binance'])->name('addfunds.binance');
        // Route::post('addfunds/phonepe', [AddFundsController::class, 'phonepe'])->name('addfunds.phonepe');
        // Route::post('addfunds/stripe/{amount}', [AddFundsController::class, 'setStripe'])->name('addfunds.stripe');
        // Route::get('addfunds/get-details', [AdminPaymentController::class, 'getPaymentDetails'])->name('addfunds.get-details');

        // Route::post('addfunds/callback/recharge_callback', [BharatPeController::class, 'Callback'])->name('addfunds.bharatpe.callback');
        // Route::post('addfunds/phonepe/callback', [PhonePayController::class, 'Callback'])->name('addfunds.phonepe.callback');
        // Route::post('addfunds/heleket/callback', [HeleketController::class, 'Callback'])->name('heleket.callback');
        // Route::post('addfunds/heleket/return', [HeleketController::class, 'Return'])->name('heleket.return');
        // Route::match(['get', 'post'], 'addfunds/heleket/return', [HeleketController::class, 'Return'])->name('heleket.return');
        
        // Route::post('/zarinpal/callback', [ZarinpalController::class, 'Callback'])->name('zarinpal.callback');
        // Route::get('/stripe/view', [StripeController::class, 'view'])->name('stripe.view');
        // Route::get('/stripe/callback', [StripeController::class, 'Callback'])->name('stripe.callback');
        // Route::post('/stripe/gateway', [StripeController::class, 'stripePaymentGateway'])->name('stripePaymentGateway');
        // Route::post('/stripe/process', [StripeController::class, 'process'])->name('stripe.process');

        // Route::get('stripe', [StripeController::class, 'showForm'])->name('stripe.form');
        // Route::post('stripe', [StripeController::class, 'processPayment'])->name('stripe.payment');
        // Route::post('/stripe/return', [StripeController::class, 'processPayment'])->name('stripe.return');


        Route::get('dripfeeds/{id?}', [DripfeedController::class, 'index'])->name('dripfeeds');
        Route::get('dripfeeds', [DripfeedController::class, 'index'])->name('dripfeeds');
        Route::post('dripfeeds/change_dripfeed_status', [DripfeedController::class, 'change_dripfeed_status'])->name('dripfeeds.change_dripfeed_status.front');
        Route::get('dripfeeds/dripfeedOrders/{id}', [DripfeedController::class, 'dripfeedOrders'])->name('dripfeeds.dripfeedOrders');
    });
});

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['admin', 'verify.admin.otp', 'prevent-back-history', 'throttle:none']], function () {

    Route::get('/send-mail', [AdminAuthController::class, 'SendMail'])->name('SendMail');

    // Dashboard admin
    Route::get('/', [AdminAuthController::class, 'dashboard'])->name('home');
    Route::get('dashboard', [AdminAuthController::class, 'dashboard'])->name('dashboard');

    Route::get('/layout-view', function () {
        return view('admin.dashboard-view');
    });

    Route::get('chart-data', [AdminAuthController::class, 'getChartData'])->name('chartdata');

    Route::get('updates', [AdminAuthController::class, 'updates'])->name('updates');

    // Manager admin
    Route::get('managers', [AdminManagerController::class, 'managers'])->name('managers');
    Route::post('create-manager', [AdminManagerController::class, 'create_manager'])->name('manager.create');
    Route::post('update-manager', [AdminManagerController::class, 'update_manager'])->name('manager.update');


    // Auth admin
    // Route::get('/profile', [AdminAuthController::class, 'profile'])->name('profile');
    // Route::post('/change-password', [AdminAuthController::class, 'change_password'])->name('change_password');
    Route::get('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::get('change-currency', [AdminAuthController::class, 'change_currency'])->name('change_currency');

    // pooja start admin
    // Route::get('users-index', [AdminUserController::class, 'indexUser'])->name('indexUser');
    // Route::post('users-index-list', [AdminUserController::class, 'indexUserList']);

    // Users admin
    Route::get('users', [AdminUserController::class, 'index'])->name('users');
    Route::get('users/view/{id}', [AdminUserController::class, 'user_detail'])->name('users.detail');
    Route::post('users/custom_rates_ajax', [AdminUserController::class, 'custom_rates_ajax'])->name('users.custom_rates_ajax');
    Route::post('user-detail-ajax', [AdminUserController::class, 'user_detail_ajax'])->name('users.get_user_detail');
    Route::post('create-user', [AdminUserController::class, 'create_user'])->name('users.create');
    Route::post('edit-user-modal', [AdminUserController::class, 'edit_user_modal'])->name('edit_user_modal');
    Route::post('update-user', [AdminUserController::class, 'update_user'])->name('users.update');
    Route::post('update-debit-limit', [AdminUserController::class, 'update_debit_limit'])->name('users.update_debit_limit');
    Route::post('export-users', [AdminUserController::class, 'export_users'])->name('users.export');
    Route::post('send-broadcast_message', [AdminUserController::class, 'send_broadcast_message'])->name('users.send_broadcast_message');
    Route::post('edit-user-password', [AdminUserController::class, 'edit_user_password'])->name('users.edit_user_password');
    Route::get('change-api-key/{id}', [AdminUserController::class, 'change_api_key'])->name('users.change_api_key');
    Route::get('users/client-logs/{id}', [AdminUserController::class, 'user_client_logs'])->name('users.user_client_logs');
    Route::post('users/change-status', [AdminUserController::class, 'change_user_status'])->name('users.change_user_status');
    Route::post('users/delete-user-discount', [AdminUserController::class, 'delete_user_discounts'])->name('users.delete_user_discounts');
    Route::post('getInstaFeed', [AdminUserController::class, 'getInstaFeed'])->name('getInstaFeed');
    Route::post('users/multi-action', [AdminUserController::class, 'update_users_multi_action'])->name('users.update_users_multi_action');
    Route::post('users/add-custom-rates', [AdminUserController::class, 'add_users_custom_rates'])->name('users.add_users_custom_rates');
    Route::post('users/delete-custom-rates', [AdminUserController::class, 'delete_users_custom_rates'])->name('users.delete_users_custom_rates');
    Route::post('users/update-custom-rates', [AdminUserController::class, 'update_users_custom_rates'])->name('users.update_users_custom_rates');
    Route::get('users/copy-rates', [AdminUserController::class, 'show_copy_rates_form'])->name('users.show_copy_rates_form');
    Route::post('users/copy-rates/copy', [AdminUserController::class, 'copy_rates'])->name('users.copy_rates');

    // Payments admin
    Route::get('payments/online', [AdminPaymentController::class, 'index'])->name('payments');
    Route::post('add-user-payment-modal', [AdminPaymentController::class, 'add_user_payment_modal'])->name('users.add_user_payment_modal');
    Route::post('add-user-payment-store', [AdminPaymentController::class, 'add_user_payment_store'])->name('users.add_user_payment_store');
    Route::post('edit-user-payment-modal', [AdminPaymentController::class, 'edit_user_payment_modal'])->name('users.edit_user_payment_modal');
    Route::post('edit-user-payment-store', [AdminPaymentController::class, 'edit_user_payment_store'])->name('users.edit_user_payment_store');

    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders');
    // Route::get('orders', [AdminOrderController::class, 'index'])->name('orders');
    Route::post('orders/getOrderByStatus', [AdminOrderController::class, 'getOrderByStatus'])->name('orders.getOrderByStatus');
    Route::get('orders/refillAllOrders', [AdminOrderController::class, 'refillAllOrders'])->name('orders.refillAllOrders');
    Route::get('orders/getOrderStatusForUpdate/{id}', [AdminOrderController::class, 'getOrderStatusForUpdate'])->name('orders.getOrderStatusForUpdate');
    Route::get('orders/resend/{id}', [AdminOrderController::class, 'resend'])->name('orders.resend');
    Route::post('orders/orderDetails', [AdminOrderController::class, 'getOrderDetails'])->name('orders.orderDetails');
    Route::post('orders/orderRefillDetails', [AdminOrderController::class, 'getOrderRefillDetails'])->name('orders.orderRefillDetails');
    Route::post('orders/orderPartial', [AdminOrderController::class, 'orderPartial'])->name('orders.orderPartial');
    Route::post('orders/updateOrderRemains', [AdminOrderController::class, 'updateOrderRemains'])->name('orders.updateOrderRemains');
    Route::post('orders/updateOrderRemainCount', [AdminOrderController::class, 'updateOrderRemainCount'])->name('orders.updateOrderRemainCount');
    Route::post('orders/updateOrderStartCount', [AdminOrderController::class, 'updateOrderStartCount'])->name('orders.updateOrderStartCount');
    Route::post('orders/updateOrderStatus', [AdminOrderController::class, 'updateOrderStatus'])->name('orders.updateOrderStatus');
    Route::post('orders/updateRefillOrderStatus', [AdminOrderController::class, 'updateRefillOrderStatus'])->name('orders.updateRefillOrderStatus');
    Route::get('orders/getRefillOrder/{refill_id}', [AdminOrderController::class, 'getRefillOrder'])->name('orders.getRefillOrder');
    Route::post('orders/updateorderUrl', [AdminOrderController::class, 'updateorderUrl'])->name('orders.updateorderUrl');
    Route::post('orders/multi-action', [AdminOrderController::class, 'update_orders_multi_action'])->name('orders.update_orders_multi_action');
    Route::post('orders/show-order-comments-modal', [AdminOrderController::class, 'show_order_comments_modal'])->name('orders.show_order_comments_modal');
    Route::get('orders/download-comments/{id}', [AdminOrderController::class, 'download_comments'])->name('orders.download_comments');

    // refill admin side order
    Route::post('create-neworder-refill', [AdminOrderController::class, 'createNewOrderRefill'])->name('neworder.createrefill');

    // Subscriptions admin
    Route::get('subscriptions', [AdminSubscriptionController::class, 'index'])->name('subscriptions');
    Route::post('change-subscription-status', [AdminSubscriptionController::class, 'change_subscription_status'])->name('subscriptions.change_subscription_status');
    Route::post('change-subscription-status-store', [AdminSubscriptionController::class, 'update_expiry_date_store'])->name('subscriptions.update_expiry_date_store');

    // Dripfeeds admin
    Route::get('dripfeeds', [AdminDripfeedController::class, 'index'])->name('dripfeeds');
    Route::post('dripfeeds/change_dripfeed_status', [AdminDripfeedController::class, 'change_dripfeed_status'])->name('dripfeeds.change_dripfeed_status');

    Route::get('dripfeeds/dripfeedOrders/{id}', [AdminDripfeedController::class, 'dripfeedOrders'])->name('dripfeeds.dripfeedOrders');


    // Services admin
    Route::get('services', [AdminServiceController::class, 'index'])->name('services');
    Route::post('services/create_modal', [AdminServiceController::class, 'create_modal'])->name('services.create_modal');
    Route::post('services/store', [AdminServiceController::class, 'store'])->name('services.store');
    Route::post('services/edit_modal', [AdminServiceController::class, 'edit_modal'])->name('services.edit_modal');
    Route::post('services/update', [AdminServiceController::class, 'update'])->name('services.update');
    Route::post('services/create_subscriptions_modal', [AdminServiceController::class, 'create_subscriptions_modal'])->name('services.create_subscriptions_modal');
    Route::post('services/subscription_store', [AdminServiceController::class, 'subscription_store'])->name('services.subscription_store');
    Route::post('ajax-new-service-api-import', [AdminServiceController::class, 'new_service_api_import'])->name('services.new_service_api_import');
    Route::post('ajax-new-service-api-import-refill', [AdminServiceController::class, 'new_service_api_import_refill'])->name('services.new_service_api_import_refill');
    Route::post('service-api-for-import', [AdminServiceController::class, 'service_api'])->name('service_api');
    Route::post('service-api-import', [AdminServiceController::class, 'service_api_import'])->name('services.service_api_import');
    Route::post('change-service-status', [AdminServiceController::class, 'change_service_status'])->name('services.change_service_status');
    Route::post('service-delete-custom-rates', [AdminServiceController::class, 'delete_custom_rates'])->name('services.delete_custom_rates');
    Route::post('delete-service', [AdminServiceController::class, 'delete_service'])->name('services.delete');
    Route::post('duplicate-service', [AdminServiceController::class, 'duplicate_service'])->name('services.duplicate');
    Route::post('change-refill-status', [AdminServiceController::class, 'change_refill_status'])->name('services.change_refill_status');
    Route::post('change-dripfeed-status', [AdminServiceController::class, 'change_dripfeed_status'])->name('services.change_dripfeed_status');
    Route::post('change-service-cancel-status', [AdminServiceController::class, 'change_service_cancel_status'])->name('services.change_service_cancel_status');
    Route::post('category-store', [AdminServiceController::class, 'category_store'])->name('services.category_store');
    Route::post('delete-all-categories', [AdminServiceController::class, 'delete_all_categories'])->name('services.delete_all_categories');
    Route::post('import-services-list', [AdminServiceController::class, 'import_services_list'])->name('services.import_services_list');
    Route::post('import-services-list-new', [AdminServiceController::class, 'import_services_list_new'])->name('services.import_services_list_new');
    Route::post('import-services-last', [AdminServiceController::class, 'import_services_last'])->name('services.import_services_last');
    Route::post('import-services-store', [AdminServiceController::class, 'import_services_store'])->name('services.import_services_store');
    Route::post('services/multi-action', [AdminServiceController::class, 'update_services_multi_action'])->name('services.update_services_multi_action');
    Route::get('services/edit-category-action', [AdminServiceController::class, 'show_edit_category_action_form'])->name('services.show_edit_category_action_form');
    Route::post('services/update-category', [AdminServiceController::class, 'update_category'])->name('services.update_category');
    Route::post('services/update-category-status', [AdminServiceController::class, 'update_category_status'])->name('services.update_category_status');
    Route::post('services/delete-category', [AdminServiceController::class, 'delete_category'])->name('services.delete_category');
    Route::post('services/add_service_name_modal', [AdminServiceController::class, 'add_service_name_modal'])->name('services.add_service_name_modal');
    Route::post('services/update_service_name', [AdminServiceController::class, 'update_service_name'])->name('services.update_service_name');
    Route::post('services/add_service_min_modal', [AdminServiceController::class, 'add_service_min_modal'])->name('services.add_service_min_modal');
    Route::post('services/update_service_min', [AdminServiceController::class, 'update_service_min'])->name('services.update_service_min');
    Route::post('services/add_service_max_modal', [AdminServiceController::class, 'add_service_max_modal'])->name('services.add_service_max_modal');
    Route::post('services/update_service_max', [AdminServiceController::class, 'update_service_max'])->name('services.update_service_max');
    Route::post('services/add_service_price_modal', [AdminServiceController::class, 'add_service_price_modal'])->name('services.add_service_price_modal');
    Route::post('services/update_service_price', [AdminServiceController::class, 'update_service_price'])->name('services.update_service_price');
    Route::post('services/add_service_description_modal', [AdminServiceController::class, 'add_service_description_modal'])->name('services.add_service_description_modal');
    Route::post('services/update_service_description', [AdminServiceController::class, 'update_service_description'])->name('services.update_service_description');
    Route::post('services/update-service-lines', [AdminServiceController::class, 'update_service_lines'])->name('services.update_service_lines');
    Route::get('services/edit-category-line', [AdminServiceController::class, 'show_edit_category_line_form'])->name('services.show_edit_category_line_form');
    Route::post('services/update-category-line', [AdminServiceController::class, 'update_category_line'])->name('services.update_category_line');

    // Tickets admin
    Route::get('tickets/list', [AdminTicketsController::class, 'index'])->name('tickets');
    Route::get('tickets/read/{ticket_id}', [AdminTicketsController::class, 'read_ticket'])->name('tickets.read_ticket');
    Route::post('tickets/read_post', [AdminTicketsController::class, 'read_ticket_post'])->name('tickets.read_ticket_post');
    Route::post('tickets/store', [AdminTicketsController::class, 'store'])->name('tickets.store');
    Route::post('tickets/change_ticket_data', [AdminTicketsController::class, 'change_ticket_data'])->name('tickets.change_ticket_data');
    Route::get('get-ticket-message/{id}', [AdminTicketsController::class, 'getTicketMessage'])->name('tickets.getTicketMessage');
    Route::post('update-ticket-message/{id}', [AdminTicketsController::class, 'updateMessage'])->name('tickets.updateMessage');
    Route::delete('delete-ticket-message/{id}', [AdminTicketsController::class, 'DeleteTicketMessage'])->name('tickets.DeleteTicketMessage');

    // Reports admin
    Route::get('reports', [AdminReportController::class, 'index'])->name('reports');
    Route::get('reports/{action}', [AdminReportController::class, 'index'])->name('reports.action');
    Route::post('reports/get_report_data', [AdminReportController::class, 'get_report_data'])->name('reports.get_report_data');

    // Bulk Tasks admin
    Route::get('bulk-tasks', [AdminBulkTaskController::class, 'index'])->name('bulk-tasks');

    // CONFIGURATIONS admin
    Route::get('blog', [AdminBlogController::class, 'index'])->name('blog.index');
    Route::get('blog/create', [AdminBlogController::class, 'create'])->name('blog.create');
    Route::post('blog', [AdminBlogController::class, 'store'])->name('blog.store');
    Route::get('blog/{blog}', [AdminBlogController::class, 'show'])->name('blog.show');
    Route::get('blog/{blog}/edit', [AdminBlogController::class, 'edit'])->name('blog.edit');
    Route::put('blog/{blog}', [AdminBlogController::class, 'update'])->name('blog.update');

    Route::get('files', [AdminFilesController::class, 'index'])->name('files.index');
    Route::post('files', [AdminFilesController::class, 'store'])->name('files.store');
    Route::delete('files/{files}', [AdminFilesController::class, 'destroy'])->name('files.destroy');

    Route::get('integrations', [AdminIntegrationsController::class, 'index'])->name('integrations.index');
    Route::get('integrations/{integrations}/edit', [AdminIntegrationsController::class, 'edit'])->name('integrations.edit');
    Route::put('integrations/{integrations}', [AdminIntegrationsController::class, 'update'])->name('integrations.update');
    Route::post('integrations/edit_modal', [AdminIntegrationsController::class, 'editModal'])->name('integrations.edit_modal');

    Route::get('pages', [AdminPagesController::class, 'index'])->name('pages.index');
    Route::get('pages/{pages}/edit', [AdminPagesController::class, 'edit'])->name('pages.edit');
    Route::put('pages/{pages}', [AdminPagesController::class, 'update'])->name('pages.update');

    // AULA OPTIONS admin
    Route::get('bug-report', [AdminBugReportController::class, 'index'])->name('bugReport');
    Route::post('add-bug-report', [AdminBugReportController::class, 'addBugReport'])->name('addBugReport');
    Route::post('store-bug-report', [AdminBugReportController::class, 'storeBugReport'])->name('storeBugReport');

    // Settings admin
    Route::get('general', [AdminSettingsController::class, 'generalSetting'])->name('general');
    Route::post('update-general-setting', [AdminSettingsController::class, 'updateGeneralSetting'])->name('updateGeneralSetting');

    // SEO admin
    Route::get('seo', [AdminSettingsController::class, 'SEOSetting'])->name('seo');
    Route::post('update-seo-setting', [AdminSettingsController::class, 'updateSEOSetting'])->name('updateSEOSetting');

    // google authenticator 2FA
    Route::get('google2fa/setup', [Google2FAController::class, 'showSetupForm'])->name('google2fa.setup');
    Route::post('google2fa/verify', [Google2FAController::class, 'verify'])->name('google2fa.verify');

    // Payment Methods admin
    Route::get('payment-methods', [AdminSettingsController::class, 'paymentMethods'])->name('paymentMethods');
    Route::post('update-payment-methods', [AdminSettingsController::class, 'updatePaymentMethods'])->name('updatePaymentMethods');
    Route::post('edit-payment-methods-modal', [AdminSettingsController::class, 'editPaymentMethodModel'])->name('editPaymentMethodModel');
    Route::post('update-payment-methods-modal', [AdminSettingsController::class, 'updatePaymentMethodModel'])->name('updatePaymentMethodModel');
    Route::post('add-payment-methods-modal', [AdminSettingsController::class, 'addPaymentMethodModel'])->name('addPaymentMethodModel');
    Route::post('storeAdd-payment-methods-modal', [AdminSettingsController::class, 'storeAddPaymentMethodModel'])->name('storeAddPaymentMethodModel');
    Route::post('update-payment-methods-order', [AdminSettingsController::class, 'updatePaymentMethodsOrder'])->name('updatePaymentMethodsOrder');
    Route::post('payment-method-search', [AdminSettingsController::class, 'paymentMethodSearch'])->name('paymentMethodSearch');
    Route::post('payment-status-update', [AdminSettingsController::class, 'paymentstatusUpdate'])->name('paymentstatusUpdate');

    //Bonuses admin
    Route::get('bonuses', [AdminSettingsController::class, 'settingBonuses'])->name('settingBonuses');
    Route::post('add-bonuses-model', [AdminSettingsController::class, 'addBonusesModel'])->name('addBonusesModel');
    Route::post('store-bonuses', [AdminSettingsController::class, 'storeBonuses'])->name('storeBonuses');
    Route::post('edit-bonuses-model', [AdminSettingsController::class, 'editBonusesModel'])->name('editBonusesModel');
    Route::post('update-bonuses', [AdminSettingsController::class, 'updateBonuses'])->name('updateBonuses');

    // // Ticket Settings admin
    // Route::get('tickets', [AdminSettingsController::class, 'ticketsSetting'])->name('ticketsSetting');
    // Route::post('update-tickets-setting', [AdminSettingsController::class, 'updateTicketsSetting'])->name('updateTicketsSetting');

    // Page Settings admin
    Route::get('page-settings', [AdminSettingsController::class, 'pageSettings'])->name('pageSettings');
    Route::post('update-signup-setting', [AdminSettingsController::class, 'updateSignupSettingSocial'])->name('updateSignupSettingSocial');
    Route::post('edit-signup-setting', [AdminSettingsController::class, 'editSignupSettingSocial'])->name('editSignupSettingSocial');
    Route::delete('delete-signup-setting/{id}', [AdminSettingsController::class, 'deleteSignupSettingSocial'])->name('deleteSignupSettingSocial');
    Route::get('dynamic-fields-get', [AdminSettingsController::class, 'dynamicFieldsGet'])->name('dynamicFieldsGet');
    Route::post('update-platform-setting', [AdminSettingsController::class, 'updatePlatformSocial'])->name('updatePlatformSocial');
    Route::post('update-page-settings', [AdminSettingsController::class, 'updatePageSettings'])->name('updatePageSettings');

    //Ticket Settings admin
    // Route::get('ticket-settings', [AdminSettingsController::class, 'ticketSettings'])->name('ticketSettings');

    //Notices admin
    Route::get('notices', [AdminSettingsController::class, 'noticesSetting'])->name('noticesSetting');
    Route::post('add-notices-model', [AdminSettingsController::class, 'addNoticesModel'])->name('addNoticesModel');
    Route::post('store-notices', [AdminSettingsController::class, 'storeNotices'])->name('storeNotices');
    Route::post('update-notices-status', [AdminSettingsController::class, 'updateNoticesStatus'])->name('updateNoticesStatus');
    Route::post('notices/add_notice_views_modal', [AdminSettingsController::class, 'add_notice_views_modal'])->name('notices.add_notice_views_modal');

    //Notifications admin
    Route::get('notifications', [AdminSettingsController::class, 'notificationsSetting'])->name('notificationsSetting');
    Route::post('update-notifications-settings', [AdminSettingsController::class, 'updateNotificationsSetting'])->name('updateNotificationsSetting');

    //Providers admin
    Route::get('providers', [AdminSettingsController::class, 'providersSetting'])->name('providersSetting');
    Route::post('add-providers', [AdminSettingsController::class, 'addProviders'])->name('addProviders');
    Route::post('store-providers', [AdminSettingsController::class, 'storeproviders'])->name('storeproviders');
    Route::post('edit-providers', [AdminSettingsController::class, 'editProviders'])->name('editProviders');
    Route::post('update-providers', [AdminSettingsController::class, 'updateProviders'])->name('updateProviders');
    Route::post('delete-providers', [AdminSettingsController::class, 'deleteProviders'])->name('deleteProviders');
    Route::post('sync-providers', [AdminSettingsController::class, 'syncProviders'])->name('syncProviders');
    Route::post('password-providers', [AdminSettingsController::class, 'passwordProviders'])->name('passwordProviders');
    Route::post('update-password-providers', [AdminSettingsController::class, 'updatePasswordProviders'])->name('updatePasswordProviders');
    Route::post('password-verification-providers', [AdminSettingsController::class, 'passwordVerificationProviders'])->name('passwordVerificationProviders');
    Route::post('password-unlock-providers', [AdminSettingsController::class, 'passwordUnlockProviders'])->name('passwordUnlockProviders');


    //Modules
    Route::get('modules', [AdminSettingsController::class, 'modules'])->name('modules');
    Route::post('modules/update', [AdminSettingsController::class, 'updateModules'])->name('modules.update');
    
    
    // Affiliate admin
    // Route::get('affiliate', [AdminSettingsController::class, 'affiliateSetting'])->name('affiliateSetting');
    // Route::post('update-affiliate', [AdminSettingsController::class, 'updateaffiliateSetting'])->name('updateaffiliateSetting');
    // //Child Panel admin
    // Route::get('childPanel', [AdminSettingsController::class, 'childPanelSetting'])->name('childPanelSetting');
    // Route::post('update-child-panel', [AdminSettingsController::class, 'updatechildPanelSetting'])->name('updatechildPanelSetting');

    Route::get('childpanels', [AdminChildPanelController::class, 'index'])->name('childpanels');

    Route::get('affiliates', [AdminAffiliateController::class, 'index'])->name('affiliates');
    Route::get('affiliates/referrals', [AdminAffiliateController::class, 'referrals'])->name('referrals');
    Route::get('affiliates/payouts', [AdminAffiliateController::class, 'payouts'])->name('payouts');
    Route::get('affiliates/paystatus/{status}/{id}', [AdminAffiliateController::class, 'paystatus'])->name('affiliates.paystatus');
    Route::get('affiliates/status/{id}', [AdminAffiliateController::class, 'AffiliatesStatus'])->name('affiliates.status');

    //Theme admin
    Route::get('theme', [AdminThemeController::class, 'index'])->name('theme.index');
    Route::post('/changeTheme', [AdminThemeController::class, 'changeTheme'])->name('theme.change');

    Route::get('refills', [AdminRefillController::class, 'index'])->name('refills');

    Route::get('default-currency', [AdminSettingsController::class, 'defaultCurrency'])->name('defaultCurrency');
    
    Route::get('get-currency-id', [AdminSettingsController::class, 'getCurrencyId'])->name('getCurrencyId');
});


Route::group(['prefix' => 'manager', 'as' => 'manager.'], function () {

    Route::get('login', [AdminManagerController::class, 'manager_login'])->name('manager_login');
    Route::post('login_post', [AdminManagerController::class, 'login_process'])->name('login_post');
});
