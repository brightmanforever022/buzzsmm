<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Session;

class PaymentController extends Controller
{
    //
    public function index(Request $request) {

        $access = Session::get('access');
        $access = json_decode($access);

        if(isset($access->payments) && $access->payments == 1){
            if ($request->ajax()) {
                $search = $request['search'];
                $currency = current_currency();
                $currency_symbol = $currency->currency_symbol;
                $currency_value = $currency->currency_value;
                $candidate_id = $request->candidate_id;

                $currency_symbol = '';
                $data = Payment::select('payments.*', 'clients.*', 'payment_methods.*')
                    ->join('clients', 'clients.client_id', '=', 'payments.client_id')
                    ->leftJoin('payment_methods', 'payment_methods.id', '=', 'payments.payment_id')
                    ->where('payments.website_id', WEBSITE_ID)
                    ->when($search, function ($query, $search) {
                        return $query->where(function ($q) use ($search) {
                            $q->where('clients.name', 'LIKE', "%$search%")
                                ->orWhere('payment_methods.method_name', 'LIKE', "%$search%")
                                ->orWhere('payments.payment_amount', 'LIKE', "%$search%")
                                ->orWhere('payments.payment_id', 'LIKE', "%$search%")
                                ->orWhere('payments.primary_payment_id', 'LIKE', "%$search%");
                        });
                    })
                    ->when(!empty($candidate_id), function ($query) use ($candidate_id) {
                        $query->where('payments.client_id', $candidate_id);
                    })
                    ->orderBy('payments.payment_id', 'DESC')
                    ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('username', function($row){
                        return (!empty($row->username)) ? $row->username : '';
                    })
                    ->addColumn('payment_method', function($row){
                        return (!empty($row->method_name)) ? $row->method_name : '';
                    })
                    ->addColumn('payment_amount', function($row) use ($currency_value, $currency_symbol){
                        return $currency_symbol.''.getCurrentCurrencyExchnage($row->payment_amount, $currency_value);
                    })
                    ->addColumn('client_balance', function($row) use ($currency_value, $currency_symbol){
                        return $currency_symbol.''.getCurrentCurrencyExchnage($row->client_balance, $currency_value);
                    })
                    ->addColumn('payment_create_date', function($row) {
                        return $row->payment_create_date;
                    })
                    ->addColumn('payment_status', function($row){
                        $payment_status = '';
                        if($row->payment_status == 3) {
                            $payment_status = 'Completed';
                        }
                        if($row->payment_status == 2) {
                            $payment_status = 'Canceled';
                        }
                        if($row->payment_status == 1) {
                            $payment_status = 'Pending';
                        }
                        return $payment_status;
                    })
                    ->addColumn('action', function($row){
                        $btn = '<a href="javascript:void(0);" class="action-btn btn btn-sm btn-secondary btn-active-light-primary opacity_1 btn-border-outline" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions
                        <span class="svg-icon svg-icon-5 m-0">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                                </svg>
                            </span></a>';
                        $btn .= '<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-900 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4 table-dropdown" data-kt-menu="true">';
                            $btn .= '<div class="menu-item px-3">';
                                $btn .= '<a href="javascript:void(0);" class="menu-link px-3 edit-payment-btn" data-id="'.$row->primary_payment_id.'">Edit Payment</a>';
                            $btn .= '</div>';
                        $btn .= '</div>';
                        return $btn;
                    })
                    ->rawColumns(['action', 'username', 'payment_method', 'payment_status'])
                    ->make(true);
            }
            return view('admin.payments.index');
        }else{
            return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
        }
    }

    public function add_user_payment_modal(Request $request) {
        $id = $request->id;
        $htmls = '';

        $payment_methods = PaymentMethod::select(PAYMENT_METHOD_TABLE.'.*', 'payment_method_detail.method_min')
            ->where(['payment_method_detail.method_type' => 2, 'payment_method_detail.website_id' => WEBSITE_ID])
            ->join(PAYMENT_METHOD_DETAIL_TABLE.' as payment_method_detail', 'payment_method_detail.method_id', '=', PAYMENT_METHOD_TABLE.'.id')
            ->get();
        $user = User::select('*')->where(['primary_client_id' => $id, 'type' => 'user'])->first();
        $htmls = view('admin.payments.add_payment_modal', compact('user', 'payment_methods'))->render();
        return response()->json(['status' => 1, 'htmls' => $htmls]);
    }

    public function add_user_payment_store(Request $request) {
        try {
            $postdata = $request->post();

            $validator = Validator::make($postdata, [
                'username' => 'required',
                'amount' => 'required|regex:/^[0-9]+(\.[0-9][0-9]?)?$/',
                'method' => 'required',
            ]);
            if ($validator->fails()) {
                $res = [];
                $res['status'] = 0;
                $res['errors'] = $validator->messages();
                return response()->json($res, 200);
            }
            $username = $request->username;
            $user = User::where('username', $username)->first();
            if(!empty($user)) {
                $method = $request->method;
                $note = $request->note;
                $amount = $request->amount;
                // $amount = getUSDPrice($amount);
                if($request->payment_type == "deduct"){
                    $amount = -$amount;
                }

                $now_payment_id = 1;

                $last_payment = Payment::orderBy('primary_payment_id', 'DESC')->first();

                if(isset($last_payment->payment_id)){
                    $now_payment_id = $last_payment->payment_id+1;
                }


                $payment = new Payment();
                $payment->payment_id = $now_payment_id;
                $payment->payment_status = 3;
                $payment->payment_delivery = 2;
                $payment->payment_mode = 'Manuel';
                $payment->payment_amount = $amount;
                $payment->payment_method = $method;
                $payment->payment_privatecode = 0;
                $payment->payment_note = $note;
                $payment->payment_create_date = date("Y-m-d H:i:s");
                $payment->payment_update_date = date("Y-m-d H:i:s");
                $payment->client_balance = $user->balance;
                $payment->client_id = $user->client_id;
                $payment->payment_ip = $request->ip();
                $payment->payment_extra = " sad";
                $payment->payment_bank = "0";
                $payment->website_id = WEBSITE_ID;
                $payment->save();

                $user->balance = $amount + $user->balance;
                $user->save();
                return response()->json(['status' => '1', 'message' => Lang::get('lang.success')]);
            }
            return response()->json(['status' => '0', 'message' => Lang::get('auth.user_not_found')]);
        }
        catch(Exception $e) {
            return response()->json(['status' => '0', 'message' => $e->getMessage()]);
        }
    }

    public function edit_user_payment_modal(Request $request) {
        $id = $request->id;
        $htmls = '';

        $payment_methods = PaymentMethod::select(PAYMENT_METHOD_TABLE.'.*', 'payment_method_detail.method_min')
            ->where(['payment_method_detail.method_type' => 2, 'payment_method_detail.website_id' => WEBSITE_ID])
            ->join(PAYMENT_METHOD_DETAIL_TABLE.' as payment_method_detail', 'payment_method_detail.method_id', '=', PAYMENT_METHOD_TABLE.'.id')
            ->get();
        $payment = Payment::select('*')->where(['primary_payment_id' => $id])->first();
        $htmls = view('admin.payments.edit_payment_modal', compact('payment', 'payment_methods'))->render();
        return response()->json(['status' => 1, 'htmls' => $htmls]);
    }
    public function edit_user_payment_store(Request $request) {
        try {
            $postdata = $request->post();

            $validator = Validator::make($postdata, [
                'id' => 'required',
                'method' => 'required',
            ]);
            if ($validator->fails()) {
                $res = [];
                $res['status'] = 0;
                $res['errors'] = $validator->messages();
                return response()->json($res, 200);
            }
            $id = decrypt($request->id);
            $payment = Payment::where('primary_payment_id', $id)->first();
            if(!empty($payment)) {
                $method = $request->method;
                $note = $request->note;

                $payment->payment_method = $method;
                $payment->payment_note = $note;
                $payment->save();

                return response()->json(['status' => '1', 'message' => Lang::get('lang.success')]);
            }
            return response()->json(['status' => '0', 'message' => Lang::get('auth.user_not_found')]);
        }
        catch(Exception $e) {
            return response()->json(['status' => '0', 'message' => Lang::get('lang.error')]);
        }
    }

    public function getPaymentDetails(Request $request) {
        $data = PaymentMethod::select('*')
        ->join(PAYMENT_METHOD_DETAIL_TABLE.' as payment_method_detail', 'payment_method_detail.method_id', '=', PAYMENT_METHOD_TABLE.'.id')
        ->where(PAYMENT_METHOD_TABLE.'.method_name',$request->id)
        ->first();

        return response()->json($data->method_extras, 200, []);
    }
}
